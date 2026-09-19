<?php
$countries = [['🇳🇱','Marocse Zenders','NPO, RTL, SBS & meer'],['🇧🇪','Belgische Zenders','Vlaams & Franstalig'],['🇩🇪','Duitse Zenders','Sport, films en nieuws'],['🇬🇧','Engelse Zenders','UK entertainment live'],['🇲🇦','Marokkaanse Zenders','Populaire live kanalen'],['🇫🇷','Franse Zenders','Films, series en sport'],['🇪🇸','Spaanse Zenders','Entertainment en voetbal'],['🇹🇷','Turkse Zenders','Populair Turks live TV'],['🇮🇹','Italiaanse Zenders','Live kanalen en sport'],['🇵🇹','Portugese Zenders','Voetbal en entertainment'],['🇵🇱','Poolse Zenders','Nieuws, films en live TV'],['🌍','Veel meer landen','120+ landen beschikbaar']];
?>
<div class="world-grid">
    <?php $__currentLoopData = $countries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$flag,$name,$text]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><article><span><?php echo e($flag); ?></span><div><h3><?php echo e($name); ?></h3><p><?php echo e($text); ?></p></div></article><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\Users\shinji\Desktop\iptv-SHINJI-laravel\resources\views/components/world-grid.blade.php ENDPATH**/ ?>