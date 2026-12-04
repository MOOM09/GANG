<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}">

<head>
    <x-theme-head />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', __('Admin')) | Gang</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/css/superadmin.css') }}?v=20261129c">
    <link rel="stylesheet" href="{{ asset('assets/css/super-admin-pages.css') }}">

    @stack('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/language.css') }}">
</head>

<body>

    <div class="owner-layout dashboard-layout super-admin-layout">

        <!-- Sidebar Overlay -->
        <div class="sidebar-overlay"
            id="sidebarOverlay"
            onclick="toggleSuperSidebar()">
        </div>

        <!-- Sidebar -->
        <aside class="owner-sidebar" id="superSidebar">

            <!-- Brand -->
            <a href="{{ route('super_admin.dashboard') }}"
                class="sidebar-brand">

                <x-gang-mark />

                <div class="brand-text">
                    <h2>GANG</h2>
                    <span>{{ __('Admin Panel') }}</span>
                </div>
            </a>

            <div class="sidebar-label">{{ __('Main Menu') }}</div>

            <!-- Navigation -->
            <nav class="sidebar-nav"
                aria-label="{{ __('Admin navigation') }}">


                <!-- Overview -->
                <a href="{{ route('super_admin.dashboard') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.dashboard') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <rect x="3" y="3" width="7" height="7" rx="1.5" />
                        <rect x="14" y="3" width="7" height="7" rx="1.5" />
                        <rect x="3" y="14" width="7" height="7" rx="1.5" />
                        <rect x="14" y="14" width="7" height="7" rx="1.5" />
                    </svg>

                    <span>{{ __('Overview') }}</span>
                </a>

                <!-- Owners -->
                <a href="{{ route('super_admin.admins.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.admins.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round">

                        <circle cx="9" cy="8" r="3.5" />

                        <path d="M2.5 20c0-3.6 2.9-6 6.5-6s6.5 2.4 6.5 6M16 5a3.5 3.5 0 0 1 0 6M18 14c2 .8 3.5 2.6 3.5 6" />
                    </svg>

                    <span>{{ __('Manage Owners') }}</span>
                </a>


                <a href="{{ route('super_admin.applications.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.applications.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <rect x="4" y="3" width="16" height="18" rx="2" />
                        <path d="M8 8h8M8 12h8M8 16h5" />
                    </svg>

                    <span>{{ __('Owner Applications') }}</span>
                </a>

                
                <!-- Gang Site Studio -->
                <a href="{{ route('super_admin.site-studio.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.site-studio.*') ? 'active' : '' }}">
                    <svg class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11M13 14h4"/></svg>
                    <span>Gang Site Studio</span>
                </a>

                <!-- Players -->
                <a href="{{ route('super_admin.users.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.users.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round">

                        <circle cx="12" cy="7.5" r="4" />

                        <path d="M4 21c0-4.3 3.3-7 8-7s8 2.7 8 7" />
                    </svg>

                    <span>{{ __('Manage Players') }}</span>
                </a>

                <!-- Sports -->
                @if (Route::has('super_admin.sports.index'))

                <a href="{{ route('super_admin.sports.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.sports.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round">

                        <circle cx="12" cy="12" r="9" />
                        <path d="m8 5 4 3 4-3M6 12l4 2-1 5M18 12l-4 2 1 5" />
                    </svg>

                    <span>{{ __('Manage Sports') }}</span>
                </a>

                @endif

                <!-- Courts -->
                @if (Route::has('super_admin.courts.index'))

                <a href="{{ route('super_admin.courts.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.courts.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <rect x="3" y="3" width="18" height="18" rx="2" />
                        <path d="M3 12h18M12 3v18" />
                        <circle cx="12" cy="12" r="3" />
                    </svg>

                    <span>{{ __('Manage Courts') }}</span>
                </a>

                @endif
{{-- Flagged Reviews (AI Moderation) --}}
@if (Route::has('super_admin.reviews.flagged'))
    @php
    $flaggedCount = \App\Models\ModerationReport::where('action', 'auto_banned')->count();
