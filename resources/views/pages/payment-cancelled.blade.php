@php
    $website = $booking->ownerWebsite;
    if ($website && !$website->hasAccess()) $website = null;
    if ($website) $website->fill(app(\App\Services\WebsiteDesign::class)->publicSnapshot($website)['settings']);
@endphp
@extends(isset($website) ? 'site-studio.transaction-layout' : 'layouts.demo')

@section('title', __('Payment cancelled'))
@section('page', 'payment-cancelled')

@section('content')
    <div class="wrap page">
        <section class="panel stack" style="max-width: 42rem; margin-inline: auto">
            <span class="eyebrow">{{ __('Payment not completed') }}</span>
            <h1>{{ __('Your booking is still pending.') }}</h1>
            <p>{{ __('No payment was taken. You can try again or release this booking.') }}</p>
            <div class="row">
                <a class="button" href="{{ \App\Services\TenantFlow::url('courtbook.payments.checkout', [$booking, $stage], $website) }}">
                    {{ __('Try payment again') }}
                </a>
                <a class="button outline" href="{{ (isset($website) ? route('gang.sites.bookings', $website->slug) : route('courtbook.bookings')) }}">
                    {{ __('View my bookings') }}
                </a>
            </div>
            @if ($stage === 'deposit')
                <form method="POST" action="{{ \App\Services\TenantFlow::url('courtbook.bookings.cancel', $booking, $website) }}">
                    @csrf
                    <button class="button outline" type="submit">{{ __('Cancel booking and release this time') }}</button>
                </form>
            @endif
        </section>
    </div>
@endsection
