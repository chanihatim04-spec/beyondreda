@extends('layouts.app')
@section('title', $article['title'].' | Beyond Reda Blog')
@section('content')
<article class="article-page">
    <header class="article-hero">
        <div class="container narrow"><a href="{{ route('blog') }}">← Retour au blog</a><span class="article-category">{{ $article['category'] }}</span>
            <h1>{{ $article['title'] }}</h1>
            <p>{{ $article['excerpt'] }}</p>
            <div>{{ $article['date'] }} · {{ $article['read'] }} de lecture</div>
        </div>
    </header>
    <div class="container article-body"><img class="article-cover" src="{{ $article['image'] }}" alt="{{ $article['title'] }}">
        <p>Une bonne installation commence par une connexion Internet stable et une application adaptée à votre appareil. Avec les bons réglages, vous pouvez commencer rapidement et éviter les problèmes de mise en mémoire tampon.</p>
        <h2>De quoi avez-vous besoin ?</h2>
        <ul>
            <li>Un abonnement Beyond Reda actif</li>
            <li>Votre nom d'utilisateur, votre mot de passe et l'URL du serveur</li>
            <li>Un appareil compatible et une application TV à jour</li>
            <li>Une connexion Internet stable</li>
        </ul>
        <h2>Commencer étape par étape</h2>
        <p>Installez HOT Player ou IBO Player Pro depuis la boutique d'applications officielle de votre appareil. Ouvrez l'application, envoyez-nous via WhatsApp l'adresse MAC et la Device Key affichées, puis redémarrez l'application une fois l'activation faite. Ajoutez ensuite vos chaînes préférées afin de les retrouver rapidement.</p>
        <div class="article-callout"><b>Besoin d'aide ?</b>
            <p>Notre équipe vous accompagne via WhatsApp pour choisir la bonne application et les réglages adaptés à votre appareil.</p><a class="btn btn-primary" href="{{ \App\Support\WhatsApp::link("Bonjour Beyond Reda 👋\nJ'ai besoin d'aide pour installer mon abonnement.") }}" target="_blank" rel="noopener">Demander de l'aide à l'installation</a>
        </div>
        <h2>Éviter les problèmes</h2>
        <p>Privilégiez une connexion par câble réseau ou un signal Wi-Fi 5 GHz puissant. Fermez les applications inutilisées, redémarrez votre routeur en cas de problème de connexion et maintenez l'application à jour.</p>
    </div>
</article>
@endsection
