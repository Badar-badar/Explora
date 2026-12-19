<?php $__env->startSection('content'); ?>
<section class="page-hero">
    <div class="container-page py-12">
        <span class="eyebrow">Upcoming</span>
        <h1 class="display-5 fw-bold mt-3 mb-3">Upcoming Mobiles</h1>
        <p class="lead text-muted max-w-2xl mb-0">Devices launching soon · 4 upcoming</p>
    </div>
</section>

<?php
$upcomingPhones = [
    [
        'brand' => 'Apple',
        'model' => 'iPhone 16',
        'expected' => '2026-Q1',
        'price' => 'Rs. 389,999',
        'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&q=80',
        'details' => 'A18 chip · 8GB RAM · 120Hz display',
    ],
    [
        'brand' => 'Samsung',
        'model' => 'Galaxy Z Flip6',
        'expected' => '2026-Q1',
        'price' => 'Rs. 279,999',
        'image' => 'https://images.unsplash.com/photo-1510557880182-3d4d3cba35a5?auto=format&fit=crop&w=600&q=80',
        'details' => 'Snapdragon 8 Gen 3 · 12GB RAM · 3,700mAh',
    ],
    [
        'brand' => 'Nothing',
        'model' => 'Phone (3)',
        'expected' => '2026-Q2',
        'price' => 'Rs. 199,999',
        'image' => 'https://images.unsplash.com/photo-1601972602288-3be527b4f18d?auto=format&fit=crop&w=600&q=80',
        'details' => 'Custom chipset · 8GB RAM · 5,000mAh',
    ],
    [
        'brand' => 'OnePlus',
        'model' => 'Nord 4',
        'expected' => '2026-Q2',
        'price' => 'Rs. 149,999',
        'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&q=80',
        'details' => 'Snapdragon 7+ Gen 3 · 12GB RAM · 100W charging',
    ],
];
?>

<section class="container-page py-8">
    <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center justify-content-between gap-3 mb-6">
        <div>
            <h1 class="h2 fw-semibold mb-1">Upcoming Mobiles</h1>
            <p class="text-muted mb-0">Devices launching soon · <?php echo e(count($upcomingPhones)); ?> upcoming</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <span class="badge badge-pill badge-soft">Launching soon</span>
            <span class="badge badge-pill badge-soft">Stay notified</span>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 g-4">
        <?php $__currentLoopData = $upcomingPhones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col">
                <article class="upcoming-card p-4 h-100">
                    <div class="d-flex gap-4 align-items-start">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>" class="upcoming-card-image rounded-3 shadow-sm">
                        <div class="flex-fill">
                            <div class="d-flex flex-wrap gap-2 align-items-center mb-3">
                                <span class="badge badge-pill badge-outline">Upcoming</span>
                                <span class="text-muted small">Expected launch <?php echo e($phone['expected']); ?></span>
                            </div>
                            <h2 class="h5 fw-semibold mb-2"><?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?></h2>
                            <p class="text-sm text-muted mb-3"><?php echo e($phone['details']); ?></p>
                            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                <div>
                                    <p class="text-muted small mb-1">Expected price</p>
                                    <p class="fw-semibold text-primary mb-0"><?php echo e($phone['price']); ?></p>
                                </div>
                                <div class="text-muted small d-flex align-items-center gap-1"><i class="bi bi-clock"></i> Notify me when available</div>
                            </div>
                            <div class="d-flex gap-2 flex-wrap">
                                <a href="#" class="btn btn-sm btn-outline-primary rounded-pill">
                                    <i class="bi bi-bell-fill me-1"></i>
                                    Notify me
                                </a>
                                <a href="#" class="btn btn-sm btn-primary rounded-pill text-white">
                                    View details
                                </a>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\pages\upcoming.blade.php ENDPATH**/ ?>