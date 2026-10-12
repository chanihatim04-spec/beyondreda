@extends('layouts.app')
@section('title', 'Questions fréquentes | Beyond Reda Maroc')
@section('content')
    <section class="inner-hero faq-hero">
        <div class="container"><span class="eyebrow">Support Beyond Reda</span>
            <h1>Questions fréquentes<br><em>clairement expliquées</em></h1>
            <p>Tout sur les abonnements, les appareils, l'installation, l'activation et l'assistance au même endroit.</p><a
                class="btn btn-primary" href="{{ config('services.beyondreda.whatsapp') }}">Demander via WhatsApp</a>
        </div>
    </section>
    <section class="section faq-section">
        <div class="container narrow"><x-faq /></div>
    </section>
    <section class="support-banner">
        <div class="container">
            <div><span class="eyebrow">Une autre question ?</span>
                <h2>Notre équipe est à votre disposition</h2>
                <p>Contactez-nous pour obtenir une assistance personnalisée concernant votre abonnement ou votre
                    installation.</p>
            </div><a class="btn btn-primary" href="{{ route('contact') }}">Nous contacter</a>
        </div>
    </section>
@endsection
