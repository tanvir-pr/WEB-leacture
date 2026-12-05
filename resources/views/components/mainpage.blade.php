<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Pizza Palace' }} - Laravel</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('head')
</head>
<body>
    <div class="site-shell">
        <div class="site-header">
            @include('header')
        </div>

        <main>
            {{ $slot }}
        </main>

        <footer class="site-footer">
            <div class="footer-inner">
                <div class="title">Creators</div>
                <ul>
                    <li>TANVIR HASAN — Neptun: C0FMUG</li>
                    <li>Islam md Tariqul — Neptun: WEP2KE</li>
                </ul>
                <p class="theme-note">Theme: custom responsive Pizza Palace layout (HTML5UP-inspired) — Blade Dynamic layout</p>
            </div>
        </footer>
    </div>
    @stack('scripts')
</body>
</html>
