<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Services\StripeBookingPaymentService;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Stripe\Checkout\Session;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function createCourt(): int
    {
        $superAdminId = DB::table('super_admins')->insertGetId([
            'name' => 'Test Super Admin',
            'email' => Str::uuid() . '@example.com',
            'password' => bcrypt('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $adminId = DB::table('admins')->insertGetId([
            'super_admin_id' => $superAdminId,
            'name' => 'Test Admin',
            'email' => Str::uuid() . '@example.com',
            'phone' => '0791234567',
            'business_name' => 'Test Sports Center',
            'password' => bcrypt('password'),
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $sportId = DB::table('sports')->insertGetId([
            'name' => 'Football ' . Str::random(8),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('courts')->insertGetId([
            'admin_id' => $adminId,
            'sport_id' => $sportId,
            'name' => 'Test Court',
            'address' => 'Amman',
            'opening_time' => '08:00:00',
            'closing_time' => '23:00:00',
            'min_booking_minutes' => 60,
            'weekday_price' => 20,
            'weekend_price' => 25,
            'evening_price' => 30,
            'deposit_amount' => 5,
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    private function bookingData(int $courtId): array
    {
        return [
            'court_id' => $courtId,
            'booking_type' => 'individual',
            'booking_date' => now()->addDays(7)->format('Y-m-d'),
            'start_time' => '10:00',
            'end_time' => '11:00',
            'duration_minutes' => 60,
        ];
    }

    public function test_guest_cannot_create_booking(): void
    {
        $this->post('/bookings', [])
            ->assertRedirect('/login');
    }

    public function test_user_can_create_booking(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();

        $response = $this->actingAs($user)
           ->postJson('/bookings', $this->bookingData($courtId));
        $response->assertCreated();

        $this->assertDatabaseHas('bookings', [
            'court_id' => $courtId,
            'user_id' => $user->id,
            'booking_status' => 'pending',
        ]);
    }

   public function test_cannot_book_overlapping_time(): void
{
    $user = User::factory()->create();
    $courtId = $this->createCourt();
    $data = $this->bookingData($courtId);

    // الحجز الأول ينجح
    $this->actingAs($user)
        ->postJson('/bookings', $data)
        ->assertCreated();

    // الحجز الثاني بنفس الوقت لازم ينرفض
    $this->actingAs($user)
        ->postJson('/bookings', $data)
        ->assertUnprocessable()->assertJsonValidationErrors('start_time');

    $this->assertDatabaseCount('bookings', 1);
}

    public function test_can_book_adjacent_time_slot(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();
        $data = $this->bookingData($courtId);

        $this->actingAs($user)
            ->postJson('/bookings', $data)
            ->assertCreated();

        $data['start_time'] = '11:00';
        $data['end_time'] = '12:00';

        $this->actingAs($user)
            ->postJson('/bookings', $data)
            ->assertCreated();

        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_cannot_book_outside_opening_hours(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();

        $data = $this->bookingData($courtId);
        $data['start_time'] = '07:00';
        $data['end_time'] = '08:00';

        $this->actingAs($user)
            ->postJson('/bookings', $data)
            ->assertUnprocessable()->assertJsonValidationErrors('start_time');
    }

    public function test_cannot_book_less_than_minimum_duration(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();

        $data = $this->bookingData($courtId);
        $data['end_time'] = '10:30';
        $data['duration_minutes'] = 30;

        $this->actingAs($user)
            ->postJson('/bookings', $data)
            ->	assertUnprocessable()->assertJsonValidationErrors('duration_minutes');
    }

    public function test_booking_price_is_calculated_by_server(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();

        $data = $this->bookingData($courtId);
        $data['total_price'] = 1;
        $data['deposit_amount'] = 0;

        $this->actingAs($user)
            ->postJson('/bookings', $data)
            ->assertCreated();

        $booking = DB::table('bookings')->first();

        $this->assertNotEquals(1, (float) $booking->total_price);
        $this->assertEquals(5, (float) $booking->deposit_amount);
    }

    public function test_user_cannot_cancel_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $courtId = $this->createCourt();

        $response = $this->actingAs($owner)
        ->postJson('/bookings', $this->bookingData($courtId));

        $response->assertCreated();

        $bookingId = $response->json('id');

        $this->actingAs($otherUser)
            ->post("/bookings/{$bookingId}/cancel")
            ->assertForbidden();
    }

    public function test_user_cannot_update_another_users_booking(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();
        $courtId = $this->createCourt();

        $response = $this->actingAs($owner)
            ->postJson('/bookings', $this->bookingData($courtId));

        $response->assertCreated();

        $bookingId = $response->json('id');

        $this->actingAs($otherUser)
            ->put("/bookings/{$bookingId}", [
                'start_time' => '12:00',
                'end_time' => '13:00',
            ])
            ->assertForbidden();
    }

public function test_weekday_price_is_correct(): void
{
    $courtId = $this->createCourt();

    $court = \App\Models\Court::findOrFail($courtId);

    $price = app(\App\Services\BookingPricingService::class)
        ->calculate($court, '2026-11-23', '10:00', '11:00');

    $this->assertEquals('20.00', $price['total_price']);
    $this->assertEquals('5.00', $price['deposit_amount']);
}

public function test_weekend_price_is_correct(): void
{
    $courtId = $this->createCourt();

    $court = \App\Models\Court::findOrFail($courtId);

    $price = app(\App\Services\BookingPricingService::class)
        ->calculate($court, '2026-11-27', '10:00', '11:00');

    $this->assertEquals('25.00', $price['total_price']);
    $this->assertEquals('5.00', $price['deposit_amount']);
}

public function test_evening_price_is_correct(): void
{
    $courtId = $this->createCourt();

    $court = \App\Models\Court::findOrFail($courtId);

    $price = app(\App\Services\BookingPricingService::class)
        ->calculate($court, '2026-11-23', '18:00', '19:00');

    $this->assertEquals('30.00', $price['total_price']);
    $this->assertEquals('5.00', $price['deposit_amount']);
}

public function test_weekend_and_evening_prices_are_correct(): void
{
    $courtId = $this->createCourt();

    $court = \App\Models\Court::findOrFail($courtId);

    $price = app(\App\Services\BookingPricingService::class)
        ->calculate($court, '2026-11-27', '17:00', '19:00');

    $this->assertEquals('55.00', $price['total_price']);
    $this->assertEquals('5.00', $price['deposit_amount']);
}

public function test_owner_can_update_booking(): void
{
    $user = User::factory()->create();
    $courtId = $this->createCourt();

    $response = $this->actingAs($user)
        ->postJson('/bookings', $this->bookingData($courtId));

    $response->assertCreated();

    $bookingId = $response->json('id');

    $this->actingAs($user)
        ->put("/bookings/{$bookingId}", [
            'start_time' => '12:00',
            'end_time' => '13:00',
        ])
        ->assertOk();

    $this->assertDatabaseHas('bookings', [
        'id' => $bookingId,
        'start_time' => '12:00',
        'end_time' => '13:00',
    ]);
}

public function test_owner_can_cancel_booking(): void
{
    $user = User::factory()->create();
    $courtId = $this->createCourt();

    $response = $this->actingAs($user)
        ->postJson('/bookings', $this->bookingData($courtId));

    $response->assertCreated();

    $bookingId = $response->json('id');

   $response = $this->actingAs($user)
    ->post("/bookings/{$bookingId}/cancel");



    $this->assertDatabaseHas('bookings', [
        'id' => $bookingId,
        'booking_status' => 'cancelled',
    ]);
}

public function test_cancelled_booking_slot_becomes_available(): void
{
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $courtId = $this->createCourt();

    $data = $this->bookingData($courtId);

    $response = $this->actingAs($owner)
        ->postJson('/bookings', $data);

    $response->assertCreated();

    $bookingId = $response->json('id');

    $this->actingAs($owner)
    ->postJson("/bookings/{$bookingId}/cancel")
    ->assertOk();

    $this->actingAs($otherUser)
        ->postJson('/bookings', $data)
        ->assertCreated();

    $this->assertDatabaseCount('bookings', 2);
}


    public function test_authenticated_user_can_check_availability_and_book_a_court(): void
    {
        $user = User::factory()->create();
        $courtId = $this->createCourt();
        $date = now()->addDays(2);
        while (in_array($date->dayOfWeekIso, [5, 6], true)) {
            $date->addDay();
        }
        $dateString = $date->format('Y-m-d');

        $this->actingAs($user)
            ->getJson(route('courtbook.courts.availability', [
                'court' => $courtId,
                'date' => $dateString,
            ]))
            ->assertOk()
            ->assertJsonPath('available_slots.0.start_time', '08:00');

        $response = $this->actingAs($user)
            ->postJson(route('courtbook.bookings.store'), [
                'court_id' => $courtId,
                'booking_type' => 'individual',
                'booking_date' => $dateString,
                'start_time' => '10:00',
                'end_time' => '11:00',
                'duration_minutes' => 60,
            ]);

        $response->assertCreated();
        $this->assertDatabaseHas('bookings', [
            'court_id' => $courtId,
            'user_id' => $user->id,
            'booking_status' => 'pending',
            'total_price' => 20,
            'deposit_amount' => 5,
        ]);
    }

    public function test_individual_booking_sends_sms_only_after_payment_and_on_cancellation(): void
    {
        $this->app->instance('env', 'local');
        $this->withoutMiddleware(ValidateCsrfToken::class);
        config(['payments.gateway' => 'demo', 'payments.demo_enabled' => true]);
        $this->fakeBookingSms();

        $user = User::factory()->create([
            'phone' => '0791234567',
            'phone_verified_at' => now(),
        ]);
        $data = $this->bookingData($this->createCourt());
        $response = $this->actingAs($user)->post('/bookings', $data);
        $booking = Booking::where('user_id', $user->id)->firstOrFail();
        $checkout = route('courtbook.payments.checkout', [$booking, 'deposit']);
        $demo = route('courtbook.payments.demo', [$booking, 'deposit']);
        $success = route('courtbook.payments.success', [$booking, 'deposit']);

        $response->assertRedirect($checkout)->assertSessionMissing('success');
        $this->assertSame('pending', $booking->booking_status);
        $this->get($checkout)->assertOk();
        $this->post($demo, ['outcome' => 'failure'])->assertRedirect($checkout);
        $this->assertSame('pending', $booking->fresh()->booking_status);
        Http::assertNothingSent();

        $this->post($demo, ['outcome' => 'success'])->assertRedirect($success);
        $this->assertSame('confirmed', $booking->fresh()->booking_status);
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) =>
            $request['recipients'] === ['+962791234567']
            && str_contains($request['message'], 'تم تأكيد حجزك')
            && str_contains($request['message'], 'Test Court')
            && str_contains($request['message'], $data['booking_date'])
            && str_contains($request['message'], '10:00')
            && str_contains($request['message'], '11:00'));

        $this->get($success)->assertOk();
        $this->post($demo, ['outcome' => 'success'])->assertRedirect($success);
        Http::assertSentCount(1);

        $this->post(route('courtbook.bookings.cancel', $booking))->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->booking_status);
        Http::assertSentCount(2);
        Http::assertSent(fn ($request) => str_contains($request['message'], 'تم إلغاء حجزك'));
        $this->assertDatabaseHas('sms_logs', [
            'user_id' => $user->id,
            'message_type' => 'booking_confirmed',
            'status' => 'sent',
        ]);
        $this->assertDatabaseHas('sms_logs', [
            'user_id' => $user->id,
            'message_type' => 'booking_cancelled',
            'status' => 'sent',
        ]);
    }

    public function test_verified_stripe_deposit_confirms_booking_even_when_sms_fails(): void
    {
        $this->fakeBookingSms(500);
        $user = User::factory()->create([
            'phone' => '0791234567',
            'phone_verified_at' => now(),
        ]);
        $this->actingAs($user)->postJson('/bookings', $this->bookingData($this->createCourt()))
            ->assertCreated();
        $booking = Booking::where('user_id', $user->id)->firstOrFail();
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'payment_stage' => 'deposit',
            'payment_type' => 'deposit',
            'payment_method' => 'card',
            'amount' => 5,
            'status' => 'pending',
            'transaction_reference' => 'cs_test_booking',
        ]);
        $session = Session::constructFrom([
            'id' => 'cs_test_booking',
            'mode' => 'payment',
            'amount_total' => 500,
            'payment_status' => 'paid',
            'payment_intent' => 'pi_test_booking',
            'metadata' => [
                'payment_id' => (string) $payment->id,
                'booking_id' => (string) $booking->id,
                'stage' => 'deposit',
            ],
        ]);

        DB::transaction(function () use ($booking, $payment, $session): void {
            $lockedBooking = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            app(StripeBookingPaymentService::class)->markPaid($lockedBooking, $lockedPayment, $session);
            Http::assertNothingSent();
        });

        $this->assertSame('confirmed', $booking->fresh()->booking_status);
        $this->assertSame('successful', $payment->fresh()->status);
        Http::assertSentCount(1);
        $this->assertDatabaseHas('sms_logs', [
            'user_id' => $user->id,
            'message_type' => 'booking_confirmed',
            'status' => 'failed',
        ]);
    }

    public function test_unpaid_booking_cannot_be_confirmed_manually_and_cancel_sms_is_not_confirmation(): void
    {
        $this->fakeBookingSms();
        $user = User::factory()->create([
            'phone' => '0791234567',
            'phone_verified_at' => now(),
        ]);
        $this->actingAs($user)->postJson('/bookings', $this->bookingData($this->createCourt()))
            ->assertCreated();
        $booking = Booking::where('user_id', $user->id)->firstOrFail();

        $this->actingAs($booking->court->admin, 'admin')
            ->patch(route('admin.reservations.confirm', $booking->id))
            ->assertRedirect()->assertSessionHas('error');
        $this->assertSame('pending', $booking->fresh()->booking_status);
        Http::assertNothingSent();

        $this->actingAs($user, 'web')->post(route('courtbook.bookings.cancel', $booking))
            ->assertRedirect();
        $this->assertSame('cancelled', $booking->fresh()->booking_status);
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => str_contains($request['message'], 'تم إلغاء طلب الحجز غير المؤكد'));
        $this->assertDatabaseHas('sms_logs', [
            'user_id' => $user->id,
            'message_type' => 'booking_request_cancelled',
            'status' => 'sent',
        ]);
    }

    private function fakeBookingSms(int $status = 200): void
    {
        config([
            'services.textbee.api_key' => 'test-key',
            'services.textbee.device_id' => 'test-device',
            'services.textbee.base_url' => 'https://api.textbee.dev/api/v1',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'api.textbee.dev/*' => Http::response(['data' => ['smsBatchId' => 'test-batch']], $status),
        ]);
    }
}
