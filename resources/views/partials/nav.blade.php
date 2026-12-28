<header class="site-header">
    <div class="bar">
        <a class="brand" href="{{ route('home') }}">Arvin Maulana</a>

        <nav aria-label="Menu utama">
            <a href="{{ route('home') }}" @class(['active' => request()->routeIs('home')])>{{ __('Home') }}</a>
            <a href="{{ route('about') }}" @class(['active' => request()->routeIs('about')])>{{ __('About') }}</a>
            <a href="{{ route('portofolio') }}" @class(['active' => request()->routeIs('portofolio*')])>{{ __('Portfolio') }}</a>
            <a href="{{ route('contact') }}" @class(['active' => request()->routeIs('contact')])>{{ __('Contact') }}</a>
        </nav>

        <div class="alat">
            <a class="bulat" href="{{ route('bahasa', app()->getLocale() === 'en' ? 'id' : 'en') }}" aria-label="Ganti bahasa">{{ strtoupper(app()->getLocale()) }}</a>
            <button type="button" class="bulat" data-theme-toggle aria-label="Ganti tema">
                <svg class="icon-moon" viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8z"/></svg>
                <svg class="icon-sun" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            </button>
        </div>
    </div>
</header>