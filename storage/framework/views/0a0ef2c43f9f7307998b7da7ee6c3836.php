<?php
    $nav = [
        ['href' => route('mobiles'), 'label' => 'Mobiles', 'route' => 'mobiles'],
        ['href' => route('brands'), 'label' => 'Brands', 'route' => 'brands'],
        ['href' => route('upcoming'), 'label' => 'Upcoming', 'route' => 'upcoming'],
        ['href' => route('compare'), 'label' => 'Compare', 'route' => 'compare'],
        ['href' => route('ai'), 'label' => 'AI Assistant', 'route' => 'ai'],
        ['href' => route('reviews'), 'label' => 'Reviews', 'route' => 'reviews'],
    ];
    $searchPhones = collect($searchPhones ?? []);
?>

<header class="site-header sticky-top">
    <div class="header-shell d-flex align-items-center gap-4">
        <a href="<?php echo e(route('home')); ?>" class="brand-link d-flex align-items-center gap-3 shrink-0">
            <span class="brand-mark">
                <i class="bi bi-compass"></i>
            </span>
            <span class="d-none d-sm-flex flex-column lh-1">
                <span class="font-display fw-bold brand-title tracking-tight">Explora</span>
                <span class="brand-kicker">mobile intelligence</span>
            </span>
        </a>

        <nav class="d-none d-md-flex align-items-center header-nav">
            <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($item['href']); ?>" class="nav-pill <?php echo e(request()->routeIs($item['route']) ? 'active' : ''); ?>">
                    <?php echo e($item['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </nav>

        <div class="ms-auto search-wrap" data-header-search data-phones='<?php echo json_encode($searchPhones, 15, 512) ?>'>
            <div class="position-relative">
                <i class="bi bi-search search-icon"></i>
                <input class="form-control search-input" type="search" placeholder="Search phones, brands..." data-header-search-input autocomplete="off">
                <div class="search-results" data-header-search-results>
                    <?php $__currentLoopData = $searchPhones->take(5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($phone['url']); ?>" class="search-result" data-search-result>
                            <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['name']); ?>">
                            <span class="min-w-0">
                                <span class="d-block text-sm fw-semibold text-truncate"><?php echo e($phone['name']); ?></span>
                                <span class="d-block text-xs text-muted text-truncate"><?php echo e($phone['meta']); ?></span>
                            </span>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <a href="<?php echo e(route('compare')); ?>" class="btn btn-explora-outline header-action d-none d-sm-inline-flex rounded-pill align-items-center gap-2" data-compare-link>
            <i class="bi bi-sliders2-vertical"></i>
            <span>Compare</span>
            <span class="badge compare-badge" data-compare-count>0</span>
        </a>
        <a href="<?php echo e(route('ai')); ?>" class="btn btn-explora header-action d-none d-sm-inline-flex rounded-pill align-items-center gap-2" data-ask-ai-link>
            <i class="bi bi-stars"></i>
            <span>Ask AI</span>
        </a>

        <button class="btn btn-ghost d-md-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu" aria-label="Open menu">
            <i class="bi bi-list fs-4"></i>
        </button>
    </div>
</header>

<div class="offcanvas offcanvas-end mobile-sheet" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-mark"><i class="bi bi-compass"></i></span>
            <span class="fw-bold">Explora</span>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="d-flex flex-column gap-1">
            <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e($item['href']); ?>" class="mobile-nav-link"><?php echo e($item['label']); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('admin')); ?>" class="mobile-nav-link text-muted">Admin</a>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\explora\resources\views/partials/header.blade.php ENDPATH**/ ?>