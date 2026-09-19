<?php $__env->startSection('title', 'Page introuvable | IPTV SHINJI'); ?>
<?php $__env->startSection('content'); ?>
<section class="error-page">
    <div class="container"><span>404</span>
        <h1>Cette page n'existe pas.</h1>
        <p>Le lien a peut-être été déplacé ou n'est plus disponible.</p><a class="btn btn-primary" href="<?php echo e(route('home')); ?>">Retour à l'accueil</a>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-SHINJI-laravel\resources\views/errors/404.blade.php ENDPATH**/ ?>