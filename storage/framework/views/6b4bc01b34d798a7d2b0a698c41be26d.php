<?php $__env->startSection('title', $article['title'].' | IPTV SHINJI Blog'); ?>
<?php $__env->startSection('content'); ?>
<article class="article-page">
    <header class="article-hero">
        <div class="container narrow"><a href="<?php echo e(route('blog')); ?>">← Retour au blog</a><span class="article-category"><?php echo e($article['category']); ?></span>
            <h1><?php echo e($article['title']); ?></h1>
            <p><?php echo e($article['excerpt']); ?></p>
            <div><?php echo e($article['date']); ?> · <?php echo e($article['read']); ?> de lecture</div>
        </div>
    </header>
    <div class="container article-body"><img class="article-cover" src="<?php echo e($article['image']); ?>" alt="<?php echo e($article['title']); ?>">
        <p>Une bonne installation commence par une connexion Internet stable et une application adaptée à votre appareil. Avec les bons réglages, vous pouvez commencer rapidement et éviter les problèmes de mise en mémoire tampon.</p>
        <h2>De quoi avez-vous besoin ?</h2>
        <ul>
            <li>Un abonnement IPTV SHINJI actif</li>
            <li>Votre nom d'utilisateur, votre mot de passe et l'URL du serveur</li>
            <li>Un appareil compatible et une application IPTV à jour</li>
            <li>Une connexion Internet stable</li>
        </ul>
        <h2>Commencer étape par étape</h2>
        <p>Installez l'application recommandée depuis la boutique d'applications officielle de votre appareil. Choisissez ensuite la connexion avec Xtream Codes, saisissez vos identifiants et laissez l'application charger le contenu. Ajoutez ensuite vos chaînes préférées afin de les retrouver rapidement.</p>
        <div class="article-callout"><b>Besoin d'aide ?</b>
            <p>Notre équipe vous accompagne via WhatsApp pour choisir la bonne application et les réglages adaptés à votre appareil.</p><a class="btn btn-primary" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>">Demander de l'aide à l'installation</a>
        </div>
        <h2>Éviter les problèmes</h2>
        <p>Privilégiez une connexion par câble réseau ou un signal Wi-Fi 5 GHz puissant. Fermez les applications inutilisées, redémarrez votre routeur en cas de problème de connexion et maintenez l'application IPTV à jour.</p>
    </div>
</article>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-SHINJI-laravel\resources\views/pages/article.blade.php ENDPATH**/ ?>