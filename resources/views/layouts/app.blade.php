<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ff7900">
    <link rel="icon" type="image/png" sizes="48x48" href="{{ asset('images/favicon-48.png') }}?v=2">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=2">
    <link rel="apple-touch-icon" href="{{ asset('images/favicon-48.png') }}?v=2">
    <meta name="description" content="@yield('description', 'Beyond Reda — TV en direct, sport, films et séries sur tous vos appareils.')">
    <title>@yield('title', 'Beyond Reda')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    @stack('styles')
    @include('partials.meta-pixel')
</head>
<body class="@yield('body-class')">
    <a class="skip-link" href="#content">Aller au contenu</a>
    @include('partials.header')
    <main id="content">@yield('content')</main>
    @include('partials.footer')
    <a class="whatsapp-float" href="{{ config('services.beyondreda.whatsapp') }}" target="_blank" rel="noopener" aria-label="Ouvrir WhatsApp"> <i class="fab fa-whatsapp"></i> </a>
    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
    @stack('scripts')
</body>
</html>
