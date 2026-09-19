<?php $__env->startSection('title', 'IPTV SHINJI Contact – Assistance Rapide & Support Personnalisé'); ?>
<?php $__env->startSection('content'); ?> <section class="editorial-hero contact-hero">
        <div class="container">
            <div>
                <div class="editorial-brand"><b>PK</b><span>IPTV SHINJI<small>Centre de Contact</small></span></div><span
                    class="eyebrow">● Service client 24/7</span>
                <h1>Contactez <em>IPTV SHINJI</em></h1>
                <p>Besoin d'aide ? Notre équipe vous accompagne rapidement pour l'installation, l'activation, les
                    abonnements, les appareils et les questions techniques.</p>
            </div>
            <div class="editorial-stats">
                <article><b>&lt;2 Min</b><span>Temps de réponse moyen</span></article>
                <article><b>24/7</b><span>Support disponible</span></article>
                <article><b>4.9/5</b><span>Satisfaction client</span></article>
                <article><b>FR/UE</b><span>Assistance</span></article>
            </div>
        </div>
    </section>
    <section class="contact-shortcuts">
        <div class="container">
            <?php $__currentLoopData = [['💬', 'WhatsApp', 'Assistance directe pour l’installation et la commande.'], ['✉️', 'E-mail', 'Envoyez votre question et recevez une assistance claire.'], ['⚡', 'Activation Rapide', 'Données généralement envoyées sous 5 à 15 minutes.'], ['📝', 'Formulaire de contact', 'Décrivez facilement et précisément votre demande.']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $name, $text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article><span><?php echo e($icon); ?></span>
                    <h3><?php echo e($name); ?></h3>
                    <p><?php echo e($text); ?></p>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <section class="section contact-section">
        <div class="container contact-grid">
            <div><span class="eyebrow">Envoyez-nous un message</span>
                <h2>Comment pouvons-nous vous aider ?</h2>
                <p>Remplissez le formulaire. Pour obtenir une réponse plus rapide, vous pouvez nous contacter directement
                    sur WhatsApp.</p>
                <div class="contact-details"><a href="<?php echo e(config('services.SHINJI.whatsapp')); ?>"><span>💬</span>
                        <div><small>WhatsApp</small><b>Démarrer une conversation</b></div>
                    </a><a href="mailto:<?php echo e(config('services.SHINJI.email')); ?>"><span>✉</span>
                        <div><small>E-mail</small><b><?php echo e(config('services.SHINJI.email')); ?></b></div>
                    </a>
                    <div><span>◷</span>
                        <div><small>Disponibilité</small><b>24 heures sur 24, 7 jours sur 7</b></div>
                    </div>
                </div>
            </div>
            <form class="contact-form" method="post" action="<?php echo e(route('contact.submit')); ?>"><?php echo csrf_field(); ?> <?php if(session('success')): ?>
                    <div class="alert success"><?php echo e(session('success')); ?></div>
                    <?php endif; ?> <?php if($errors->any()): ?>
                        <div class="alert error"><b>Veuillez vérifier les champs indiqués.</b></div>
                    <?php endif; ?>
                    <div class="form-row"><label>Nom<input type="text" name="name" value="<?php echo e(old('name')); ?>"
                                placeholder="Votre nom" required>
                            <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                        <label>E-mail<input type="email" name="email" value="<?php echo e(old('email')); ?>"
                                placeholder="votre@email.fr" required>
                            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                    </div>
                    <div class="form-row"><label>Téléphone<input type="tel" name="phone" value="<?php echo e(old('phone')); ?>"
                                placeholder="+33 0 00 00 00 00"></label><label>Sujet<select name="subject" required>
                                <option value="">Choisissez un sujet</option>
                                <?php $__currentLoopData = ['Abonnement', 'Installation', 'Activation', 'Question technique', 'Autre question']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $subject): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option <?php if(old('subject') === $subject): echo 'selected'; endif; ?>><?php echo e($subject); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['subject'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <small><?php echo e($message); ?></small>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </label>
                    </div> <label>Message
                        <textarea name="message" rows="6" placeholder="Décrivez votre demande ici..." required><?php echo e(old('message')); ?></textarea>
                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <small><?php echo e($message); ?></small>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </label> <label class="check"><input type="checkbox" name="privacy" value="1"
                            required><span>J'accepte que mes données soient utilisées pour répondre à ma
                            demande.</span></label> <button class="btn btn-primary btn-block" type="submit">Envoyer le
                        message →</button>
            </form>
        </div>
    </section>
    <section class="section faq-section">
        <div class="container narrow">
            <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal755230460fd16c04121658d92fbf99f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.section-heading','data' => ['eyebrow' => 'Questions fréquentes','title' => 'La réponse à votre question se trouve peut-être <span>déjà ici</span>']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('section-heading'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => 'Questions fréquentes','title' => 'La réponse à votre question se trouve peut-être <span>déjà ici</span>']); ?>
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
            <?php if (isset($component)) { $__componentOriginalc457016352c9443b6633e7dc1fd2d1f7 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.faq','data' => ['limit' => 5]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('faq'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['limit' => 5]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7)): ?>
<?php $attributes = $__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7; ?>
<?php unset($__attributesOriginalc457016352c9443b6633e7dc1fd2d1f7); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc457016352c9443b6633e7dc1fd2d1f7)): ?>
<?php $component = $__componentOriginalc457016352c9443b6633e7dc1fd2d1f7; ?>
<?php unset($__componentOriginalc457016352c9443b6633e7dc1fd2d1f7); ?>
<?php endif; ?>
        </div>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/pages/contact.blade.php ENDPATH**/ ?>