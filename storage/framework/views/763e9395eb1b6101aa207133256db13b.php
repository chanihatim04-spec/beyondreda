 <?php $__env->startSection('title', 'Blog IPTV SHINJI – Conseils, Guides & Dernières actualités'); ?> <?php $__env->startSection('content'); ?>
<section class="editorial-hero blog-hero">
    <div class="container">
        <div>
            <div class="editorial-brand"><b>FR</b><span>IPTV SHINJI<small>Centre Blog</small></span></div><span
                class="eyebrow">● Regardez vos contenus plus intelligemment avec IPTV SHINJI</span>
            <h1>Découvrez les meilleurs conseils <em>IPTV SHINJI</em> pour la Maroc</h1>
            <p>Découvrez des articles pratiques sur l'installation, les Smart TV, Fire Stick, les applications, les
                listes de chaînes et le streaming stable.</p>
        </div>
        <div class="editorial-stats">
            <article><b>35K+</b><span>Chaînes TV en direct</span></article>
            <article><b>179K+</b><span>Films & Séries</span></article>
            <article><b>4K</b><span>Qualité Ultra HD</span></article>
            <article><b>24/7</b><span>Support WhatsApp</span></article>
        </div>
    </div>
</section>
<section class="blog-panel">
    <div class="container">
        <div class="search-bar"><span>⌕</span><input type="search"
                placeholder="Rechercher une installation, Smart TV, conseils IPTV SHINJI..." data-blog-search><button
                type="button">Tout</button></div>
        <div class="blog-heading">
            <h2>Derniers articles IPTV SHINJI</h2><span>Base de connaissances & actualités IPTV SHINJI Maroc</span>
        </div>
        <div class="article-grid" data-article-grid>
            <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article
                    data-article="<?php echo e(strtolower($article['title'] . ' ' . $article['category'] . ' ' . $article['excerpt'])); ?>">
                    <a href="<?php echo e(route('blog.show', $article['slug'])); ?>"><img src="<?php echo e($article['image']); ?>"
                            alt="<?php echo e($article['title']); ?>"></a>
                    <div><span class="article-category"><?php echo e($article['category']); ?></span>
                        <h3><a href="<?php echo e(route('blog.show', $article['slug'])); ?>"><?php echo e($article['title']); ?></a></h3>
                        <p><?php echo e($article['excerpt']); ?></p>
                        <footer><span><?php echo e($article['date']); ?></span><span><?php echo e($article['read']); ?> de lecture</span>
                        </footer>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <p class="empty-state" data-empty-state>Aucun article trouvé. Essayez avec un autre terme de recherche.</p>
    </div>
</section>
<section class="section faq-section">
    <div class="container narrow">
        <?php if (isset($component)) { $__componentOriginal755230460fd16c04121658d92fbf99f7 = $component; } ?>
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
</section> <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\shinji\Desktop\iptv-pikoma-laravel\resources\views/pages/blog.blade.php ENDPATH**/ ?>