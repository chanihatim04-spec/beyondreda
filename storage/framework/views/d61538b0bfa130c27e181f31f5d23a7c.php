<div class="promo-bar"> 
    <span>🔥 Offre temporaire IPTV SHINJI Maroc actuellement active</span> 
    <span>⏰ L'offre se termine bientôt : <strong data-countdown="daily">23:14:43</strong></span> 
</div> 
<header class="site-header" data-header> 
    <div class="container nav-wrap"> 
        <a href="<?php echo e(route('home')); ?>" class="brand" aria-label="Accueil IPTV SHINJI"> 
            <span class="brand-tv">⌁</span><span class="brand-iptv">IPTV</span><span>SHINJI</span> 
        </a> 
        <nav class="main-nav" data-nav> 
            <a class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>" href="<?php echo e(route('home')); ?>">Accueil</a> 
            <a class="<?php echo e(request()->routeIs('pricing') ? 'active' : ''); ?>" href="<?php echo e(route('pricing')); ?>">Abonnements</a> 
            <a class="<?php echo e(request()->routeIs('installation') ? 'active' : ''); ?>" href="<?php echo e(route('installation')); ?>">Installation</a> 
            <a class="<?php echo e(request()->routeIs('blog*') ? 'active' : ''); ?>" href="<?php echo e(route('blog')); ?>">Blog</a> 
            <a class="<?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>" href="<?php echo e(route('contact')); ?>">Contact</a> 
        </nav> 
        <div class="nav-actions"> 
            <a class="btn btn-outline hide-tablet" href="<?php echo e(route('pricing')); ?>">Forfaits</a> 
            <a class="btn btn-primary hide-mobile" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>" target="_blank" rel="noopener">Commander via WhatsApp</a> 
            <button class="menu-toggle" type="button" data-menu-toggle aria-label="Ouvrir le menu" aria-expanded="false"><span></span><span></span><span></span></button> 
        </div> 
    </div> 
</header>
<?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/partials/header.blade.php ENDPATH**/ ?>