@extends('layouts.app')
@section('title', 'Installation Beyond Reda – Rapide, Simple & Prête en Quelques Minutes')
@section('content')
    <section class="inner-hero installation-hero">
        <div class="container"><span class="eyebrow">🛠 Guide d'installation Beyond Reda</span>
            <h1>Installer Beyond Reda :<br><em>simple et rapide</em></h1>
            <p>Installez facilement Beyond Reda Maroc sur Smart TV, Android TV, Fire Stick, MAG Box, iPhone, iPad, PC
                Windows et VLC.</p>
            <div class="filter-pills" data-install-filters><button class="active" data-filter="all">Tout</button><button
                    data-filter="smart-tv">Smart TV</button><button data-filter="android">Android</button><button
                    data-filter="fire-stick">Fire Stick</button><button data-filter="mag">MAG Box</button><button
                    data-filter="ios">iOS</button><button data-filter="windows">Windows</button><button
                    data-filter="vlc">VLC</button></div>
        </div>
    </section>
    <nav class="installation-tabs">
        <div class="container">
            @foreach ([['smart-tv', 'Smart TV'], ['android', 'Android TV'], ['fire-stick', 'Fire Stick'], ['mag', 'MAG Box'], ['ios', 'iPhone/iPad'], ['windows', 'Windows'], ['vlc', 'VLC']] as [$id, $name])
                <a href="#{{ $id }}">{{ $name }}</a>
            @endforeach
        </div>
    </nav>
    <section class="section installation-content">
        <div class="container narrow-wide">
            @php
                $guides = [
                    [
                        'smart-tv',
                        '▣',
                        'Smart TV Samsung / LG',
                        'Installer Beyond Reda Maroc sur votre Smart TV',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez l’App Store sur votre Smart TV.',
                            'Recherchez IPTV Smarters Pro ou Smarters Player Lite.',
                            'Installez l’application et ouvrez-la.',
                            'Choisissez Login with Xtream Codes API.',
                            'Saisissez les informations que vous recevez via WhatsApp.',
                            'Cliquez sur Add User et commencez à regarder.',
                        ],
                    ],
                    [
                        'android',
                        '◉',
                        'Android TV / Android Box',
                        'Sony, Philips, Xiaomi Mi Box, Nvidia Shield et smartphone Android',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez le Google Play Store.',
                            'Recherchez IPTV Smarters Pro.',
                            'Installez et ouvrez l’application.',
                            'Sélectionnez Login with Xtream Codes API.',
                            'Saisissez vos informations Beyond Reda.',
                            'Cliquez sur Add User et commencez à regarder la TV en direct.',
                        ],
                    ],
                    [
                        'fire-stick',
                        '▰',
                        'Amazon Fire Stick',
                        'Installation avec l’application Downloader',
                        'Downloader + Smarters',
                        [
                            'Allez dans Settings → My Fire TV → Developer Options.',
                            'Activez Apps from Unknown Sources.',
                            'Installez et ouvrez l’application Downloader.',
                            'Installez IPTV Smarters via le lien APK fourni.',
                            'Choisissez Xtream Codes API et saisissez vos informations.',
                        ],
                    ],
                    [
                        'mag',
                        '▤',
                        'MAG Box / Formuler',
                        'Configurer l’URL du portail',
                        'Configuration du portail',
                        [
                            'Connectez votre box au téléviseur et à Internet.',
                            'Allez dans Settings → System Settings → Servers.',
                            'Sélectionnez Portals.',
                            'Dans Portal 1 URL, saisissez votre URL de portail.',
                            'Enregistrez puis redémarrez la box.',
                            'Envoyez votre adresse MAC via WhatsApp pour l’activation.',
                        ],
                    ],
                    [
                        'ios',
                        '●',
                        'iPhone / iPad',
                        'Regarder Beyond Reda sur iOS',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez l’App Store.',
                            'Recherchez IPTV Smarters Pro.',
                            'Installez et ouvrez l’application.',
                            'Appuyez sur Add New User.',
                            'Choisissez Login with Xtream Codes API.',
                            'Saisissez vos informations Beyond Reda.',
                        ],
                    ],
                    [
                        'windows',
                        '▱',
                        'PC Windows / Ordinateur portable',
                        'Utiliser Beyond Reda sur ordinateur',
                        'IPTV Smarters pour Windows',
                        [
                            'Téléchargez IPTV Smarters pour Windows.',
                            'Installez et ouvrez le programme.',
                            'Cliquez sur Add New User.',
                            'Choisissez Xtream Codes API.',
                            'Saisissez votre serveur, nom d’utilisateur et mot de passe.',
                        ],
                    ],
                    [
                        'vlc',
                        '▶',
                        'VLC Media Player',
                        'Utiliser une playlist M3U',
                        'Installation VLC',
                        [
                            'Installez VLC Media Player.',
                            'Allez dans Media → Open Network Stream.',
                            'Collez votre URL M3U.',
                            'Cliquez sur Play.',
                            'Ouvrez View → Playlist pour afficher toutes les chaînes.',
                        ],
                    ],
                ];
            @endphp
            @foreach ($guides as [$id, $icon, $title, $subtitle, $app, $steps])
                <article class="install-guide" id="{{ $id }}" data-install-guide="{{ $id }}">
                    <header><span>{{ $icon }}</span>
                        <div>
                            <h2>{{ $title }}</h2>
                            <p>{{ $subtitle }}</p>
                        </div>
                    </header>
                    <div class="guide-card">
                        <h3>{{ $app }} <small>Recommandé</small></h3>
                        <ol>
                            @foreach ($steps as $step)
                                <li>{{ $step }}</li>
                            @endforeach
                        </ol>
                        @if ($id === 'smart-tv')
                            <div class="credentials"><span><b>Nom</b> Beyond Reda</span><span><b>Nom d’utilisateur</b> Votre
                                    nom d’utilisateur</span><span><b>Mot de passe</b> Votre mot de passe</span><span><b>URL
                                        du serveur</b> Votre lien serveur</span></div>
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
            </div><a class="btn btn-primary" href="{{ config('services.beyondreda.whatsapp') }}">Support WhatsApp</a>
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
