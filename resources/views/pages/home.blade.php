@extends('layouts.app')
@section('title', 'Beyond Reda Official | Meilleur abonnement TV & streaming 2026')
@section('description', 'Découvrez Beyond Reda avec la TV en direct, le sport, les films et les séries en HD,
    Full HD et 4K sur tous vos appareils.')

@section('content')
    <section class="home-hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">● Beyond Reda TV</span>
                <h1>Beyond Reda pour<br>une expérience<br><em>TV moderne</em></h1>
                <p>Choisissez <strong>Beyond Reda</strong> et découvrez une expérience de visionnage complète avec
                    <strong>Beyond Reda</strong>. Profitez de chaînes en direct, de sports, de films et de séries
                    en qualité HD, Full HD, 4K et UHD.</p>
                <div class="hero-offer"><small>Abonnement 12 mois Beyond Reda</small><strong>DH299</strong><span>⭐ Premium 12 mois : 399 DH</span></div>
                <div class="hero-actions"><a class="btn btn-primary" href="{{ \App\Support\WhatsApp::link("Bonjour Beyond Reda 👋\nJe souhaite commander un abonnement 12 mois (Normal 299 DH ou Premium 399 DH).") }}" target="_blank" rel="noopener">💬
                        Commander Beyond Reda</a><a class="text-link" href="#prix">Voir les offres →</a></div>
            </div>
            <div class="hero-visual">
                <div class="visual-label top">📺 <b>Beyond Reda</b><small>Chaînes en direct, sport &
                        divertissement</small></div>
                <img src="/images/content/photo-1601944179066-29786cb9d32a-w900.jpg"
                    alt="Beyond Reda sur un téléviseur moderne">
                <div class="visual-label bottom">⚡ <b>Beyond Reda activé rapidement</b><small>Activation sous 5 à 15
                        min</small></div>
            </div>
        </div>
    </section>

    <section class="trust-strip">
        <div class="container"><span>🔒 Paiement sécurisé</span><span>⚡ Activation rapide</span><span>◉ 99,9 % de
                disponibilité</span><span>💬 Support WhatsApp 24/7</span><span>◈ HD · 4K · UHD</span><span>▣ Tous les
                appareils</span></div>
    </section>

    <section class="stats-section section">
        <div class="container stats-grid">
            <article><b>35K+</b><span>Chaînes TV en direct</span><small>Beyond Reda</small></article>
            <article><b>179K+</b><span>Films & Séries</span><small>Contenu Premium</small></article>
            <article><b>10K+</b><span>Clients actifs</span><small>Partout dans le monde</small></article>
            <article><b>4.9/5</b><span>Note élevée</span><small>Satisfaction client</small></article>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container"><x-section-heading light eyebrow="Sport en direct"
                title="Regardez toutes les <span>chaînes de sport en direct</span>"
                text="Profitez de tous les sports populaires en Full HD & 4K sans mise en mémoire tampon." />
            @php $sports=[['Football','Ligue 1 • Ligue des Champions • Premier League','/images/content/voetbal.jpg'],['Formule 1','Toutes les courses en direct en HD & 4K','/images/content/formule1.jpg'],['Tennis','ATP • WTA • Grands Chelems','/images/content/tennis.jpg'],['Padel','Compétitions internationales en direct','/images/content/padel.jpg'],['Hockey','Compétitions françaises & internationales','/images/content/hockey.jpg'],['Cyclisme','Tour de France • Giro • Vuelta','/images/content/wielrennen.jpg']]; @endphp
            <div class="sports-grid">
                @foreach ($sports as [$name, $text, $image])
                    <article style="--image:url('{{ $image }}')">
                        <div>
                            <h3>{{ $name }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section benefits">
        <div class="container"><x-section-heading eyebrow="Pourquoi choisir Beyond Reda"
                title="Beyond Reda pour une <span>expérience moderne</span>"
                text="Accès rapide, performances stables, haute qualité d'image et compatibilité avec tous vos appareils préférés." />
            <div class="feature-grid">
                @foreach ([['⚡', 'Activation rapide', 'Après votre commande, vous recevez généralement les informations nécessaires sous 5 à 15 minutes.'], ['◉', 'Expérience stable', 'Des performances fluides et fiables pour le divertissement en direct, les films, les séries et le sport.'], ['4K', 'HD, Full HD, 4K & UHD', 'Profitez au maximum de votre écran et de votre connexion Internet sur les appareils compatibles.'], ['▣', 'Sur tous vos appareils', 'Samsung, LG, Android TV, Fire Stick, Apple TV, mobile, ordinateur portable et PC.'], ['💬', 'Support via WhatsApp', 'Une assistance personnalisée pour l installation, la configuration, les appareils et les questions générales.'], ['▶', 'Divertissement complet', 'Chaînes en direct, films, séries, sports, documentaires et contenus internationaux.']] as [$icon, $title, $text])
                    <article><span>{{ $icon }}</span>
                        <h3>{{ $title }}</h3>
                        <p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section pricing-section" id="prix">
        <div class="container">
            <x-section-heading eyebrow="Abonnements Beyond Reda"
                title="Choisissez votre abonnement <span>12 mois</span>"
                text="Deux formules annuelles : Normal ou Premium. Paiement unique, activation rapide." />
            <div class="pricing-grid pricing-grid-2">
                <x-pricing-card name="12 Mois Normal" label="Abonnement annuel"
                    description="Tout l'essentiel pour regarder la TV, le sport et les films toute l'année." :prices="[1 => 299]"
                    :features="[
                        '12 mois d accès complet',
                        '35 000+ chaînes TV en direct',
                        '179 000+ films et séries',
                        'HD et Full HD',
                        'EPG et Replay TV inclus',
                        'Actif sous 5 à 15 minutes',
                    ]" />
                <x-pricing-card name="12 Mois Premium" label="Abonnement annuel premium"
                    description="La meilleure qualité avec des serveurs premium et un support prioritaire." :prices="[1 => 399]"
                    :features="[
                        '12 mois d accès complet',
                        '35 000+ chaînes premium en direct',
                        '179 000+ films, séries et sports',
                        'SD, HD, FHD, 4K et UHD',
                        'Serveurs anti-buffering avancés',
                        'Support VIP WhatsApp 24/7',
                    ]" popular />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container"><x-section-heading eyebrow="Appareils Beyond Reda"
                title="Regardez Beyond Reda <span>sur tous vos appareils</span>"
                text="Installation simple et performances optimales sur TV, mobile, tablette et ordinateur." />
            <div class="devices-grid">
                @foreach ([['▣', 'Samsung Smart TV', 'Plateforme Tizen'], ['▣', 'LG Smart TV', 'Compatible webOS'], ['◉', 'Android TV', 'Sony, Philips & TCL'], ['▰', 'Fire TV Stick', 'Streaming Amazon'], ['●', 'Apple TV', 'Compatible tvOS'], ['▤', 'MAG & Formuler', 'Box TV'], ['▯', 'Android & iPhone', 'Streaming mobile'], ['▱', 'Windows & Mac', 'Ordinateur & portable']] as [$icon, $name, $text])
                    <article><span>{{ $icon }}</span>
                        <h3>{{ $name }}</h3>
                        <p>{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section steps-section">
        <div class="container split">
            <div><x-section-heading eyebrow="Beyond Reda" title="Commencez rapidement avec <span>Beyond Reda</span>"
                    text="Du choix du forfait au visionnage, en quatre étapes simples." />
                @foreach ([['Choisissez votre abonnement', 'Sélectionnez la durée et le nombre d appareils.'], ['Commandez via WhatsApp', 'Recevez une assistance personnalisée pour votre commande.'], ["Recevez vos informations","Vos données d'activation arrivent généralement sous 5 à 15 minutes."], ['Commencez à regarder', 'Ajoutez vos informations dans votre application TV préférée.']] as $i => [$title, $text])
                    <div class="step"><b>{{ $i + 1 }}</b>
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <img src="/images/content/photo-1593784991095-a205069470b6-w1200.jpg"
                alt="Beyond Reda sur un téléviseur">
        </div>
    </section>

    <section class="section content-grid-section">
        <div class="container"><x-section-heading eyebrow="Offre Beyond Reda"
                title="Tout pour vos <span>moments de divertissement</span>"
                text="Sports en direct, films, séries, contenus pour enfants, documentaires et chaînes internationales au même endroit." />
            <div class="content-cards">
                @foreach ([['Sport en direct', 'Sports & Matchs', '/images/content/photo-1540747913346-19e32dc3e97e-w900.jpg'], ['Films', 'Films en HD & 4K', '/images/content/photo-1489599849927-2ee91cede3ba-w900.jpg'], ['Séries', 'Séries populaires', '/images/content/photo-1601944179066-29786cb9d32a-w900.jpg'], ['Enfants', 'Pour toute la famille', '/images/content/photo-1503919545889-aef636e10ad4-w900.jpg'], ['Documentaires', 'Nature & Connaissances', '/images/content/photo-1500530855697-b586d89ba3ee-w900.jpg'], ['International', 'Chaînes internationales', '/images/content/photo-1521295121783-8a321d551ad2-w900.jpg']] as [$tag, $title, $image])
                    <article><img src="{{ $image }}" alt="{{ $title }}">
                        <div><span>{{ $tag }}</span>
                            <h3>{{ $title }}</h3>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container narrow"><x-section-heading eyebrow="FAQ Beyond Reda"
                title="Questions fréquentes <span>sur Beyond Reda</span>"
                text="Trouvez rapidement une réponse ou contactez-nous directement via WhatsApp." /><x-faq
                :limit="6" /></div>
    </section>
@endsection
