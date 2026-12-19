<?php $__env->startSection('content'); ?>
<?php
    $cover = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=1200&h=700&q=80";
    $blogs = [
        ['slug' => 'best-gaming-phones-2025', 'title' => 'Best Gaming Phones of 2025', 'excerpt' => 'High refresh-rate displays, top-tier chips, and cooling that lasts.', 'category' => 'Gaming', 'date' => '2025-11-02', 'author' => 'Editorial Team', 'cover' => $cover('photo-1580910051074-3eb694886505')],
        ['slug' => 'best-camera-phones', 'title' => 'Best Camera Phones Right Now', 'excerpt' => 'From computational photography to periscope zooms.', 'category' => 'Camera', 'date' => '2025-10-20', 'author' => 'Editorial Team', 'cover' => $cover('photo-1616348436168-de43ad0db179')],
        ['slug' => 'phones-under-50000', 'title' => 'Best Phones Under 50,000', 'excerpt' => 'Value picks that punch above their price.', 'category' => 'Budget', 'date' => '2025-10-14', 'author' => 'Editorial Team', 'cover' => $cover('photo-1598327105666-5b89351aff97')],
        ['slug' => 'battery-champions', 'title' => 'Phones With the Best Battery Life', 'excerpt' => 'Multi-day endurance without compromise.', 'category' => 'Battery', 'date' => '2025-09-30', 'author' => 'Editorial Team', 'cover' => $cover('photo-1585060544812-6b45742d762f')],
        ['slug' => 'student-picks', 'title' => 'Top Phones for Students', 'excerpt' => 'Reliable, affordable, and long-lasting.', 'category' => 'Student', 'date' => '2025-09-10', 'author' => 'Editorial Team', 'cover' => $cover('photo-1511707171634-5f897ff02aa9')],
        ['slug' => 'business-phones', 'title' => 'Best Business Phones', 'excerpt' => 'Security, productivity, and battery for the workday.', 'category' => 'Business', 'date' => '2025-08-28', 'author' => 'Editorial Team', 'cover' => $cover('photo-1592750475338-74b7b21085ab')],
    ];
?>

<section class="container-page reviews-page py-8">
    <h1 class="reviews-heading">Reviews &amp; Buying Guides</h1>
    <p class="reviews-subtitle">Editorial guides to help you choose</p>

    <div class="reviews-grid mt-6">
        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('reviews.show', ['slug' => $blog['slug']])); ?>" class="review-card-link">
                <article class="review-card">
                    <img src="<?php echo e($blog['cover']); ?>" alt="<?php echo e($blog['title']); ?>" class="review-card-cover">
                    <div class="review-card-body">
                        <span class="review-badge"><?php echo e($blog['category']); ?></span>
                        <h2 class="review-card-title"><?php echo e($blog['title']); ?></h2>
                        <p class="review-card-excerpt"><?php echo e($blog['excerpt']); ?></p>
                        <div class="review-card-meta"><?php echo e($blog['author']); ?> &middot; <?php echo e($blog['date']); ?></div>
                    </div>
                </article>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/reviews.blade.php ENDPATH**/ ?>