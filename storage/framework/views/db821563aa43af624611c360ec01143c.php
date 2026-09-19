<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['name', 'label', 'description', 'prices', 'features', 'popular' => false]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['name', 'label', 'description', 'prices', 'features', 'popular' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<article class="pricing-card <?php echo e($popular ? 'popular' : ''); ?>" data-pricing-card data-prices='<?php echo json_encode($prices, 15, 512) ?>'>
    <?php if($popular): ?><span class="popular-badge">Le plus choisi</span><?php endif; ?>
    <span class="card-label"><?php echo e($label); ?></span>
    <h3><?php echo e($name); ?></h3>
    <p><?php echo e($description); ?></p>
    <strong class="device-label">Choisissez le nombre d’appareils :</strong>
    <div class="device-picker" role="group" aria-label="Nombre d’appareils">
        <?php $__currentLoopData = [1,2,3]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button class="<?php echo e($device === 1 ? 'active' : ''); ?>" type="button" data-device="<?php echo e($device); ?>"><b><?php echo e($device); ?></b><small><?php echo e($device === 1 ? 'Appareil' : 'Appareils'); ?></small></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="price"><span>DH</span><b data-price><?php echo e(number_format($prices[1], 2, ',', '.')); ?></b></div>
    <span class="one-time">Paiement unique</span>
    <div class="selected-device">✓ Sélectionné pour <b data-selected-device>1 appareil</b></div>
    <ul><?php $__currentLoopData = $features; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($feature); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
    <a class="btn <?php echo e($popular ? 'btn-dark' : 'btn-primary'); ?> btn-block" href="<?php echo e(config('services.SHINJI.whatsapp')); ?>" target="_blank" rel="noopener">Commander maintenant →</a>
    <small class="safe">🔒 Commande sécurisée via WhatsApp</small>
</article>
<?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/components/pricing-card.blade.php ENDPATH**/ ?>