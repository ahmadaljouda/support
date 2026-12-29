<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="dark light">
    <title>@yield('title') · Soft Circle</title>
    <link rel="stylesheet" href="{{ asset('support/app.css') }}">
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('softcircle-theme') === 'light' ? 'light' : 'dark';
        } catch (error) {}
    </script>
    <script src="{{ asset('support/app.js') }}" defer></script>
</head>
<body class="@yield('bodyClass')" data-light="{{ __('messages.light_mode') }}" data-dark="{{ __('messages.dark_mode') }}" data-working="{{ __('messages.working') }}">
    <div class="ambient" aria-hidden="true"><div class="orb orb-one"></div><div class="orb orb-two"></div><div class="mouse-glow"></div></div>
    @yield('shell')
</body>
</html>
