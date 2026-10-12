@extends('layouts.app')
@section('title', 'Beyond Reda – Meilleur Abonnement IPTV Maroc 2026')
@section('body-class', 'dark-page')
@section('content')

    <section class="pricing-hero section-dark section">
        <div class="container">
            <div class="offer-countdown dark">
                <div><b>🔥 Offre temporaire Beyond Reda</b><span>Profitez-en avant la fin de l’offre</span></div>
                <div class="count-boxes" data-countdown-boxes>
                    <b>24<small>h</small></b><b>00<small>min</small></b><b>00<small>sec</small></b></div>
            </div><x-section-heading light eyebrow="Abonnements Beyond Reda"
                title="Choisissez votre forfait et le nombre d’<span>appareils</span>"
                text="Sélectionnez 1, 2 ou 3 appareils. Le prix s’adapte automatiquement à votre choix." />
            <div class="pricing-grid"><x-pricing-card name="3 Mois IPTV" label="Forfait de démarrage"
                    description="Un forfait flexible pour découvrir notre service premium." :prices="[1 => 35.99, 2 => 59.99, 3 => 79.99]"
                    :features="[
                        '35.000+ chaînes TV en direct',
                        '179.000+ films et séries',
                        'HD, Full HD, 4K et UHD',
                        'Serveurs européens premium',
                        'EPG et Replay TV inclus',
                        'Aide à l’installation incluse',
                        'Actif sous 5 à 15 minutes',
                    ]" /><x-pricing-card name="6 Mois IPTV" label="Forfait populaire"
                    description="Plus de mois et un prix plus avantageux par appareil." :prices="[1 => 45.99, 2 => 79.99, 3 => 109.99]" :features="[
                        '35.000+ chaînes premium en direct',
                        '179.000+ films et séries',
                        'Sport en direct et TV internationale',
                        'Serveurs anti-buffering avancés',
                        'EPG et Replay TV inclus',
                        'Assistance à l’installation gratuite',
                    ]"
                    popular /><x-pricing-card name="12 + 2 Mois Gratuits" label="Meilleur rapport qualité-prix"
                    description="Le meilleur prix par mois avec deux mois offerts." :prices="[1 => 69.99, 2 => 119.99, 3 => 159.99]" :features="[
                        '14 mois d’accès complet',
                        '35.000+ chaînes TV premium',
                        '179.000+ films, séries et sport',
                        'SD, HD, FHD, 4K et UHD',
                        'Garantie satisfaction de 7 jours',
                        'Support VIP WhatsApp 24/7',
                    ]" />
            </div>
        </div>
    </section>
    <section class="trust-strip light">
        <div class="container"><span>🔒 Paiement sécurisé</span><span>⚡ Sous 5 à 15 minutes</span><span>📺 35.000+
                chaînes</span><span>🎬 179.000+ VOD</span><span>💬 Support 24/7</span></div>
    </section>
    <section class="section">
        <div class="container"><x-section-heading eyebrow="Liste des chaînes Beyond Reda"
                title="Découvrez l’univers complet des <span>chaînes</span>"
                text="TV en direct, sport, films, séries, documentaires et chaînes internationales sur tous vos appareils." />
            <div class="channel-table">
                <div class="table-head"><b>Type</b><b>Contenu</b><b>Catégorie</b><b>Zone</b></div>
                @foreach ([['TV', 'Chaînes françaises & européennes', 'Divertissement', '🇫🇷'], ['LIVE', 'TV en direct pour tous les jours', 'TV en direct', '🌍'], ['SPORT', 'Sport, Football, F1 & Plus', 'Sport', '⚽'], ['VOD', 'Films & Séries à la demande', 'Films & Séries', '🎬'], ['TV', 'Documentaires & Connaissances', 'Documentaires', '🌍'], ['TV', 'Enfants & Famille', 'Famille', '👨‍👩‍👧'], ['WORLD', 'Chaînes internationales de 120+ pays', 'International', '🌍']] as $row)
                    <div>
                        @foreach ($row as $value)
                            <span>{{ $value }}</span>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="section world-section">
        <div class="container"><x-section-heading eyebrow="Beyond Reda dans le monde"
                title="Des chaînes internationales pour <span>chaque spectateur</span>"
                text="Chaînes françaises et internationales, sport en direct, films et divertissement en haute qualité." /><x-world-grid />
        </div>
    </section>
    <section class="section faq-section">
        <div class="container narrow"><x-section-heading eyebrow="FAQ Beyond Reda"
                title="Questions fréquentes <span>sur Beyond Reda</span>" /><x-faq /></div>
    </section>
@endsection