@endphp

    <a href="{{ route('super_admin.reviews.flagged') }}"
        class="sidebar-link {{ request()->routeIs('super_admin.reviews.flagged') ? 'active' : '' }}"
        style="display: flex; align-items: center; justify-content: space-between;">

        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <svg class="nav-icon"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <path d="M12 9v4M12 17h.01" />
                <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z" />
            </svg>

            <span>{{ __('Flagged Reviews') }}</span>
        </div>

        @if ($flaggedCount > 0)
            <span style="
                background: light-dark(#ef4444, var(--night-danger-bg));
                color: white;
                font-size: 0.7rem;
                font-weight: 700;
                padding: 2px 8px;
                border-radius: 9999px;
                line-height: 1.4;
            ">
                {{ $flaggedCount }}
            </span>
        @endif
    </a>
@endif
                <!-- Analytics -->
                @if (Route::has('super_admin.analytics.index'))

                <a href="{{ route('super_admin.analytics.index') }}"
                    class="sidebar-link {{ request()->routeIs('super_admin.analytics.*') ? 'active' : '' }}">

                    <svg class="nav-icon"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M3 3v18h18" />
                        <path d="M7 16v-5M12 16V7M17 16v-8" />
                    </svg>

                    <span>{{ __('Analytics') }}</span>
                </a>

                @endif

            </nav>

            <!-- Sidebar Bottom -->
            <div class="sidebar-bottom">

                <!-- Logout -->
                <div class="sidebar-account-actions">
                    <form method="POST"
                        action="{{ route('super_admin.logout') }}">

                        @csrf

                        <button type="submit"
                            class="sidebar-link sidebar-logout">

                            <svg class="nav-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round">

                                <path d="M9 21H5.5A2.5 2.5 0 0 1 3 18.5v-13A2.5 2.5 0 0 1 5.5 3H9" />
                                <path d="m16 17 5-5-5-5M21 12H9" />
                            </svg>

                            <span>{{ __('Logout') }}</span>
                        </button>
                    </form>
                    <x-language-toggle :icon="true" />
                    <x-theme-toggle />
                </div>

                <!-- Profile -->
                <a href="{{ route('super_admin.profile.edit') }}"
                    class="owner-profile {{ request()->routeIs('super_admin.profile.*') ? 'active' : '' }}"
                    aria-label="{{ __('Edit Admin profile') }}">

                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr(auth('super_admin')->user()?->name ?? 'S', 0, 1)) }}
                    </div>

                    <div class="profile-info">

                        <strong>
                            {{ auth('super_admin')->user()?->name ?? 'Admin' }}
                        </strong>

                        <span>{{ __('Admin') }}</span>

                    </div>
                </a>

            </div>
        </aside>

        <!-- Main Content -->
        <main class="owner-main">

            <!-- Page Content -->
                        <button class="owner-mobile-menu" type="button" aria-label="{{ __('Open navigation menu') }}"
                aria-controls="superSidebar" aria-expanded="false" onclick="toggleSuperSidebar()"
                id="superSidebarButton">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path d="M4 7h16M4 12h16M4 17h16" />
                </svg>
            </button>
            <section class="owner-content">
                <x-dashboard-notifications />
                @yield('content')
            </section>

        </main>
    </div>

    <!-- Sidebar Script -->
    <script>
        function toggleSuperSidebar() {

            const sidebar = document.getElementById('superSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const button = document.getElementById('superSidebarButton');

            const opened = sidebar.classList.toggle('open');

            overlay.classList.toggle('show', opened);

            document.body.classList.toggle('no-scroll', opened);

            button.setAttribute(
                'aria-expanded',
                opened ? 'true' : 'false'
            );
        }

        document.addEventListener('keydown', function(event) {

            if (
                event.key === 'Escape' &&
                document.getElementById('superSidebar').classList.contains('open')
            ) {
                toggleSuperSidebar();
            }

        });
    </script>

    @stack('scripts')
    <script src="{{ asset('assets/js/gang-mark.js') }}?v=20261129a" defer></script>

</body>

</html>
