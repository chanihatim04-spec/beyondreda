<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['limit' => null]));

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

foreach (array_filter((['limit' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
$items = [
['IPTV SHINJI fonctionne-t-il sur ma Smart TV ?', 'Oui, IPTV SHINJI fonctionne sur Samsung, LG, Sony, Android TV, Fire Stick, Apple TV, MAG, Formuler, PC, Mac, iPhone et Android.'],
['En combien de temps vais-je recevoir mes identifiants d’activation ?', 'Vous recevez généralement vos identifiants dans les 5 à 15 minutes suivant la confirmation, directement via WhatsApp.'],
['Quelle application puis-je utiliser ?', 'Nous recommandons IPTV Smarters Pro, TiviMate, IBO Player ou Smart IPTV. Notre équipe vous aide à effectuer l’installation correctement.'],
['Bénéficiez-vous d’une assistance pour l’installation ?', 'Oui. Notre équipe d’assistance vous accompagne étape par étape via WhatsApp sur chaque appareil compatible.'],
['Puis-je utiliser plusieurs appareils ?', 'Cela dépend du forfait choisi. Lors de votre commande, vous pouvez choisir un, deux ou trois appareils.'],
['Que comprend l’abonnement ?', 'Vous bénéficiez d’un accès à la TV en direct, aux films, séries, sports, chaînes internationales, à la qualité HD/4K ainsi qu’à l’assistance.'],
['Comment puis-je commander ?', 'Choisissez votre forfait et cliquez sur le bouton WhatsApp. Notre équipe vous accompagne ensuite pour la commande et l’activation.'],
];
if($limit) $items = array_slice($items, 0, $limit);
?>

<div class="faq-list" data-accordion>
    <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$question, $answer]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <article class="faq-item">
            <button type="button" aria-expanded="false"><span><?php echo e($question); ?></span><b>+</b></button>
            <div><p><?php echo e($answer); ?></p></div>
        </article>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
