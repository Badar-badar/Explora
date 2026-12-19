<?php
    $brandNames = ['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor', 'Huawei', 'Nothing'];
    $mobiles = [
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro Max'],
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro'],
        ['brand' => 'Apple', 'model' => 'iPhone 15'],
        ['brand' => 'Apple', 'model' => 'iPhone 14'],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra'],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24+'],
        ['brand' => 'Samsung', 'model' => 'Galaxy A55'],
        ['brand' => 'Samsung', 'model' => 'Galaxy Z Flip5'],
        ['brand' => 'Xiaomi', 'model' => '14 Pro'],
        ['brand' => 'Xiaomi', 'model' => '14'],
        ['brand' => 'Xiaomi', 'model' => '13T Pro'],
        ['brand' => 'Redmi', 'model' => 'Note 13 Pro+'],
        ['brand' => 'Redmi', 'model' => 'Note 13'],
        ['brand' => 'Redmi', 'model' => '12 5G'],
        ['brand' => 'Poco', 'model' => 'X6 Pro'],
        ['brand' => 'Poco', 'model' => 'F6'],
        ['brand' => 'Poco', 'model' => 'M6 Pro'],
        ['brand' => 'Oppo', 'model' => 'Find X7 Ultra'],
        ['brand' => 'Oppo', 'model' => 'Reno 11 Pro'],
        ['brand' => 'Oppo', 'model' => 'A78'],
        ['brand' => 'Vivo', 'model' => 'X100 Pro'],
        ['brand' => 'Vivo', 'model' => 'V30 Pro'],
        ['brand' => 'Vivo', 'model' => 'Y100'],
        ['brand' => 'Realme', 'model' => 'GT 5 Pro'],
        ['brand' => 'Realme', 'model' => 'Narzo 70'],
        ['brand' => 'Realme', 'model' => 'C67'],
        ['brand' => 'OnePlus', 'model' => 'OnePlus 12'],
        ['brand' => 'OnePlus', 'model' => 'Nord 3'],
        ['brand' => 'OnePlus', 'model' => 'Open'],
        ['brand' => 'Infinix', 'model' => 'Zero 30 5G'],
        ['brand' => 'Infinix', 'model' => 'Note 40 Pro'],
        ['brand' => 'Infinix', 'model' => 'GT 20 Pro'],
        ['brand' => 'Tecno', 'model' => 'Phantom V Flip'],
        ['brand' => 'Tecno', 'model' => 'Camon 30 Premier'],
        ['brand' => 'Tecno', 'model' => 'Spark 20 Pro+'],
        ['brand' => 'Motorola', 'model' => 'Edge 50 Ultra'],
        ['brand' => 'Motorola', 'model' => 'Razr 40 Ultra'],
        ['brand' => 'Motorola', 'model' => 'G84'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 8 Pro'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 8'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 7a'],
        ['brand' => 'Honor', 'model' => 'Magic 6 Pro'],
        ['brand' => 'Honor', 'model' => '90'],
        ['brand' => 'Honor', 'model' => 'X9b'],
        ['brand' => 'Huawei', 'model' => 'Pura 70 Ultra'],
        ['brand' => 'Huawei', 'model' => 'Mate 60 Pro'],
        ['brand' => 'Huawei', 'model' => 'Nova 12'],
        ['brand' => 'Nothing', 'model' => 'Phone (2)'],
        ['brand' => 'Nothing', 'model' => 'Phone (2a)'],
        ['brand' => 'Nothing', 'model' => 'CMF Phone 1'],
    ];
?>

<?php $__env->startSection('content'); ?>
<section class="container-page brands-react-page">
    <h1 class="brands-react-title">All Brands</h1>
    <p class="brands-react-subtitle">Explore mobiles by manufacturer</p>

    <div class="brands-react-grid">
        <?php $__currentLoopData = $brandNames; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brandName): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $devices = collect($mobiles)->where('brand', $brandName)->values();
                $latest = $devices->first();
                $slug = str($brandName)->lower()->replaceMatches('/\s+/', '-')->toString();
            ?>
            <a href="<?php echo e(route('brands.detail', ['slug' => $slug])); ?>" class="brands-react-card">
                <div class="brands-react-icon"><?php echo e(str($brandName)->substr(0, 1)); ?></div>
                <div class="brands-react-name"><?php echo e($brandName); ?></div>
                <div class="brands-react-meta"><?php echo e($devices->count()); ?> devices</div>
                <?php if($latest): ?>
                    <div class="brands-react-latest">Latest: <?php echo e($latest['model']); ?></div>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\pages\brands.blade.php ENDPATH**/ ?>