<?php
    $socialLinks = [
        ['label' => 'X', 'icon' => 'bi-twitter-x', 'href' => '#'],
        ['label' => 'Instagram', 'icon' => 'bi-instagram', 'href' => '#'],
        ['label' => 'GitHub', 'icon' => 'bi-github', 'href' => '#'],
        ['label' => 'Email', 'icon' => 'bi-envelope', 'href' => 'mailto:hello@explora.test'],
    ];

    $footerSections = [
        'Explore' => [
            ['label' => 'All Mobiles', 'href' => route('mobiles')],
            ['label' => 'Brands', 'href' => route('brands')],
            ['label' => 'Upcoming', 'href' => route('upcoming')],
            ['label' => 'Compare', 'href' => route('compare')],
        ],
        'By Price' => [
            ['label' => 'Under 30,000', 'href' => route('price', 'under-30000')],
            ['label' => 'Under 50,000', 'href' => route('price', 'under-50000')],
            ['label' => 'Under 100,000', 'href' => route('price', 'under-100000')],
            ['label' => 'Premium', 'href' => route('price', 'premium')],
            ['label' => 'Best Value', 'href' => route('price', 'best-value')],
        ],
        'Company' => [
            ['label' => 'Reviews & Guides', 'href' => route('reviews')],
            ['label' => 'AI Assistant', 'href' => route('ai')],
            ['label' => 'Admin', 'href' => route('admin')],
        ],
    ];
?>

<footer class="site-footer mt-20">
    <div class="container-page py-14">
        <div class="row g-5">
            <div class="col-md-5">
                <div class="d-flex align-items-center gap-2">
                    <span class="brand-mark"><i class="bi bi-compass"></i></span>
                    <span>
                        <span class="d-block font-display fw-bold fs-5 lh-1">Explora</span>
                        <span class="brand-kicker">mobile intelligence</span>
                    </span>
                </div>
                <p class="mt-4 text-sm text-muted max-w-sm">
                    Explora is your AI-powered guide to modern smartphones - deep specs, real comparisons, and recommendations that actually fit you.
                </p>
                <div class="mt-4 d-flex gap-2">
                    <?php $__currentLoopData = $socialLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($link['href']); ?>" class="social-link" aria-label="<?php echo e($link['label']); ?>">
                            <i class="bi <?php echo e($link['icon']); ?>"></i>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <?php $__currentLoopData = $footerSections; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $heading => $links): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md">
                    <h6 class="fw-semibold mb-3"><?php echo e($heading); ?></h6>
                    <ul class="footer-list">
                        <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><a href="<?php echo e($link['href']); ?>"><?php echo e($link['label']); ?></a></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container-page py-4 d-flex justify-content-between flex-wrap gap-2 text-xs text-muted">
            <span>&copy; <?php echo e(date('Y')); ?> Explora. Crafted with care.</span>
            <span>Prices are indicative and may vary by region.</span>
        </div>
    </div>
</footer>
<?php /**PATH C:\xampp\htdocs\explora\resources\views\partials\footer.blade.php ENDPATH**/ ?>