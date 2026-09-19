@extends('layouts.app')
@section('title', 'TV SHINJI Official | Meilleur IPTV à acheter en Maroc 2026')
@section('description', 'Découvrez IPTV SHINJI Maroc avec la TV en direct, le sport, les films et les séries en HD,
    Full HD et 4K sur tous vos appareils.')

@section('content')
    <section class="home-hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">● TV SHINJI & IPTV SHINJI Maroc</span>
                <h1>TV SHINJI pour<br>une expérience moderne<br><em>IPTV SHINJI<br>Maroc</em></h1>
                <p>Choisissez <strong>TV SHINJI</strong> et découvrez une expérience de visionnage complète avec
                    <strong>IPTV SHINJI</strong> en Maroc. Profitez de chaînes en direct, de sports, de films et de séries
                    en qualité HD, Full HD, 4K et UHD.</p>
                <div class="hero-offer"><small>Pack annuel TV SHINJI populaire</small><strong>DH69,99</strong><span>🎁 12 + 3
                        mois IPTV SHINJI OFFERTS</span></div>
                <div class="hero-actions"><a class="btn btn-primary" href="{{ config('services.SHINJI.whatsapp') }}">💬
                        Commander TV SHINJI</a><a class="text-link" href="#prix">Voir les offres →</a></div>
            </div>
            <div class="hero-visual">
                <div class="visual-label top">📺 <b>TV SHINJI Maroc</b><small>Chaînes en direct, sport &
                        divertissement</small></div>
                <img src="https://images.unsplash.com/photo-1601944179066-29786cb9d32a?auto=format&fit=crop&w=900&q=80"
                    alt="TV SHINJI sur un téléviseur moderne">
                <div class="visual-label bottom">⚡ <b>IPTV SHINJI activé rapidement</b><small>Activation sous 5 à 15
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
            <article><b>35K+</b><span>Chaînes TV en direct</span><small>IPTV SHINJI</small></article>
            <article><b>179K+</b><span>Films & Séries</span><small>Contenu Premium</small></article>
            <article><b>10K+</b><span>Clients actifs</span><small>Maroc & Europe</small></article>
            <article><b>4.9/5</b><span>Note élevée</span><small>Satisfaction client</small></article>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container"><x-section-heading light eyebrow="Sport en direct"
                title="Regardez toutes les <span>chaînes de sport en direct</span>"
                text="Profitez de tous les sports populaires en Full HD & 4K sans mise en mémoire tampon." />
            @php $sports=[['Football','Ligue 1 • Ligue des Champions • Premier League','https://iptv-SHINJI.com/wp-content/uploads/2026/08/voetbal.jpg'],['Formule 1','Toutes les courses en direct en HD & 4K','https://iptv-SHINJI.com/wp-content/uploads/2026/08/formule1.jpg'],['Tennis','ATP • WTA • Grands Chelems','https://iptv-SHINJI.com/wp-content/uploads/2026/08/tennis.jpg'],['Padel','Compétitions internationales en direct','https://iptv-SHINJI.com/wp-content/uploads/2026/08/padel.jpg'],['Hockey','Compétitions françaises & internationales','https://iptv-SHINJI.com/wp-content/uploads/2026/08/hockey.jpg'],['Cyclisme','Tour de Maroc • Giro • Vuelta','https://iptv-SHINJI.com/wp-content/uploads/2026/08/wielrennen.jpg']]; @endphp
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
        <div class="container"><x-section-heading eyebrow="Pourquoi choisir TV SHINJI"
                title="TV SHINJI pour une expérience moderne <span>en Maroc</span>"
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
            <div class="offer-countdown">
                <div><b>🔥 Offre TV SHINJI temporaire</b><span>Découvrez votre forfait avant la fin de l'offre</span></div>
                <div class="count-boxes" data-countdown-boxes>
                    <b>24<small>heures</small></b><b>00<small>min</small></b><b>00<small>sec</small></b></div>
            </div><x-section-heading eyebrow="Abonnements TV SHINJI"
                title="Choisissez votre forfait pour <span>1, 2 ou 3 appareils</span>"
                text="Sélectionnez le nombre d'appareils et consultez directement le prix de votre forfait." />
            <div class="pricing-grid">
                <x-pricing-card name="3 Mois IPTV" label="Pack découverte"
                    description="Un forfait flexible pour découvrir notre service premium." :prices="[1 => 35.99, 2 => 59.99, 3 => 79.99]"
                    :features="[
                        '35 000+ chaînes TV en direct',
                        '179 000+ films et séries',
                        'HD, Full HD, 4K et UHD',
                        'EPG et Replay TV inclus',
                        'Actif sous 5 à 15 minutes',
                    ]" />
                <x-pricing-card name="6 Mois IPTV" label="Pack populaire"
                    description="Plus de mois avec un prix plus avantageux par appareil." :prices="[1 => 45.99, 2 => 79.99, 3 => 109.99]"
                    :features="[
                        '35 000+ chaînes premium en direct',
                        '179 000+ films et séries',
                        'Sports en direct et TV internationale',
                        'Serveurs européens premium',
                        'Service client WhatsApp rapide',
                    ]" popular />
                <x-pricing-card name="12 + 2 Mois Offerts" label="Meilleur rapport qualité-prix"
                    description="Le meilleur prix mensuel avec deux mois offerts." :prices="[1 => 69.99, 2 => 119.99, 3 => 159.99]" :features="[
                        '14 mois d accès complet',
                        '35 000+ chaînes TV premium',
                        '179 000+ films, séries et sports',
                        'Garantie satisfaction de 7 jours',
                        'Support VIP WhatsApp 24/7',
                    ]" />
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container"><x-section-heading eyebrow="Appareils IPTV SHINJI"
                title="Regardez IPTV SHINJI <span>sur tous vos appareils</span>"
                text="Installation simple et performances optimales sur TV, mobile, tablette et ordinateur." />
            <div class="devices-grid">
                @foreach ([['▣', 'Samsung Smart TV', 'Plateforme Tizen'], ['▣', 'LG Smart TV', 'Compatible webOS'], ['◉', 'Android TV', 'Sony, Philips & TCL'], ['▰', 'Fire TV Stick', 'Streaming Amazon'], ['●', 'Apple TV', 'Compatible tvOS'], ['▤', 'MAG & Formuler', 'Box IPTV'], ['▯', 'Android & iPhone', 'Streaming mobile'], ['▱', 'Windows & Mac', 'Ordinateur & portable']] as [$icon, $name, $text])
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
            <div><x-section-heading eyebrow="TV SHINJI Maroc" title="Commencez rapidement avec <span>TV SHINJI</span>"
                    text="Du choix du forfait au visionnage, en quatre étapes simples." />
                @foreach ([['Choisissez votre abonnement', 'Sélectionnez la durée et le nombre d appareils.'], ['Commandez via WhatsApp', 'Recevez une assistance personnalisée pour votre commande.'], ["Recevez vos informations","Vos données d'activation arrivent généralement sous 5 à 15 minutes."], ['Commencez à regarder', 'Ajoutez vos informations dans votre application IPTV préférée.']] as $i => [$title, $text])
                    <div class="step"><b>{{ $i + 1 }}</b>
                        <div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <img src="https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=1200&q=80"
                alt="IPTV sur un téléviseur">
        </div>
    </section>

    <section class="section content-grid-section">
        <div class="container"><x-section-heading eyebrow="Offre IPTV SHINJI"
                title="Tout pour vos <span>moments de divertissement</span>"
                text="Sports en direct, films, séries, contenus pour enfants, documentaires et chaînes internationales au même endroit." />
            <div class="content-cards">
                @foreach ([['Sport en direct', 'Sports & Matchs', 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?auto=format&fit=crop&w=900&q=80'], ['Films', 'Films en HD & 4K', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=900&q=80'], ['Séries', 'Séries populaires', 'https://images.unsplash.com/photo-1601944179066-29786cb9d32a?auto=format&fit=crop&w=900&q=80'], ['Enfants', 'Pour toute la famille', 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=900&q=80'], ['Documentaires', 'Nature & Connaissances', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80'], ['International', 'Chaînes internationales', 'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?auto=format&fit=crop&w=900&q=80']] as [$tag, $title, $image])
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
        <div class="container narrow"><x-section-heading eyebrow="FAQ IPTV SHINJI"
                title="Questions fréquentes <span>sur IPTV SHINJI</span>"
                text="Trouvez rapidement une réponse ou contactez-nous directement via WhatsApp." /><x-faq
                :limit="6" /></div>
    </section>
@endsection
