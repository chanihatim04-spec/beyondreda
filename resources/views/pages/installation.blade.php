@extends('layouts.app')
@section('title', 'Installation Beyond Reda – Rapide, Simple & Prête en Quelques Minutes')
@section('content')
    <section class="inner-hero installation-hero">
        <div class="container"><span class="eyebrow">🛠 Guide d'installation Beyond Reda</span>
            <h1>Installer Beyond Reda :<br><em>HOT Player ou IBO Player Pro</em></h1>
            <p>Beyond Reda fonctionne avec deux applications : <strong>HOT Player</strong> et <strong>IBO Player Pro</strong>.
                Installez l’une des deux sur votre Smart TV, Android TV ou Fire Stick, envoyez-nous l’adresse MAC affichée et
                nous activons votre abonnement. Sur iPhone et iPad, utilisez Smarters Player Lite.</p>
            <div class="filter-pills" data-install-filters><button class="active" data-filter="all">Tout</button><button
                    data-filter="smart-tv">Smart TV</button><button data-filter="android">Android</button><button
                    data-filter="fire-stick">Fire Stick</button><button data-filter="ios">iPhone / iPad</button></div>
        </div>
    </section>
    <nav class="installation-tabs">
        <div class="container">
            @foreach ([['smart-tv', 'Smart TV'], ['android', 'Android TV'], ['fire-stick', 'Fire Stick'], ['ios', 'iPhone / iPad']] as [$id, $name])
                <a href="#{{ $id }}">{{ $name }}</a>
            @endforeach
        </div>
    </nav>
    <section class="section installation-content">
        <div class="container narrow-wide">
            <div class="install-apps">
                @foreach ([['HOT Player', 'Application simple et rapide, idéale pour les Smart TV et les box Android.'], ['IBO Player Pro', 'Interface moderne avec chaînes, films et séries bien organisés.']] as [$appName, $appText])
                    <article class="guide-card">
                        <h3>{{ $appName }} <small>Recommandé</small></h3>
                        <p>{{ $appText }}</p>
                    </article>
                @endforeach
            </div>
            @php
                $activation = [
                    'Ouvrez l’application : l’écran d’accueil affiche votre adresse MAC et votre Device Key.',
                    'Prenez une photo de cet écran et envoyez-la-nous via WhatsApp.',
                    'Nous activons votre application et ajoutons votre playlist Beyond Reda.',
                    'Fermez puis rouvrez l’application : vos chaînes, films et séries apparaissent.',
                ];
                $guides = [
                    [
                        'smart-tv',
                        '▣',
                        'Smart TV Samsung / LG',
                        'Installer Beyond Reda sur votre Smart TV',
                        array_merge([
                            'Ouvrez la boutique d’applications de votre TV (Samsung Apps ou LG Content Store).',
                            'Recherchez HOT Player ou IBO Player Pro, puis installez l’application.',
                        ], $activation),
                    ],
                    [
                        'android',
                        '◉',
                        'Android TV / Android Box',
                        'Sony, Philips, TCL, Xiaomi Mi Box, Nvidia Shield et smartphone Android',
                        array_merge([
                            'Ouvrez le Google Play Store.',
                            'Recherchez HOT Player ou IBO Player Pro, puis installez l’application.',
                        ], $activation),
                    ],
                    [
                        'fire-stick',
                        '▰',
                        'Amazon Fire Stick',
                        'Installation sur Fire TV Stick',
                        array_merge([
                            'Recherchez HOT Player ou IBO Player Pro dans l’Amazon Appstore et installez l’application.',
                            'Si elle n’apparaît pas, contactez-nous sur WhatsApp : nous vous guidons pour l’installer avec Downloader.',
                        ], $activation),
                    ],
                    [
                        'ios',
                        '●',
                        'iPhone / iPad',
                        'Regarder Beyond Reda sur iOS',
                        [
                            'Ouvrez l’App Store.',
                            'Recherchez Smarters Player Lite, puis installez l’application.',
                            'Ouvrez l’application et appuyez sur Add New User.',
                            'Choisissez Login with Xtream Codes API.',
                            'Saisissez les informations que vous recevez via WhatsApp.',
                            'Appuyez sur Add User et commencez à regarder.',
                        ],
                        'Smarters Player Lite',
                    ],
                ];
            @endphp
            @foreach ($guides as $guide)
                @php([$id, $icon, $title, $subtitle, $steps] = $guide)
                @php($app = $guide[5] ?? null)
                <article class="install-guide" id="{{ $id }}" data-install-guide="{{ $id }}">
                    <header><span>{{ $icon }}</span>
                        <div>
                            <h2>{{ $title }}</h2>
                            <p>{{ $subtitle }}</p>
                        </div>
                    </header>
                    <div class="guide-card">
                        <h3>{{ $app ?? 'HOT Player ou IBO Player Pro' }} <small>Recommandé</small></h3>
                        <ol>
                            @foreach ($steps as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                        @if ($app)
                            <div class="credentials"><span><b>Nom</b> Beyond Reda</span><span><b>Nom d’utilisateur</b> Votre
                                    nom d’utilisateur</span><span><b>Mot de passe</b> Votre mot de passe</span><span><b>URL
                                        du serveur</b> Votre lien serveur</span></div>
                        @else
                            <div class="credentials"><span><b>Application</b> HOT Player ou IBO Player Pro</span><span><b>Adresse
                                        MAC</b> Affichée dans l’application</span><span><b>Device Key</b> Affichée dans
                                    l’application</span><span><b>À envoyer</b> Par WhatsApp</span></div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    <section class="support-banner">
        <div class="container">
            <div><span class="eyebrow">Besoin d'aide ?</span>
                <h2>Notre équipe support vous accompagne étape par étape</h2>
                <p>Une assistance personnalisée pour l'installation, l'activation et la configuration sur tous vos
                    appareils.</p>
            </div><a class="btn btn-primary" href="{{ \App\Support\WhatsApp::link("Bonjour Beyond Reda 👋\nJ'ai besoin d'aide pour installer mon abonnement.") }}" target="_blank" rel="noopener">Support WhatsApp</a>
        </div>
    </section>
    <section class="section world-section">
        <div class="container"><x-section-heading eyebrow="Beyond Reda dans le monde"
                title="Des chaînes internationales pour <span>tous les téléspectateurs</span>" /><x-world-grid /></div>
    </section>
    <section class="section faq-section">
        <div class="container narrow"><x-section-heading eyebrow="FAQ Beyond Reda"
                title="Questions fréquentes <span>sur Beyond Reda</span>" /><x-faq /></div>
    </section>
@endsection
