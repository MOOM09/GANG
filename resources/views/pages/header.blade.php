@php
$desktopLinks = [
'home' => 'Home',
'courts' => 'Explore Courts',
'nearby' => 'Nearby Courts',
'games' => 'Group Games',
];

$mobileLinks = [
'home' => 'Home',
'courts' => 'Courts',
'nearby' => 'Nearby',
'games' => 'Games',
];

if (auth('web')->check()) {
    $desktopLinks['bookings'] = $mobileLinks['bookings'] = 'My Bookings';
}

$activePage = match (request()->route()?->getName()) {
'courtbook.court' => 'courts',
'courtbook.booking.create',
'courtbook.payments.checkout',
'courtbook.payments.success',
'courtbook.payments.cancel' => 'bookings',
'courtbook.game',
'courtbook.create-game',
'courtbook.waitlist' => 'games',
'courtbook.my-subscriptions' => 'courts',
default => \Illuminate\Support\Str::after(
request()->route()?->getName() ?? '',
'courtbook.'
),
};
@endphp

<header class="site-header">
    <div class="wrap header-row">

        @include('pages.animated-brand')

        <nav class="desktop-nav" aria-label="{{ __('Main navigation') }}">
            @include('pages.nav-links', ['links' => $desktopLinks])
        </nav>

        <div class="row header-actions">

            @guest('web')
            <a class="button outline" href="{{ route('login') }}">
                {{ __('Login') }}
            </a>

            <a class="button" href="{{ route('register') }}">
                {{ __('Register') }}
            </a>
            @endguest

            @auth('web')
            <a class="button outline header-icon-button" href="{{ route('courtbook.profile') }}"
                aria-label="{{ __('Profile') }}" title="{{ __('Profile') }}">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8"/><path d="M5 20c.7-3.6 3-5.5 7-5.5s6.3 1.9 7 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </a>

            <button type="button" class="button outline header-icon-button" data-logout-open aria-label="{{ __('Logout') }}" title="{{ __('Logout') }}" aria-haspopup="dialog" aria-controls="gang-logout-dialog">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M10 5H6a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h4M14 8l4 4-4 4M8 12h10" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            @endauth

            <details class="player-mobile-account">
                <summary aria-label="{{ __('Profile') }}">
                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M5 21v-2a7 7 0 0 1 14 0v2"/></svg>
                    <span aria-hidden="true">⌄</span>
                </summary>
                <div class="player-mobile-account-panel">
                    @guest('web')
                        <a href="{{ route('login') }}">{{ __('Login') }}</a>
                        <a href="{{ route('register') }}">{{ __('Register') }}</a>
                    @endguest
                    @auth('web')
                        <a href="{{ route('courtbook.profile') }}">{{ __('Profile') }}</a>
                        <button type="button" data-logout-open aria-haspopup="dialog" aria-controls="gang-logout-dialog">{{ __('Logout') }}</button>
                    @endauth
                </div>
            </details>

            <x-language-toggle :icon="true" />
            <x-theme-toggle />
        </div>
    </div>
</header>

@auth('web')
<dialog class="gang-logout-modal" id="gang-logout-dialog" aria-labelledby="gang-logout-title" aria-describedby="gang-logout-message">
    <div class="gang-logout-card">
        <button type="button" class="gang-logout-close" data-logout-cancel aria-label="{{ __('Close') }}">×</button>
        <div class="gang-logout-ball" aria-hidden="true">⚽</div>
        <span class="gang-logout-kicker">{{ __('GANG · GAME ON') }}</span>
        <h2 id="gang-logout-title">{{ __('Done playing for now?') }}</h2>
        <p id="gang-logout-message">{{ __('You can stay here or log out of your account.') }}</p>
        <div class="gang-logout-actions">
            <button type="button" class="gang-logout-stay" data-logout-cancel>{{ __('Stay signed in') }}</button>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="gang-logout-leave">{{ __('Yes, log me out') }}</button>
            </form>
        </div>
    </div>
</dialog>
<script>
    (() => {
        const dialog = document.getElementById('gang-logout-dialog');
        if (!dialog) return;

        document.querySelectorAll('[data-logout-open]').forEach((button) => {
            button.addEventListener('click', () => dialog.showModal());
        });
        dialog.querySelectorAll('[data-logout-cancel]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) dialog.close();
        });
    })();
</script>
@endauth

<nav class="mobile-nav player-mobile-nav" aria-label="{{ __('Mobile navigation') }}">
    @include('pages.nav-links', ['links' => $mobileLinks])
</nav>
