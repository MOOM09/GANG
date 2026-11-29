<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\SmsLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class BookingSmsService
{
    public function __construct(
        private TextBeeService $sms,
        private PhoneOtpService $otp,
    ) {}

    public function confirmed(Booking $booking): void
    {
        $this->afterCommit($booking, 'confirmed', 'booking_confirmed');
    }

    public function cancelled(Booking $booking, bool $wasConfirmed = true): void
    {
        $this->afterCommit($booking, 'cancelled', $wasConfirmed
            ? 'booking_cancelled'
            : 'booking_request_cancelled');
    }

    private function afterCommit(Booking $booking, string $status, string $type): void
    {
        // This change is limited to individual bookings from the main GANG site.
        if ($booking->booking_type !== 'individual' || $booking->subscription_id !== null
            || $booking->owner_website_id !== null) {
            return;
        }

        $bookingId = $booking->id;

        DB::afterCommit(function () use ($bookingId, $status, $type): void {
            try {
                $current = Booking::with(['user', 'court'])->find($bookingId);

                // A Stripe payment can be reconciled inside a cancellation transaction.
                // Do not send a confirmation if the final committed status is cancelled.
                if ($current && $current->booking_status === $status) {
                    $this->send($current, $type);
                }
            } catch (Throwable $exception) {
                Log::warning('Booking SMS could not be recorded.', [
                    'booking_id' => $bookingId,
                    'exception' => get_class($exception),
                ]);
            }
        });
    }

    private function send(Booking $booking, string $type): void
    {
        $user = $booking->user;
        if (! $user || ! $user->phone || ! $user->phone_verified_at || ! $booking->court) {
            return;
        }

        $description = match ($type) {
            'booking_confirmed' => 'تم تأكيد حجزك',
            'booking_cancelled' => 'تم إلغاء حجزك',
            default => 'تم إلغاء طلب الحجز غير المؤكد',
        };

        $message = sprintf(
            'GANG: %s #%d - %s، بتاريخ %s، من %s إلى %s.',
            $description,
            $booking->id,
            $booking->court->name,
            $booking->booking_date->format('Y-m-d'),
            substr((string) $booking->start_time, 0, 5),
            substr((string) $booking->end_time, 0, 5),
        );

        $log = SmsLog::create([
            'user_id' => $user->id,
            'admin_id' => $booking->court->admin_id,
            'phone' => $user->phone,
            'message_type' => $type,
            'message' => $message,
            'status' => 'pending',
        ]);

        try {
            $phone = $this->otp->normalizePhone($user->phone);
            $log->update(['phone' => $phone]);
            $providerId = $this->sms->send($phone, $message);

            $log->update([
                'status' => 'sent',
                'provider_message_id' => $providerId,
                'sent_at' => now(),
            ]);
        } catch (Throwable $exception) {
            $log->update(['status' => 'failed']);
            Log::warning('Booking SMS failed.', [
                'booking_id' => $booking->id,
                'sms_log_id' => $log->id,
                'exception' => get_class($exception),
            ]);
        }
    }
}
