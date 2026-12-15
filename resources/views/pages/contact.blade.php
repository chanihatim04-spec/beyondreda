@extends('layouts.app')
@section('title', 'Beyond Reda Contact – Assistance Rapide & Support Personnalisé')
@section('content') <section class="editorial-hero contact-hero">
        <div class="container">
            <div>
                <div class="editorial-brand"><b>BR</b><span>Beyond Reda<small>Centre de Contact</small></span></div><span
                    class="eyebrow">● Service client 24/7</span>
                <h1>Contactez <em>Beyond Reda</em></h1>
                <p>Besoin d'aide ? Notre équipe vous accompagne rapidement pour l'installation, l'activation, les
                    abonnements, les appareils et les questions techniques.</p>
            </div>
            <div class="editorial-stats">
                <article><b>&lt;2 Min</b><span>Temps de réponse moyen</span></article>
                <article><b>24/7</b><span>Support disponible</span></article>
                <article><b>4.9/5</b><span>Satisfaction client</span></article>
                <article><b>FR/UE</b><span>Assistance</span></article>
            </div>
        </div>
    </section>
    <section class="contact-shortcuts">
        <div class="container">
            @foreach ([['💬', 'WhatsApp', 'Assistance directe pour l’installation et la commande.'], ['✉️', 'E-mail', 'Envoyez votre question et recevez une assistance claire.'], ['⚡', 'Activation Rapide', 'Données généralement envoyées sous 5 à 15 minutes.'], ['📝', 'Formulaire de contact', 'Décrivez facilement et précisément votre demande.']] as [$icon, $name, $text])
                <article><span>{{ $icon }}</span>
                    <h3>{{ $name }}</h3>
                    <p>{{ $text }}</p>
                </article>
            @endforeach
        </div>
    </section>
    <section class="section contact-section">
        <div class="container contact-grid">
            <div><span class="eyebrow">Envoyez-nous un message</span>
                <h2>Comment pouvons-nous vous aider ?</h2>
                <p>Remplissez le formulaire. Pour obtenir une réponse plus rapide, vous pouvez nous contacter directement
                    sur WhatsApp.</p>
                <div class="contact-details"><a href="{{ config('services.beyondreda.whatsapp') }}"><span>💬</span>
                        <div><small>WhatsApp</small><b>Démarrer une conversation</b></div>
                    </a><a href="mailto:{{ config('services.beyondreda.email') }}"><span>✉</span>
                        <div><small>E-mail</small><b>{{ config('services.beyondreda.email') }}</b></div>
                    </a><a href="{{ config('services.beyondreda.instagram') }}" target="_blank" rel="noopener"><span><i class="fab fa-instagram"></i></span>
                        <div><small>Instagram</small><b>@beyondreda</b></div>
                    </a>
                    <div><span>◷</span>
                        <div><small>Disponibilité</small><b>24 heures sur 24, 7 jours sur 7</b></div>
                    </div>
                </div>
            </div>
            <form class="contact-form" method="post" action="{{ route('contact.submit') }}">@csrf @if (session('success'))
                    <div class="alert success">{{ session('success') }}</div>
                    @push('scripts')<script>window.fbq && fbq('track', 'Lead');</script>@endpush
                    @endif @if ($errors->any())
                        <div class="alert error"><b>Veuillez vérifier les champs indiqués.</b></div>
                    @endif
                    <div class="form-row"><label>Nom<input type="text" name="name" value="{{ old('name') }}"
                                placeholder="Votre nom" required>
                            @error('name')
                                <small>{{ $message }}</small>
                            @enderror
                        </label>
                        <label>E-mail<input type="email" name="email" value="{{ old('email') }}"
                                placeholder="votre@email.fr" required>
                            @error('email')
                                <small>{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                    <div class="form-row"><label>Téléphone<input type="tel" name="phone" value="{{ old('phone') }}"
                                placeholder="+33 0 00 00 00 00"></label><label>Sujet<select name="subject" required>
                                <option value="">Choisissez un sujet</option>
                                @foreach (['Abonnement', 'Installation', 'Activation', 'Question technique', 'Autre question'] as $subject)
                                    <option @selected(old('subject') === $subject)>{{ $subject }}</option>
                                @endforeach
                            </select>
                            @error('subject')
                                <small>{{ $message }}</small>
                            @enderror
                        </label>
                    </div> <label>Message
                        <textarea name="message" rows="6" placeholder="Décrivez votre demande ici..." required>{{ old('message') }}</textarea>
                        @error('message')
                            <small>{{ $message }}</small>
                        @enderror
                    </label> <label class="check"><input type="checkbox" name="privacy" value="1"
                            required><span>J'accepte que mes données soient utilisées pour répondre à ma
                            demande.</span></label> <button class="btn btn-primary btn-block" type="submit">Envoyer le
                        message →</button>
            </form>
        </div>
    </section>
    <section class="section faq-section">
        <div class="container narrow">
            <x-section-heading eyebrow="Questions fréquentes"
                title="La réponse à votre question se trouve peut-être <span>déjà ici</span>" />
            <x-faq :limit="5" />
        </div>
    </section>
@endsection
