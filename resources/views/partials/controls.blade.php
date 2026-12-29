<div class="controls">
    <nav class="language-switch" aria-label="{{ __('messages.language') }}">
        <a lang="ar" href="{{ url('/language/ar') }}" class="{{ app()->getLocale() == 'ar' ? 'active' : '' }}">عربي</a>
        <a lang="en" href="{{ url('/language/en') }}" class="{{ app()->getLocale() == 'en' ? 'active' : '' }}">EN</a>
    </nav>
    <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="{{ __('messages.light_mode') }}" title="{{ __('messages.light_mode') }}">
        <span class="theme-icon" aria-hidden="true">☀</span>
    </button>
</div>
