<footer class="site-footer"> 
    <div class="container footer-grid"> 
        <div> 
            <a href="{{ route('home') }}" class="brand footer-brand"><img class="brand-logo" src="{{ asset('images/beyond-reda-icon.svg') }}" alt="" width="46" height="46"><span class="brand-name"><span class="brand-beyond">BEYOND</span><span class="brand-reda">REDA</span></span></a> 
            <p>Beyond Reda propose des chaînes TV en direct, des films et des séries en qualité HD, Full HD et 4K. Compatible avec les Smart TV, Android TV, Fire Stick, Apple TV et smartphones.</p> 
            <a class="btn btn-primary" href="{{ config('services.beyondreda.whatsapp') }}" target="_blank" rel="noopener">💬 Contact WhatsApp</a> 
            <div class="footer-social"><a href="{{ config('services.beyondreda.instagram') }}" target="_blank" rel="noopener" aria-label="Instagram Beyond Reda"><i class="fab fa-instagram"></i></a><a href="{{ config('services.beyondreda.whatsapp') }}" target="_blank" rel="noopener" aria-label="WhatsApp Beyond Reda"><i class="fab fa-whatsapp"></i></a></div> 
        </div> 
        <div><h3>Navigation</h3><a href="{{ route('home') }}">Accueil</a><a href="{{ route('pricing') }}">Abonnements</a><a href="{{ route('installation') }}">Installation</a><a href="{{ route('blog') }}">Blog</a><a href="{{ route('faq') }}">FAQ</a></div> 
        <div><h3>Appareils</h3><a href="{{ route('installation') }}#smart-tv">Smart TV</a><a href="{{ route('installation') }}#android">Android TV</a><a href="{{ route('installation') }}#fire-stick">Fire TV Stick</a><a href="{{ route('installation') }}#ios">iPhone & iPad</a></div> 
        <div><h3>Support</h3><a href="{{ config('services.beyondreda.whatsapp') }}">Support WhatsApp</a><a href="mailto:{{ config('services.beyondreda.email') }}">{{ config('services.beyondreda.email') }}</a><a href="{{ config('services.beyondreda.instagram') }}" target="_blank" rel="noopener">Instagram @beyondreda</a><a href="{{ route('faq') }}">Questions fréquentes</a><a href="{{ route('installation') }}">Guide d'installation</a><a href="{{ route('pricing') }}">Commander maintenant</a><a href="{{ route('contact') }}">Contact</a></div> 
    </div> 
    <div class="container footer-bottom"><span>© {{ date('Y') }} Beyond Reda. Tous droits réservés.</span><span>Activation rapide · streaming stable · assistance 24/7</span></div> 
</footer>
