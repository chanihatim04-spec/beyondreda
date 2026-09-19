<?php $__env->startSection('title', 'TV SHINJI Official | Meilleur IPTV à acheter en Maroc 2026'); ?>
<?php $__env->startSection('description', 'Découvrez IPTV SHINJI Maroc avec la TV en direct, le sport, les films et les séries en HD,
    Full HD et 4K sur tous vos appareils.'); ?>

<?php $__env->startSection('content'); ?>
    <section class="home-hero">
        <div class="container hero-grid">
            <div>
                <span class="eyebrow">● TV SHINJI & IPTV SHINJI Maroc</span>
                <h1>TV SHINJI pour<br>une expérience moderne<br><em>IPTV SHINJI<br>Maroc</em></h1>
                <p>Choisissez <strong>TV SHINJI</strong> et découvrez une expérience de visionnage complète avec
                    <strong>IPTV SHINJI</strong> en Maroc. Profitez de chaînes en direct, de sports, de films et de séries
                    en qualité HD, Full HD, 4K et UHD.</p>
                <div class="hero-offer"><small>Pack annuel TV SHINJI populaire</small><strong>DH69,99</strong><span>🎁 12 + 3
                        mois IPTV SHINJI OFFERTS</span></div>
                <div class="hero-actions"><a class="btn btn-primary" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>">💬
                        Commander TV SHINJI</a><a class="text-link" href="#prix">Voir les offres →</a></div>
            </div>
            <div class="hero-visual">
                <div class="visual-label top">📺 <b>TV SHINJI Maroc</b><small>Chaînes en direct, sport &
                        divertissement</small></div>
                <img src="https://images.unsplash.com/photo-1601944179066-29786cb9d32a?auto=format&fit=crop&w=900&q=80"
                    alt="TV SHINJI sur un téléviseur moderne">
                <div class="visual-label bottom">⚡ <b>IPTV SHINJI activé rapidement</b><small>Activation sous 5 à 15
                        min</small></div>
            </div>
        </div>
    </section>

    <section class="trust-strip">
        <div class="container"><span>🔒 Paiement sécurisé</span><span>⚡ Activation rapide</span><span>◉ 99,9 % de
                disponibilité</span><span>💬 Support WhatsApp 24/7</span><span>◈ HD · 4K · UHD</span><span>▣ Tous les
                appareils</span></div>
    </section>

    <section class="stats-section section">
        <div class="container stats-grid">
            <article><b>35K+</b><span>Chaînes TV en direct</span><small>IPTV SHINJI</small></article>
            <article><b>179K+</b><span>Films & Séries</span><small>Contenu Premium</small></article>
            <article><b>10K+</b><span>Clients actifs</span><small>Maroc & Europe</small></article>
            <article><b>4.9/5</b><span>Note élevée</span><small>Satisfaction client</small></article>
        </div>
    </section>

    <section class="section section-dark">
        <div class="container"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['light' => true,'eyebrow' => 'Sport en direct','title' => 'Regardez toutes les <span>chaînes de sport en direct</span>','text' => 'Profitez de tous les sports populaires en Full HD & 4K sans mise en mémoire tampon.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['light' => true,'eyebrow' => 'Sport en direct','title' => 'Regardez toutes les <span>chaînes de sport en direct</span>','text' => 'Profitez de tous les sports populaires en Full HD & 4K sans mise en mémoire tampon.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
            <?php $sports=[['Football','Ligue 1 • Ligue des Champions • Premier League','https://iptv-SHINJI.com/wp-content/uploads/2026/08/voetbal.jpg'],['Formule 1','Toutes les courses en direct en HD & 4K','https://iptv-SHINJI.com/wp-content/uploads/2026/08/formule1.jpg'],['Tennis','ATP • WTA • Grands Chelems','https://iptv-SHINJI.com/wp-content/uploads/2026/08/tennis.jpg'],['Padel','Compétitions internationales en direct','https://iptv-SHINJI.com/wp-content/uploads/2026/08/padel.jpg'],['Hockey','Compétitions françaises & internationales','https://iptv-SHINJI.com/wp-content/uploads/2026/08/hockey.jpg'],['Cyclisme','Tour de Maroc • Giro • Vuelta','https://iptv-SHINJI.com/wp-content/uploads/2026/08/wielrennen.jpg']]; ?>
            <div class="sports-grid">
                <?php $__currentLoopData = $sports; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $text, $image]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article style="--image:url('<?php echo e($image); ?>')">
                        <div>
                            <h3><?php echo e($name); ?></h3>
                            <p><?php echo e($text); ?></p>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="section benefits">
        <div class="container"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'Pourquoi choisir TV SHINJI','title' => 'TV SHINJI pour une expérience moderne <span>en Maroc</span>','text' => 'Accès rapide, performances stables, haute qualité d\'image et compatibilité avec tous vos appareils préférés.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Pourquoi choisir TV SHINJI','title' => 'TV SHINJI pour une expérience moderne <span>en Maroc</span>','text' => 'Accès rapide, performances stables, haute qualité d\'image et compatibilité avec tous vos appareils préférés.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
            <div class="feature-grid">
                <?php $__currentLoopData = [['⚡', 'Activation rapide', 'Après votre commande, vous recevez généralement les informations nécessaires sous 5 à 15 minutes.'], ['◉', 'Expérience stable', 'Des performances fluides et fiables pour le divertissement en direct, les films, les séries et le sport.'], ['4K', 'HD, Full HD, 4K & UHD', 'Profitez au maximum de votre écran et de votre connexion Internet sur les appareils compatibles.'], ['▣', 'Sur tous vos appareils', 'Samsung, LG, Android TV, Fire Stick, Apple TV, mobile, ordinateur portable et PC.'], ['💬', 'Support via WhatsApp', 'Une assistance personnalisée pour l installation, la configuration, les appareils et les questions générales.'], ['▶', 'Divertissement complet', 'Chaînes en direct, films, séries, sports, documentaires et contenus internationaux.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article><span><?php echo e($icon); ?></span>
                        <h3><?php echo e($title); ?></h3>
                        <p><?php echo e($text); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="section pricing-section" id="prix">
        <div class="container">
            <div class="offer-countdown">
                <div><b>🔥 Offre TV SHINJI temporaire</b><span>Découvrez votre forfait avant la fin de l'offre</span></div>
                <div class="count-boxes" data-countdown-boxes>
                    <b>24<small>heures</small></b><b>00<small>min</small></b><b>00<small>sec</small></b></div>
            </div><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'Abonnements TV SHINJI','title' => 'Choisissez votre forfait pour <span>1, 2 ou 3 appareils</span>','text' => 'Sélectionnez le nombre d\'appareils et consultez directement le prix de votre forfait.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Abonnements TV SHINJI','title' => 'Choisissez votre forfait pour <span>1, 2 ou 3 appareils</span>','text' => 'Sélectionnez le nombre d\'appareils et consultez directement le prix de votre forfait.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
            <div class="pricing-grid">
                <?php if (isset($component)) { $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pricing-card','data' => ['name' => '3 Mois IPTV','label' => 'Pack découverte','description' => 'Un forfait flexible pour découvrir notre service premium.','prices' => [1 => 35.99, 2 => 59.99, 3 => 79.99],'features' => [
                        '35 000+ chaînes TV en direct',
                        '179 000+ films et séries',
                        'HD, Full HD, 4K et UHD',
                        'EPG et Replay TV inclus',
                        'Actif sous 5 à 15 minutes',
                    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pricing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => '3 Mois IPTV','label' => 'Pack découverte','description' => 'Un forfait flexible pour découvrir notre service premium.','prices' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([1 => 35.99, 2 => 59.99, 3 => 79.99]),'features' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                        '35 000+ chaînes TV en direct',
                        '179 000+ films et séries',
                        'HD, Full HD, 4K et UHD',
                        'EPG et Replay TV inclus',
                        'Actif sous 5 à 15 minutes',
                    ])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $attributes = $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $component = $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pricing-card','data' => ['name' => '6 Mois IPTV','label' => 'Pack populaire','description' => 'Plus de mois avec un prix plus avantageux par appareil.','prices' => [1 => 45.99, 2 => 79.99, 3 => 109.99],'features' => [
                        '35 000+ chaînes premium en direct',
                        '179 000+ films et séries',
                        'Sports en direct et TV internationale',
                        'Serveurs européens premium',
                        'Service client WhatsApp rapide',
                    ],'popular' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pricing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => '6 Mois IPTV','label' => 'Pack populaire','description' => 'Plus de mois avec un prix plus avantageux par appareil.','prices' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([1 => 45.99, 2 => 79.99, 3 => 109.99]),'features' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                        '35 000+ chaînes premium en direct',
                        '179 000+ films et séries',
                        'Sports en direct et TV internationale',
                        'Serveurs européens premium',
                        'Service client WhatsApp rapide',
                    ]),'popular' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $attributes = $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $component = $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
                <?php if (isset($component)) { $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pricing-card','data' => ['name' => '12 + 2 Mois Offerts','label' => 'Meilleur rapport qualité-prix','description' => 'Le meilleur prix mensuel avec deux mois offerts.','prices' => [1 => 69.99, 2 => 119.99, 3 => 159.99],'features' => [
                        '14 mois d accès complet',
                        '35 000+ chaînes TV premium',
                        '179 000+ films, séries et sports',
                        'Garantie satisfaction de 7 jours',
                        'Support VIP WhatsApp 24/7',
                    ]]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pricing-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => '12 + 2 Mois Offerts','label' => 'Meilleur rapport qualité-prix','description' => 'Le meilleur prix mensuel avec deux mois offerts.','prices' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([1 => 69.99, 2 => 119.99, 3 => 159.99]),'features' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute([
                        '14 mois d accès complet',
                        '35 000+ chaînes TV premium',
                        '179 000+ films, séries et sports',
                        'Garantie satisfaction de 7 jours',
                        'Support VIP WhatsApp 24/7',
                    ])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $attributes = $__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__attributesOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa)): ?>
