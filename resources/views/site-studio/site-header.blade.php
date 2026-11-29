    <header class="top"><div class="wrap top-inner">
        <a class="brand" href="{{ $public ? route('gang.sites.show', $website->slug, false) : route('admin.site-studio.preview', [], false) }}">
            @if($website->logo_path)<img class="logo" alt="{{ __('Logo for :name', ['name' => $website->name]) }}" src="{{ '/storage/' . ltrim($website->logo_path, '/') }}">@else<span class="brand-symbol">{{ mb_strtoupper(mb_substr($website->name, 0, 1)) }}</span>@endif
            <span>{{ $website->name }}</span>
        </a>
        <nav class="nav" aria-label="{{ $tr('Main navigation','القائمة الرئيسية') }}">
            @include('site-studio.site-nav-links')
        </nav>
        <div class="site-header-actions">
            <x-language-toggle :icon="true" />
            @if($public)
                <details class="site-menu site-account-menu">
                    <summary>{{ $tr('Account','حسابي') }}</summary>
                    <div class="site-menu-panel">
                        @include('site-studio.site-account-links')
                    </div>
                </details>
            @endif
        </div>
        <details class="site-mobile-menu">
            <summary aria-label="{{ $tr('Open navigation menu','فتح قائمة التنقل') }}">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
            </summary>
            <div class="site-mobile-panel">
                <nav aria-label="{{ $tr('Main navigation','القائمة الرئيسية') }}">
                    @include('site-studio.site-nav-links')
                </nav>
                @if($public)
                    <div class="site-mobile-account" aria-label="{{ $tr('Account','حسابي') }}">
                        @include('site-studio.site-account-links')
                    </div>
                @endif
            </div>
        </details>
    </div></header>
