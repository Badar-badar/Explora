<?php $__env->startSection('content'); ?>
<?php
    $cover = fn ($id) => "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=1200&h=700&q=80";
    $blogs = [
        ['slug' => 'best-gaming-phones-2025', 'title' => 'Best Gaming Phones of 2025', 'excerpt' => 'High refresh-rate displays, top-tier chips, and cooling that lasts.', 'category' => 'Gaming', 'date' => '2025-11-02', 'author' => 'Editorial Team', 'cover' => $cover('photo-1580910051074-3eb694886505'), 'content' => 'Full guide to the best gaming phones with our benchmarks and buying advice. We prioritize sustained performance, thermal control, touch response, speaker quality, and screens that stay smooth during long sessions.'],
        ['slug' => 'best-camera-phones', 'title' => 'Best Camera Phones Right Now', 'excerpt' => 'From computational photography to periscope zooms.', 'category' => 'Camera', 'date' => '2025-10-20', 'author' => 'Editorial Team', 'cover' => $cover('photo-1616348436168-de43ad0db179'), 'content' => 'The definitive list of camera phones for enthusiasts and pros. We look at daylight detail, low-light consistency, portrait separation, video stabilization, zoom range, and how quickly each phone gets a reliable shot.'],
        ['slug' => 'phones-under-50000', 'title' => 'Best Phones Under 50,000', 'excerpt' => 'Value picks that punch above their price.', 'category' => 'Budget', 'date' => '2025-10-14', 'author' => 'Editorial Team', 'cover' => $cover('photo-1598327105666-5b89351aff97'), 'content' => 'Balanced mid-range phones that stand out. The best value devices combine dependable performance, strong battery life, clean software, and displays that feel better than the price suggests.'],
        ['slug' => 'battery-champions', 'title' => 'Phones With the Best Battery Life', 'excerpt' => 'Multi-day endurance without compromise.', 'category' => 'Battery', 'date' => '2025-09-30', 'author' => 'Editorial Team', 'cover' => $cover('photo-1585060544812-6b45742d762f'), 'content' => 'Endurance test winners and honorable mentions. We consider screen-on time, standby drain, charging speed, chipset efficiency, and whether battery life stays reliable after heavy camera, gaming, and navigation use.'],
        ['slug' => 'student-picks', 'title' => 'Top Phones for Students', 'excerpt' => 'Reliable, affordable, and long-lasting.', 'category' => 'Student', 'date' => '2025-09-10', 'author' => 'Editorial Team', 'cover' => $cover('photo-1511707171634-5f897ff02aa9'), 'content' => 'Great phones for study, streaming, and social. Student picks need good battery life, enough storage, dependable cameras for notes and projects, and pricing that leaves room for accessories.'],
        ['slug' => 'business-phones', 'title' => 'Best Business Phones', 'excerpt' => 'Security, productivity, and battery for the workday.', 'category' => 'Business', 'date' => '2025-08-28', 'author' => 'Editorial Team', 'cover' => $cover('photo-1592750475338-74b7b21085ab'), 'content' => 'Phones built for professionals. We focus on security updates, call quality, battery confidence, display readability, multitasking performance, and ecosystem features that make the workday smoother.'],
    ];
    $blog = collect($blogs)->firstWhere('slug', $slug ?? '');
?>

<?php if($blog): ?>
    <article class="container-page review-article py-8">
        <a href="<?php echo e(route('reviews')); ?>" class="review-back-link">&larr; Back to reviews</a>
        <div class="mt-4">
            <span class="review-badge"><?php echo e($blog['category']); ?></span>
        </div>
        <h1 class="review-article-title"><?php echo e($blog['title']); ?></h1>
        <div class="review-article-meta"><?php echo e($blog['author']); ?> &middot; <?php echo e($blog['date']); ?></div>
        <img src="<?php echo e($blog['cover']); ?>" alt="" class="review-article-cover">
        <div class="review-prose">
            <p class="review-lead"><?php echo e($blog['excerpt']); ?></p>
            <p><?php echo e($blog['content']); ?></p>
            <p>Our editors evaluate each device across performance, battery, camera, display, and value. Recommendations are updated regularly as new devices launch.</p>
        </div>
    </article>
<?php else: ?>
    <section class="container-page py-20 text-center">
        <h1 class="h4 fw-semibold">Article not found</h1>
        <a href="<?php echo e(route('reviews')); ?>" class="btn btn-explora rounded-pill mt-3">Back to reviews</a>
    </section>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\pages\review-detail.blade.php ENDPATH**/ ?>