<?php $component = $__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa; ?>
<?php unset($__componentOriginalfa5dda94d5e1211c6ad7dcc9e6648aaa); ?>
<?php endif; ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'Appareils IPTV SHINJI','title' => 'Regardez IPTV SHINJI <span>sur tous vos appareils</span>','text' => 'Installation simple et performances optimales sur TV, mobile, tablette et ordinateur.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Appareils IPTV SHINJI','title' => 'Regardez IPTV SHINJI <span>sur tous vos appareils</span>','text' => 'Installation simple et performances optimales sur TV, mobile, tablette et ordinateur.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
            <div class="devices-grid">
                <?php $__currentLoopData = [['▣', 'Samsung Smart TV', 'Plateforme Tizen'], ['▣', 'LG Smart TV', 'Compatible webOS'], ['◉', 'Android TV', 'Sony, Philips & TCL'], ['▰', 'Fire TV Stick', 'Streaming Amazon'], ['●', 'Apple TV', 'Compatible tvOS'], ['▤', 'MAG & Formuler', 'Box IPTV'], ['▯', 'Android & iPhone', 'Streaming mobile'], ['▱', 'Windows & Mac', 'Ordinateur & portable']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $name, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article><span><?php echo e($icon); ?></span>
                        <h3><?php echo e($name); ?></h3>
                        <p><?php echo e($text); ?></p>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="section steps-section">
        <div class="container split">
            <div><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'TV SHINJI Maroc','title' => 'Commencez rapidement avec <span>TV SHINJI</span>','text' => 'Du choix du forfait au visionnage, en quatre étapes simples.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'TV SHINJI Maroc','title' => 'Commencez rapidement avec <span>TV SHINJI</span>','text' => 'Du choix du forfait au visionnage, en quatre étapes simples.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
                <?php $__currentLoopData = [['Choisissez votre abonnement', 'Sélectionnez la durée et le nombre d appareils.'], ['Commandez via WhatsApp', 'Recevez une assistance personnalisée pour votre commande.'], ["Recevez vos informations","Vos données d'activation arrivent généralement sous 5 à 15 minutes."], ['Commencez à regarder', 'Ajoutez vos informations dans votre application IPTV préférée.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => [$title, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="step"><b><?php echo e($i + 1); ?></b>
                        <div>
                            <h3><?php echo e($title); ?></h3>
                            <p><?php echo e($text); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <img src="https://images.unsplash.com/photo-1593784991095-a205069470b6?auto=format&fit=crop&w=1200&q=80"
                alt="IPTV sur un téléviseur">
        </div>
    </section>

    <section class="section content-grid-section">
        <div class="container"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'Offre IPTV SHINJI','title' => 'Tout pour vos <span>moments de divertissement</span>','text' => 'Sports en direct, films, séries, contenus pour enfants, documentaires et chaînes internationales au même endroit.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Offre IPTV SHINJI','title' => 'Tout pour vos <span>moments de divertissement</span>','text' => 'Sports en direct, films, séries, contenus pour enfants, documentaires et chaînes internationales au même endroit.']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $attributes = $__attributesOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__attributesOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal755230460fd16c04121658d92fbf99f7)): ?>
