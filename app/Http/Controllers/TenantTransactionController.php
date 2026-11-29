<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GroupGame;
use App\Models\OwnerWebsite;
use App\Models\Payment;
use App\Models\Subscription;
use App\Services\StripeRefundService;
use App\Services\StripeSubscriptionCheckoutService;
use App\Services\TenantFlow;
use App\Services\WebsiteDesign;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Validate tenant context before delegating to the existing financial controllers. */
class TenantTransactionController extends Controller
{
    private function site(Request $request, string $slug, ?string $feature = null): OwnerWebsite
    {
        $site = OwnerWebsite::with('admin')->where('slug', $slug)->firstOrFail();
        if ($feature !== null) {
            abort_unless($site->hasAccess() && in_array($feature, app(WebsiteDesign::class)->enabled($site, true), true), 404);
        }
        // An existing payment or cancellation must still be reconcilable if a site is paused.
        $request->attributes->set('tenant_transaction_website', TenantFlow::published($site));
        return $site;
    }

    private function booking(Request $request, string $slug, Booking $booking): void
    {
        $site = $this->site($request, $slug);
        abort_unless((int) $booking->owner_website_id === (int) $site->id
            && (int) $booking->court?->admin_id === (int) $site->admin_id
            && (int) $booking->user_id === (int) $request->user('web')->id, 404);
    }

    public function bookingCheckout(Request $request, string $slug, Booking $booking, string $stage)
    {
        $this->booking($request, $slug, $booking);
        return app(PaymentController::class)->checkout($request, $booking, $stage);
    }

    public function bookingSuccess(Request $request, string $slug, Booking $booking, string $stage)
    {
        $this->booking($request, $slug, $booking);
        return app(PaymentController::class)->success($request, $booking, $stage);
    }

    public function bookingPaymentCancel(Request $request, string $slug, Booking $booking, string $stage)
    {
        $this->booking($request, $slug, $booking);
        return app(PaymentController::class)->cancel($request, $booking, $stage);
    }

    public function bookingDemo(Request $request, string $slug, Booking $booking, string $stage)
    {
        $this->booking($request, $slug, $booking);
        return app(PaymentController::class)->completeDemo($request, $booking, $stage);
    }

    public function bookingCancel(Request $request, string $slug, Booking $booking)
    {
        $this->booking($request, $slug, $booking);
        return app(BookingController::class)->cancel($request, $booking, app(StripeRefundService::class));
    }

    private function subscription(Request $request, string $slug, Subscription $subscription): void
    {
        $site = $this->site($request, $slug);
        abort_unless((int) $subscription->owner_website_id === (int) $site->id
            && (int) $subscription->admin_id === (int) $site->admin_id
            && (int) $subscription->court?->admin_id === (int) $site->admin_id
            && (int) $subscription->user_id === (int) $request->user('web')->id, 404);
    }

    public function subscriptions(Request $request, string $slug)
    {
        $this->site($request, $slug, 'subscriptions');
        return app(SubscriptionController::class)->index($request);
    }

    public function subscriptionInvoice(Request $request, string $slug, Subscription $subscription)
    {
        $this->subscription($request, $slug, $subscription);
        return app(SubscriptionStripeController::class)->invoice($request, $subscription);
    }

    public function subscriptionCheckout(Request $request, string $slug, Subscription $subscription)
    {
        $this->subscription($request, $slug, $subscription);
        return app(SubscriptionStripeController::class)->checkout($request, $subscription, app(StripeSubscriptionCheckoutService::class));
    }

    public function subscriptionSuccess(Request $request, string $slug, Subscription $subscription)
    {
        $this->subscription($request, $slug, $subscription);
        return app(SubscriptionStripeController::class)->success($request, $subscription, app(StripeSubscriptionCheckoutService::class));
    }

    public function subscriptionCancel(Request $request, string $slug, Subscription $subscription)
    {
        $this->subscription($request, $slug, $subscription);
        return app(SubscriptionController::class)->destroy($request, (string) $subscription->id);
    }

    private function game(Request $request, string $slug, GroupGame $game, bool $newAction = false): void
    {
        $site = $this->site($request, $slug, $newAction ? 'group_games' : null);
        abort_unless((int) $game->admin_id === (int) $site->admin_id
            && (int) $game->court?->admin_id === (int) $site->admin_id, 404);
        if ($newAction) abort_unless($game->court->status === 'approved', 404);
        else abort_unless($request->user('web') && DB::table('game_players')
            ->where('group_game_id', $game->id)->where('user_id', $request->user('web')->id)->exists(), 404);
    }

    public function gameShow(Request $request, string $slug, GroupGame $game)
    {
        $this->game($request, $slug, $game, true);
        return app(GroupGameController::class)->show($game);
    }

    public function gameJoin(Request $request, string $slug, GroupGame $game)
    {
        $this->game($request, $slug, $game, true);
        return app(GroupGameController::class)->join($request, $game);
    }

    public function gameLeave(Request $request, string $slug, GroupGame $game)
    {
        $this->game($request, $slug, $game);
        return app(GroupGameController::class)->leave($request, $game);
    }

    public function gameBalance(Request $request, string $slug, GroupGame $game)
    {
        $this->game($request, $slug, $game);
        return app(GroupGameController::class)->balancePayment($request, $game);
    }

    private function gamePayment(Request $request, string $slug, GroupGame $game, Payment $payment): void
    {
        $this->game($request, $slug, $game);
        abort_unless(DB::table('game_players')->where('id', $payment->game_player_id)
            ->where('group_game_id', $game->id)->where('user_id', $request->user('web')->id)->exists(), 404);
    }

    public function gameCheckout(Request $request, string $slug, GroupGame $game, Payment $payment)
    {
        $this->gamePayment($request, $slug, $game, $payment);
        return app(GroupGameController::class)->paymentCheckout($request, $game, $payment);
    }

    public function gameConfirm(Request $request, string $slug, GroupGame $game, Payment $payment)
    {
        $this->gamePayment($request, $slug, $game, $payment);
        return app(GroupGameController::class)->confirmPayment($request, $game, $payment);
    }

    public function gameCancel(Request $request, string $slug, GroupGame $game, Payment $payment)
    {
        $this->gamePayment($request, $slug, $game, $payment);
        return app(GroupGameController::class)->cancelPayment($request, $game, $payment);
    }
}
