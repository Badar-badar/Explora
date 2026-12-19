<?php
    $brandMeta = [
        'Apple' => ['description' => 'Premium ecosystem devices with industry-leading chips and cameras.', 'founded' => '1976'],
        'Samsung' => ['description' => 'Global leader in Android flagships, foldables, and immersive displays.', 'founded' => '1938'],
        'Xiaomi' => ['description' => 'Feature-packed devices with sharp performance and aggressive pricing.', 'founded' => '2010'],
        'Redmi' => ['description' => 'Value-focused smartphones with large batteries and bright displays.', 'founded' => '2013'],
        'Poco' => ['description' => 'Performance-first phones for gaming and enthusiast buyers.', 'founded' => '2018'],
        'Oppo' => ['description' => 'Camera-led designs with sleek finishes and fast charging.', 'founded' => '2004'],
        'Vivo' => ['description' => 'Stylish camera phones with smooth displays and selfie-focused features.', 'founded' => '2009'],
        'Realme' => ['description' => 'Fast, youthful Android phones tuned for strong value.', 'founded' => '2018'],
        'OnePlus' => ['description' => 'Flagship-killer performance and a clean, fast Android experience.', 'founded' => '2013'],
        'Infinix' => ['description' => 'Budget-friendly smartphones with bold screens and long battery life.', 'founded' => '2013'],
        'Tecno' => ['description' => 'Accessible Android phones with strong camera and design options.', 'founded' => '2006'],
        'Motorola' => ['description' => 'Reliable Android devices with clean software and iconic foldables.', 'founded' => '1928'],
        'Google Pixel' => ['description' => 'Google-built Android phones known for AI features and computational photography.', 'founded' => '2016'],
        'Honor' => ['description' => 'Sleek devices with strong displays, batteries, and premium design.', 'founded' => '2013'],
        'Huawei' => ['description' => 'Premium hardware, advanced cameras, and distinctive industrial design.', 'founded' => '1987'],
        'Nothing' => ['description' => 'Minimalist phones with transparent design and a distinctive software feel.', 'founded' => '2020'],
    ];
    $brandNames = array_keys($brandMeta);
    $mobiles = [
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro Max', 'price' => 489999, 'status' => 'Latest', 'rating' => 4.9, 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Apple', 'model' => 'iPhone 15 Pro', 'price' => 399999, 'status' => 'Popular', 'rating' => 4.8, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Apple', 'model' => 'iPhone 15', 'price' => 319999, 'status' => 'Latest', 'rating' => 4.7, 'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Apple', 'model' => 'iPhone 14', 'price' => 249999, 'status' => 'Popular', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'price' => 349999, 'status' => 'Latest', 'rating' => 4.8, 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Samsung', 'model' => 'Galaxy S24+', 'price' => 259999, 'status' => 'Popular', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Samsung', 'model' => 'Galaxy A55', 'price' => 149999, 'status' => 'Latest', 'rating' => 4.3, 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Samsung', 'model' => 'Galaxy Z Flip5', 'price' => 269999, 'status' => 'Popular', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Xiaomi', 'model' => '14 Pro', 'price' => 179999, 'status' => 'Latest', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1546054454-aa26e2b734c7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Xiaomi', 'model' => '14', 'price' => 129999, 'status' => 'Popular', 'rating' => 4.4, 'image' => 'https://images.unsplash.com/photo-1520923642038-b4259acecbd7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Xiaomi', 'model' => '13T Pro', 'price' => 99999, 'status' => 'Budget', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Redmi', 'model' => 'Note 13 Pro+', 'price' => 89999, 'status' => 'Latest', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Redmi', 'model' => 'Note 13', 'price' => 39999, 'status' => 'Popular', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Redmi', 'model' => '12 5G', 'price' => 52999, 'status' => 'Budget', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Poco', 'model' => 'X6 Pro', 'price' => 109999, 'status' => 'Popular', 'rating' => 4.3, 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Poco', 'model' => 'F6', 'price' => 119999, 'status' => 'Latest', 'rating' => 4.4, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Poco', 'model' => 'M6 Pro', 'price' => 64999, 'status' => 'Budget', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Oppo', 'model' => 'Find X7 Ultra', 'price' => 249999, 'status' => 'Latest', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Oppo', 'model' => 'Reno 11 Pro', 'price' => 139999, 'status' => 'Popular', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Oppo', 'model' => 'A78', 'price' => 69999, 'status' => 'Budget', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Vivo', 'model' => 'X100 Pro', 'price' => 269999, 'status' => 'Latest', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Vivo', 'model' => 'V30 Pro', 'price' => 159999, 'status' => 'Latest', 'rating' => 4.4, 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Vivo', 'model' => 'Y100', 'price' => 79999, 'status' => 'Popular', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1546054454-aa26e2b734c7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Realme', 'model' => 'GT 5 Pro', 'price' => 189999, 'status' => 'Latest', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1520923642038-b4259acecbd7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Realme', 'model' => 'Narzo 70', 'price' => 36999, 'status' => 'Latest', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Realme', 'model' => 'C67', 'price' => 54999, 'status' => 'Budget', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'OnePlus', 'model' => 'OnePlus 12', 'price' => 229999, 'status' => 'Latest', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'OnePlus', 'model' => 'Nord 3', 'price' => 109999, 'status' => 'Popular', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'OnePlus', 'model' => 'Open', 'price' => 199999, 'status' => 'Latest', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Infinix', 'model' => 'Zero 30 5G', 'price' => 89999, 'status' => 'Latest', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Infinix', 'model' => 'Note 40 Pro', 'price' => 71999, 'status' => 'Popular', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Infinix', 'model' => 'GT 20 Pro', 'price' => 99999, 'status' => 'Latest', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Tecno', 'model' => 'Phantom V Flip', 'price' => 179999, 'status' => 'Latest', 'rating' => 4.3, 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Tecno', 'model' => 'Camon 30 Premier', 'price' => 124999, 'status' => 'Popular', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Tecno', 'model' => 'Spark 20 Pro+', 'price' => 59999, 'status' => 'Budget', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Motorola', 'model' => 'Edge 50 Ultra', 'price' => 219999, 'status' => 'Latest', 'rating' => 4.4, 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Motorola', 'model' => 'Razr 40 Ultra', 'price' => 199999, 'status' => 'Popular', 'rating' => 4.3, 'image' => 'https://images.unsplash.com/photo-1546054454-aa26e2b734c7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Motorola', 'model' => 'G84', 'price' => 74999, 'status' => 'Budget', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1520923642038-b4259acecbd7?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 8 Pro', 'price' => 269999, 'status' => 'Latest', 'rating' => 4.7, 'image' => 'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 8', 'price' => 199999, 'status' => 'Popular', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Google Pixel', 'model' => 'Pixel 7a', 'price' => 139999, 'status' => 'Budget', 'rating' => 4.3, 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Honor', 'model' => 'Magic 6 Pro', 'price' => 239999, 'status' => 'Latest', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Honor', 'model' => '90', 'price' => 129999, 'status' => 'Popular', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Honor', 'model' => 'X9b', 'price' => 109999, 'status' => 'Budget', 'rating' => 4.1, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Huawei', 'model' => 'Pura 70 Ultra', 'price' => 329999, 'status' => 'Latest', 'rating' => 4.6, 'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Huawei', 'model' => 'Mate 60 Pro', 'price' => 299999, 'status' => 'Popular', 'rating' => 4.5, 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Huawei', 'model' => 'Nova 12', 'price' => 129999, 'status' => 'Budget', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Nothing', 'model' => 'Phone (2)', 'price' => 189999, 'status' => 'Latest', 'rating' => 4.4, 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Nothing', 'model' => 'Phone (2a)', 'price' => 99999, 'status' => 'Popular', 'rating' => 4.2, 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80'],
        ['brand' => 'Nothing', 'model' => 'CMF Phone 1', 'price' => 79999, 'status' => 'Budget', 'rating' => 4.0, 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80'],
    ];
    $brand = collect($brandNames)->first(fn ($name) => str($name)->lower()->replaceMatches('/\s+/', '-')->toString() === ($slug ?? ''));
    $meta = $brand ? $brandMeta[$brand] : null;
    $devices = $brand ? collect($mobiles)->where('brand', $brand)->values() : collect();
    $rupees = fn ($amount) => 'Rs. ' . number_format($amount);
?>

<?php $__env->startSection('content'); ?>
<section class="container-page brand-detail-react-page">
    <?php if($brand): ?>
        <div class="brand-detail-hero">
            <div class="brand-detail-kicker">Brand</div>
            <h1 class="brand-detail-title"><?php echo e($brand); ?></h1>
            <p class="brand-detail-copy"><?php echo e($meta['description']); ?></p>
            <div class="brand-detail-stats">
                <div><span>Devices:</span> <strong><?php echo e($devices->count()); ?></strong></div>
                <div><span>Founded:</span> <strong><?php echo e($meta['founded']); ?></strong></div>
            </div>
        </div>

        <h2 class="brand-detail-section-title">All <?php echo e($brand); ?> mobiles</h2>
        <div class="brand-detail-grid">
            <?php $__currentLoopData = $devices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $device): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $deviceSlug = str("{$device['brand']} {$device['model']}")->lower()->replaceMatches('/[^a-z0-9]+/', '-')->trim('-')->toString();
                ?>
                <article class="brand-phone-card">
                    <a href="<?php echo e(route('mobiles.show', ['slug' => $deviceSlug])); ?>" class="brand-phone-image">
                        <img src="<?php echo e($device['image']); ?>" alt="<?php echo e($device['brand']); ?> <?php echo e($device['model']); ?>">
                        <span><?php echo e($device['status']); ?></span>
                    </a>
                    <div class="brand-phone-body">
                        <div class="brand-phone-brand"><?php echo e($device['brand']); ?></div>
                        <a href="<?php echo e(route('mobiles.show', ['slug' => $deviceSlug])); ?>" class="brand-phone-title"><?php echo e($device['model']); ?></a>
                        <div class="brand-phone-rating">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                            <small><?php echo e(number_format($device['rating'], 1)); ?></small>
                        </div>
                        <div class="brand-phone-footer">
                            <strong><?php echo e($rupees($device['price'])); ?></strong>
                            <span>Compare</span>
                        </div>
                    </div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php else: ?>
        <div class="brand-not-found">Brand not found</div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/brand-detail.blade.php ENDPATH**/ ?>