<?php $component = $__componentOriginal755230460fd16c04121658d92fbf99f7; ?>
<?php unset($__componentOriginal755230460fd16c04121658d92fbf99f7); ?>
<?php endif; ?>
            <div class="content-cards">
                <?php $__currentLoopData = [['Sport en direct', 'Sports & Matchs', 'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?auto=format&fit=crop&w=900&q=80'], ['Films', 'Films en HD & 4K', 'https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?auto=format&fit=crop&w=900&q=80'], ['Séries', 'Séries populaires', 'https://images.unsplash.com/photo-1601944179066-29786cb9d32a?auto=format&fit=crop&w=900&q=80'], ['Enfants', 'Pour toute la famille', 'https://images.unsplash.com/photo-1503919545889-aef636e10ad4?auto=format&fit=crop&w=900&q=80'], ['Documentaires', 'Nature & Connaissances', 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80'], ['International', 'Chaînes internationales', 'https://images.unsplash.com/photo-1521295121783-8a321d551ad2?auto=format&fit=crop&w=900&q=80']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$tag, $title, $image]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article><img src="<?php echo e($image); ?>" alt="<?php echo e($title); ?>">
                        <div><span><?php echo e($tag); ?></span>
                            <h3><?php echo e($title); ?></h3>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <section class="section faq-section">
        <div class="container narrow"><?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'FAQ IPTV SHINJI','title' => 'Questions fréquentes <span>sur IPTV SHINJI</span>','text' => 'Trouvez rapidement une réponse ou contactez-nous directement via WhatsApp.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'FAQ IPTV SHINJI','title' => 'Questions fréquentes <span>sur IPTV SHINJI</span>','text' => 'Trouvez rapidement une réponse ou contactez-nous directement via WhatsApp.']); ?>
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
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.faq','data' => ['limit' => 6]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('faq'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['limit' => 6]); ?>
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

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/pages/home.blade.php ENDPATH**/ ?>