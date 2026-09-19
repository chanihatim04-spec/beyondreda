@extends('layouts.app') @section('title', 'Blog IPTV SHINJI – Conseils, Guides & Dernières actualités') @section('content')
<section class="editorial-hero blog-hero">
    <div class="container">
        <div>
            <div class="editorial-brand"><b>FR</b><span>IPTV SHINJI<small>Centre Blog</small></span></div><span
                class="eyebrow">● Regardez vos contenus plus intelligemment avec IPTV SHINJI</span>
            <h1>Découvrez les meilleurs conseils <em>IPTV SHINJI</em> pour la Maroc</h1>
            <p>Découvrez des articles pratiques sur l'installation, les Smart TV, Fire Stick, les applications, les
                listes de chaînes et le streaming stable.</p>
        </div>
        <div class="editorial-stats">
            <article><b>35K+</b><span>Chaînes TV en direct</span></article>
            <article><b>179K+</b><span>Films & Séries</span></article>
            <article><b>4K</b><span>Qualité Ultra HD</span></article>
            <article><b>24/7</b><span>Support WhatsApp</span></article>
        </div>
    </div>
</section>
<section class="blog-panel">
    <div class="container">
        <div class="search-bar"><span>⌕</span><input type="search"
                placeholder="Rechercher une installation, Smart TV, conseils IPTV SHINJI..." data-blog-search><button
                type="button">Tout</button></div>
        <div class="blog-heading">
            <h2>Derniers articles IPTV SHINJI</h2><span>Base de connaissances & actualités IPTV SHINJI Maroc</span>
        </div>
        <div class="article-grid" data-article-grid>
            @foreach ($articles as $article)
                <article
                    data-article="{{ strtolower($article['title'] . ' ' . $article['category'] . ' ' . $article['excerpt']) }}">
                    <a href="{{ route('blog.show', $article['slug']) }}"><img src="{{ $article['image'] }}"
                            alt="{{ $article['title'] }}"></a>
                    <div><span class="article-category">{{ $article['category'] }}</span>
                        <h3><a href="{{ route('blog.show', $article['slug']) }}">{{ $article['title'] }}</a></h3>
                        <p>{{ $article['excerpt'] }}</p>
                        <footer><span>{{ $article['date'] }}</span><span>{{ $article['read'] }} de lecture</span>
                        </footer>
                    </div>
                </article>
            @endforeach
        </div>
        <p class="empty-state" data-empty-state>Aucun article trouvé. Essayez avec un autre terme de recherche.</p>
    </div>
</section>
<section class="section faq-section">
    <div class="container narrow">
        <x-section-heading eyebrow="FAQ IPTV SHINJI" title="Questions fréquentes <span>sur IPTV SHINJI</span>" />
        <x-faq :limit="5" />
    </div>
</section> @endsection
