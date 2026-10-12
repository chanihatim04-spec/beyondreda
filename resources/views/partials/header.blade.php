<div class="promo-bar"> 
    <span>🔥 Offre temporaire Beyond Reda Maroc actuellement active</span> 
    <span>⏰ L'offre se termine bientôt : <strong data-countdown="daily">23:14:43</strong></span> 
</div> 
<header class="site-header" data-header> 
    <div class="container nav-wrap"> 
        <a href="{{ route('home') }}" class="brand" aria-label="Accueil Beyond Reda"> 
            <img class="brand-logo" src="{{ asset('images/beyond-reda-icon.svg') }}" alt="" width="46" height="46"><span class="brand-name"><span class="brand-beyond">BEYOND</span><span class="brand-reda">REDA</span></span> 
        </a> 
        <nav class="main-nav" data-nav> 
            <a class="{{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Accueil</a> 
            <a class="{{ request()->routeIs('pricing') ? 'active' : '' }}" href="{{ route('pricing') }}">Abonnements</a> 
            <a class="{{ request()->routeIs('installation') ? 'active' : '' }}" href="{{ route('installation') }}">Installation</a> 
            <a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a> 
            <a class="{{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a> 
        </nav> 
        <div class="nav-actions"> 
            <a class="btn btn-outline hide-tablet" href="{{ route('pricing') }}">Forfaits</a> 
            <a class="btn btn-primary hide-mobile" href="{{ config('services.beyondreda.whatsapp') }}" target="_blank" rel="noopener">Commander via WhatsApp</a> 
            <button class="menu-toggle" type="button" data-menu-toggle aria-label="Ouvrir le menu" aria-expanded="false"><span></span><span></span><span></span></button> 
        </div> 
    </div> 
</header>
