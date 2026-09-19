<?php $__env->startSection('title', 'Installation IPTV SHINJI – Rapide, Simple & Prête en Quelques Minutes'); ?>
<?php $__env->startSection('content'); ?>
    <section class="inner-hero installation-hero">
        <div class="container"><span class="eyebrow">🛠 Guide d'installation IPTV SHINJI</span>
            <h1>Installer IPTV SHINJI :<br><em>simple et rapide</em></h1>
            <p>Installez facilement IPTV SHINJI Maroc sur Smart TV, Android TV, Fire Stick, MAG Box, iPhone, iPad, PC
                Windows et VLC.</p>
            <div class="filter-pills" data-install-filters><button class="active" data-filter="all">Tout</button><button
                    data-filter="smart-tv">Smart TV</button><button data-filter="android">Android</button><button
                    data-filter="fire-stick">Fire Stick</button><button data-filter="mag">MAG Box</button><button
                    data-filter="ios">iOS</button><button data-filter="windows">Windows</button><button
                    data-filter="vlc">VLC</button></div>
        </div>
    </section>
    <nav class="installation-tabs">
        <div class="container">
            <?php $__currentLoopData = [['smart-tv', 'Smart TV'], ['android', 'Android TV'], ['fire-stick', 'Fire Stick'], ['mag', 'MAG Box'], ['ios', 'iPhone/iPad'], ['windows', 'Windows'], ['vlc', 'VLC']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$id, $name]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#<?php echo e($id); ?>"><?php echo e($name); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </nav>
    <section class="section installation-content">
        <div class="container narrow-wide">
            <?php
                $guides = [
                    [
                        'smart-tv',
                        '▣',
                        'Smart TV Samsung / LG',
                        'Installer IPTV SHINJI Maroc sur votre Smart TV',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez l’App Store sur votre Smart TV.',
                            'Recherchez IPTV Smarters Pro ou Smarters Player Lite.',
                            'Installez l’application et ouvrez-la.',
                            'Choisissez Login with Xtream Codes API.',
                            'Saisissez les informations que vous recevez via WhatsApp.',
                            'Cliquez sur Add User et commencez à regarder.',
                        ],
                    ],
                    [
                        'android',
                        '◉',
                        'Android TV / Android Box',
                        'Sony, Philips, Xiaomi Mi Box, Nvidia Shield et smartphone Android',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez le Google Play Store.',
                            'Recherchez IPTV Smarters Pro.',
                            'Installez et ouvrez l’application.',
                            'Sélectionnez Login with Xtream Codes API.',
                            'Saisissez vos informations IPTV SHINJI.',
                            'Cliquez sur Add User et commencez à regarder la TV en direct.',
                        ],
                    ],
                    [
                        'fire-stick',
                        '▰',
                        'Amazon Fire Stick',
                        'Installation avec l’application Downloader',
                        'Downloader + Smarters',
                        [
                            'Allez dans Settings → My Fire TV → Developer Options.',
                            'Activez Apps from Unknown Sources.',
                            'Installez et ouvrez l’application Downloader.',
                            'Installez IPTV Smarters via le lien APK fourni.',
                            'Choisissez Xtream Codes API et saisissez vos informations.',
                        ],
                    ],
                    [
                        'mag',
                        '▤',
                        'MAG Box / Formuler',
                        'Configurer l’URL du portail',
                        'Configuration du portail',
                        [
                            'Connectez votre box au téléviseur et à Internet.',
                            'Allez dans Settings → System Settings → Servers.',
                            'Sélectionnez Portals.',
                            'Dans Portal 1 URL, saisissez votre URL de portail.',
                            'Enregistrez puis redémarrez la box.',
                            'Envoyez votre adresse MAC via WhatsApp pour l’activation.',
                        ],
                    ],
                    [
                        'ios',
                        '●',
                        'iPhone / iPad',
                        'Regarder IPTV SHINJI sur iOS',
                        'IPTV Smarters Pro',
                        [
                            'Ouvrez l’App Store.',
                            'Recherchez IPTV Smarters Pro.',
                            'Installez et ouvrez l’application.',
                            'Appuyez sur Add New User.',
                            'Choisissez Login with Xtream Codes API.',
                            'Saisissez vos informations IPTV SHINJI.',
                        ],
                    ],
                    [
                        'windows',
                        '▱',
                        'PC Windows / Ordinateur portable',
                        'Utiliser IPTV SHINJI sur ordinateur',
                        'IPTV Smarters pour Windows',
                        [
                            'Téléchargez IPTV Smarters pour Windows.',
                            'Installez et ouvrez le programme.',
                            'Cliquez sur Add New User.',
                            'Choisissez Xtream Codes API.',
                            'Saisissez votre serveur, nom d’utilisateur et mot de passe.',
                        ],
                    ],
                    [
                        'vlc',
                        '▶',
                        'VLC Media Player',
                        'Utiliser une playlist M3U',
                        'Installation VLC',
                        [
                            'Installez VLC Media Player.',
                            'Allez dans Media → Open Network Stream.',
                            'Collez votre URL M3U.',
                            'Cliquez sur Play.',
                            'Ouvrez View → Playlist pour afficher toutes les chaînes.',
                        ],
                    ],
                ];
            ?>
            <?php $__currentLoopData = $guides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$id, $icon, $title, $subtitle, $app, $steps]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="install-guide" id="<?php echo e($id); ?>" data-install-guide="<?php echo e($id); ?>">
                    <header><span><?php echo e($icon); ?></span>
                        <div>
                            <h2><?php echo e($title); ?></h2>
                            <p><?php echo e($subtitle); ?></p>
                        </div>
                    </header>
                    <div class="guide-card">
                        <h3><?php echo e($app); ?> <small>Recommandé</small></h3>
                        <ol>
                            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($step); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ol>
                        <?php if($id === 'smart-tv'): ?>
                            <div class="credentials"><span><b>Nom</b> IPTV SHINJI</span><span><b>Nom d’utilisateur</b> Votre
                                    nom d’utilisateur</span><span><b>Mot de passe</b> Votre mot de passe</span><span><b>URL
                                        du serveur</b> Votre lien serveur</span></div>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <section class="support-banner">
        <div class="container">
            <div><span class="eyebrow">Besoin d'aide ?</span>
                <h2>Notre équipe support vous accompagne étape par étape</h2>
                <p>Une assistance personnalisée pour l'installation, l'activation et la configuration sur tous vos
                    appareils.</p>
            </div><a class="btn btn-primary" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>">Support WhatsApp</a>
        </div>
    </section>
    <section class="section world-section">
        <div class="container"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'IPTV SHINJI dans le monde','title' => 'Des chaînes internationales pour <span>tous les téléspectateurs</span>']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'IPTV SHINJI dans le monde','title' => 'Des chaînes internationales pour <span>tous les téléspectateurs</span>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginalbe123466c685e5499ee6ce58e615cc61 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbe123466c685e5499ee6ce58e615cc61 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.world-grid','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('world-grid'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbe123466c685e5499ee6ce58e615cc61)): ?>
