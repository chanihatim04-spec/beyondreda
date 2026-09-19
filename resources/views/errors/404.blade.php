@extends('layouts.app')
@section('title', 'Page introuvable | IPTV SHINJI')
@section('content')
<section class="error-page">
    <div class="container"><span>404</span>
        <h1>Cette page n'existe pas.</h1>
        <p>Le lien a peut-être été déplacé ou n'est plus disponible.</p><a class="btn btn-primary" href="{{ route('home') }}">Retour à l'accueil</a>
    </div>
</section>
@endsection
