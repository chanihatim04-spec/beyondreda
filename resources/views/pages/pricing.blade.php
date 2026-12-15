@extends('layouts.app')
@section('title', 'Beyond Reda – Meilleur Abonnement TV & Streaming 2026')
@section('body-class', 'dark-page')
@section('content')

    <section class="pricing-hero section-dark section">
        <div class="container">
            <x-section-heading light eyebrow="Abonnements Beyond Reda"
                title="Choisissez votre abonnement <span>12 mois</span>"
                text="Deux formules annuelles : Normal ou Premium. Paiement unique, activation rapide." />
            <div class="pricing-grid pricing-grid-2"><x-pricing-card name="12 Mois Normal" label="Abonnement annuel"
                    description="Tout l’essentiel pour regarder la TV, le sport et les films toute l’année." :prices="[1 => 299]"
                    :features="[
                        '12 mois d’accès complet',
                        '35.000+ chaînes TV en direct',
                        '179.000+ films et séries',
                        'HD et Full HD',
                        'EPG et Replay TV inclus',
                        'Aide à l’installation incluse',
                        'Actif sous 5 à 15 minutes',
                    ]" /><x-pricing-card name="12 Mois Premium" label="Abonnement annuel premium"
                    description="La meilleure qualité avec des serveurs premium et un support prioritaire." :prices="[1 => 399]" :features="[
                        '12 mois d’accès complet',
                        '35.000+ chaînes premium en direct',
                        '179.000+ films, séries et sport',
                        'SD, HD, FHD, 4K et UHD',
                        'Serveurs anti-buffering avancés',
                        'EPG et Replay TV inclus',
                        'Support VIP WhatsApp 24/7',
                    ]"
                    popular />
            </div>
        </div>
    </section>
    <section class="trust-strip light">
        <div class="container"><span>🔒 Paiement sécurisé</span><span>⚡ Sous 5 à 15 minutes</span><span>◈ HD · 4K · UHD</span><span>▣ Tous les
                appareils</span><span>💬 Support 24/7</span></div>
    </section>
@endsection