<?php $attributes = $__attributesOriginalbe123466c685e5499ee6ce58e615cc61; ?>
<?php unset($__attributesOriginalbe123466c685e5499ee6ce58e615cc61); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbe123466c685e5499ee6ce58e615cc61)): ?>
<?php $component = $__componentOriginalbe123466c685e5499ee6ce58e615cc61; ?>
<?php unset($__componentOriginalbe123466c685e5499ee6ce58e615cc61); ?>
<?php endif; ?></div>
    </section>
    <section class="section faq-section">
        <div class="container narrow"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'FAQ IPTV SHINJI','title' => 'Questions fréquentes <span>sur IPTV SHINJI</span>']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'FAQ IPTV SHINJI','title' => 'Questions fréquentes <span>sur IPTV SHINJI</span>']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?><?php if (isset($component)) { $__componentOriginalc457016352c9443b6633e7dc1fd2d1f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.faq','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('faq'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7)): ?>
<?php $attributes = $__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7; ?>
<?php unset($__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc457016352c9443b6633e7dc1fd2d1f7)): ?>
<?php $component = $__componentOriginalc457016352c9443b6633e7dc1fd2d1f7; ?>
<?php unset($__componentOriginalc457016352c9443b6633e7dc1fd2d1f7); ?>
<?php endif; ?></div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/pages/installation.blade.php ENDPATH**/ ?>