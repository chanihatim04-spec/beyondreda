<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ff7900">
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'IPTV SHINJI Maroc — TV en direct, sport, films et séries sur tous vos appareils.'); ?>">
    <title><?php echo $__env->yieldContent('title', 'IPTV SHINJI Maroc'); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo $__env->yieldContent('body-class'); ?>">
    <a class="skip-link" href="#content">Aller au contenu</a>
    <?php echo $__env->make('partials.header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <main id="content"><?php echo $__env->yieldContent('content'); ?></main>
    <?php echo $__env->make('partials.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <a class="whatsapp-float" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>" target="_blank" rel="noopener" aria-label="Ouvrir WhatsApp"> <i class="fab fa-whatsapp"></i> </a>
    <script src="<?php echo e(asset('js/app.js')); ?>" defer></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/layouts/app.blade.php ENDPATH**/ ?>