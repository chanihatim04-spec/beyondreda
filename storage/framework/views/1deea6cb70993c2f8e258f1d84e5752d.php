<footer class="site-footer"> 
    <div class="container footer-grid"> 
        <div> 
            <a href="<?php echo e(route('home')); ?>" class="brand footer-brand"><span class="brand-tv">⌁</span><span class="brand-iptv">IPTV</span><span>SHINJI</span></a> 
            <p>IPTV SHINJI Maroc propose des chaînes TV en direct, des films et des séries en qualité HD, Full HD et 4K. Compatible avec les Smart TV, Android TV, Fire Stick, Apple TV et smartphones.</p> 
            <a class="btn btn-primary" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>" target="_blank" rel="noopener">💬 Contact WhatsApp</a> 
        </div> 
        <div><h3>Navigation</h3><a href="<?php echo e(route('home')); ?>">Accueil</a><a href="<?php echo e(route('pricing')); ?>">Abonnements</a><a href="<?php echo e(route('installation')); ?>">Installation</a><a href="<?php echo e(route('blog')); ?>">Blog</a><a href="<?php echo e(route('faq')); ?>">FAQ</a></div> 
        <div><h3>Appareils</h3><a href="<?php echo e(route('installation')); ?>#smart-tv">Smart TV</a><a href="<?php echo e(route('installation')); ?>#android">Android TV</a><a href="<?php echo e(route('installation')); ?>#fire-stick">Fire TV Stick</a><a href="<?php echo e(route('installation')); ?>#ios">Apple TV & iOS</a><a href="<?php echo e(route('installation')); ?>#windows">Windows & Mac</a></div> 
        <div><h3>Support</h3><a href="<?php echo e(config('services.SHINJI.whatsapp')); ?>">Support WhatsApp</a><a href="<?php echo e(route('faq')); ?>">Questions fréquentes</a><a href="<?php echo e(route('installation')); ?>">Guide d'installation</a><a href="<?php echo e(route('pricing')); ?>">Commander maintenant</a><a href="<?php echo e(route('contact')); ?>">Contact</a></div> 
    </div> 
    <div class="container footer-bottom"><span>© <?php echo e(date('Y')); ?> IPTV SHINJI Maroc. Tous droits réservés.</span><span>Activation rapide · streaming stable · assistance 24/7</span></div> 
</footer>
<?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/partials/footer.blade.php ENDPATH**/ ?>