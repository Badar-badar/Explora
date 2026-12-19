<?php
    $phones = [
        ['id' => 1, 'brand' => 'Apple', 'model' => 'iPhone 15 Pro Max', 'slug' => 'apple-iphone-15-pro-max', 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 459999, 'old' => 499999, 'status' => 'Latest', 'rating' => 4.9, 'ram' => 8, 'storage' => 256, 'battery' => 4441, 'display' => '6.7', 'network' => '5G', 'processor' => 'Apple A17 Pro', 'camera' => '48MP'],
        ['id' => 2, 'brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'slug' => 'samsung-galaxy-s24-ultra', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 419999, 'old' => 469999, 'status' => 'Popular', 'rating' => 4.8, 'ram' => 12, 'storage' => 512, 'battery' => 5000, 'display' => '6.8', 'network' => '5G', 'processor' => 'Snapdragon 8 Gen 3', 'camera' => '200MP'],
        ['id' => 3, 'brand' => 'Google Pixel', 'model' => 'Pixel 8 Pro', 'slug' => 'google-pixel-8-pro', 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 269999, 'old' => 299999, 'status' => 'Latest', 'rating' => 4.7, 'ram' => 12, 'storage' => 256, 'battery' => 5050, 'display' => '6.7', 'network' => '5G', 'processor' => 'Tensor G3', 'camera' => '50MP'],
        ['id' => 4, 'brand' => 'OnePlus', 'model' => '12', 'slug' => 'oneplus-12', 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 259999, 'old' => 289999, 'status' => 'Popular', 'rating' => 4.6, 'ram' => 16, 'storage' => 512, 'battery' => 5400, 'display' => '6.8', 'network' => '5G', 'processor' => 'Snapdragon 8 Gen 3', 'camera' => '50MP'],
        ['id' => 5, 'brand' => 'Xiaomi', 'model' => '14 Pro', 'slug' => 'xiaomi-14-pro', 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 224999, 'old' => 251999, 'status' => 'Latest', 'rating' => 4.5, 'ram' => 12, 'storage' => 256, 'battery' => 4880, 'display' => '6.7', 'network' => '5G', 'processor' => 'Snapdragon 8 Gen 3', 'camera' => '50MP'],
        ['id' => 6, 'brand' => 'Vivo', 'model' => 'V30 Pro', 'slug' => 'vivo-v30-pro', 'image' => 'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 159999, 'old' => 179999, 'status' => 'Latest', 'rating' => 4.4, 'ram' => 12, 'storage' => 256, 'battery' => 5000, 'display' => '6.8', 'network' => '5G', 'processor' => 'Dimensity 8200', 'camera' => '50MP'],
        ['id' => 7, 'brand' => 'Poco', 'model' => 'X6 Pro', 'slug' => 'poco-x6-pro', 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 109999, 'old' => 124999, 'status' => 'Popular', 'rating' => 4.3, 'ram' => 12, 'storage' => 512, 'battery' => 5000, 'display' => '6.7', 'network' => '5G', 'processor' => 'Dimensity 8300', 'camera' => '64MP'],
        ['id' => 8, 'brand' => 'Redmi', 'model' => 'Note 13', 'slug' => 'redmi-note-13', 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 39999, 'old' => 45999, 'status' => 'Budget', 'rating' => 4.1, 'ram' => 8, 'storage' => 128, 'battery' => 5000, 'display' => '6.6', 'network' => '4G', 'processor' => 'Snapdragon 685', 'camera' => '108MP'],
        ['id' => 9, 'brand' => 'Realme', 'model' => 'Narzo 70', 'slug' => 'realme-narzo-70', 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 36999, 'old' => 41999, 'status' => 'Budget', 'rating' => 4.0, 'ram' => 8, 'storage' => 128, 'battery' => 5000, 'display' => '6.7', 'network' => '5G', 'processor' => 'Dimensity 7050', 'camera' => '50MP'],
        ['id' => 10, 'brand' => 'Nothing', 'model' => 'Phone (3)', 'slug' => 'nothing-phone-3', 'image' => 'https://images.unsplash.com/photo-1546054454-aa26e2b734c7?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 189999, 'old' => 209999, 'status' => 'Upcoming', 'rating' => 4.6, 'ram' => 12, 'storage' => 256, 'battery' => 5000, 'display' => '6.7', 'network' => '5G', 'processor' => 'Snapdragon 8s Gen 3', 'camera' => '50MP'],
        ['id' => 11, 'brand' => 'Samsung', 'model' => 'Galaxy Z Flip6', 'slug' => 'samsung-galaxy-z-flip6', 'image' => 'https://images.unsplash.com/photo-1520923642038-b4259acecbd7?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 339999, 'old' => 369999, 'status' => 'Upcoming', 'rating' => 4.5, 'ram' => 12, 'storage' => 256, 'battery' => 4000, 'display' => '6.7', 'network' => '5G', 'processor' => 'Snapdragon 8 Gen 3', 'camera' => '50MP'],
        ['id' => 12, 'brand' => 'Apple', 'model' => 'iPhone 16', 'slug' => 'apple-iphone-16', 'image' => 'https://images.unsplash.com/photo-1512428559087-560fa5ceab42?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 329999, 'old' => 359999, 'status' => 'Upcoming', 'rating' => 4.7, 'ram' => 8, 'storage' => 256, 'battery' => 4500, 'display' => '6.3', 'network' => '5G', 'processor' => 'Apple A18', 'camera' => '48MP'],
    ];

    $brands = ['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor', 'Huawei', 'Nothing'];
    $latest = array_slice(array_values(array_filter($phones, fn ($phone) => $phone['status'] === 'Latest')), 0, 4);
    $popular = array_slice(array_values(array_filter($phones, fn ($phone) => in_array($phone['status'], ['Popular', 'Latest']))), 0, 4);
    $budget = array_slice(array_values(array_filter($phones, fn ($phone) => $phone['price'] < 50000)), 0, 4);
    $upcoming = array_slice(array_values(array_filter($phones, fn ($phone) => $phone['status'] === 'Upcoming')), 0, 4);
    $showcase = array_slice($phones, 0, 6);
    $editorPick = $phones[0];
    $comparisons = [[$phones[0], $phones[1]], [$phones[2], $phones[3]], [$phones[4], $phones[6]], [$phones[7], $phones[8]]];

    $categories = [
        ['icon' => 'bi-controller', 'label' => 'Gaming', 'tint' => 'category-violet'],
        ['icon' => 'bi-camera', 'label' => 'Camera', 'tint' => 'category-amber'],
        ['icon' => 'bi-battery-full', 'label' => 'Battery', 'tint' => 'category-emerald'],
        ['icon' => 'bi-wallet2', 'label' => 'Budget', 'tint' => 'category-sky'],
        ['icon' => 'bi-cpu', 'label' => 'Flagship', 'tint' => 'category-rose'],
        ['icon' => 'bi-shield-check', 'label' => 'Business', 'tint' => 'category-slate'],
    ];

    $blogs = [
        ['slug' => 'best-gaming-phones-2025', 'title' => 'Best Gaming Phones of 2025', 'excerpt' => 'High refresh-rate displays, top-tier chips, and cooling that lasts.', 'category' => 'Gaming', 'date' => '2025-11-02', 'author' => 'Editorial Team', 'cover' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=1200&h=700&q=80'],
        ['slug' => 'best-camera-phones', 'title' => 'Best Camera Phones Right Now', 'excerpt' => 'From computational photography to periscope zooms.', 'category' => 'Camera', 'date' => '2025-10-20', 'author' => 'Editorial Team', 'cover' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=1200&h=700&q=80'],
        ['slug' => 'phones-under-50000', 'title' => 'Best Phones Under 50,000', 'excerpt' => 'Value picks that punch above their price.', 'category' => 'Budget', 'date' => '2025-10-14', 'author' => 'Editorial Team', 'cover' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=1200&h=700&q=80'],
    ];

    $testimonials = [
        ['name' => 'Ayesha K.', 'role' => 'Photographer', 'quote' => 'The AI matched me with a phone whose camera actually delivers. Comparison view sealed it.', 'avatar' => 'https://i.pravatar.cc/80?img=47'],
        ['name' => 'Daniel R.', 'role' => 'Mobile Gamer', 'quote' => 'Filtering by GPU and refresh rate in seconds is a superpower. Explora is way better than scrolling forums.', 'avatar' => 'https://i.pravatar.cc/80?img=12'],
        ['name' => 'Priya S.', 'role' => 'Student', 'quote' => 'Loved the honest pros and cons. Found a phone under my budget without regret.', 'avatar' => 'https://i.pravatar.cc/80?img=32'],
    ];

    $rupees = fn ($amount) => 'Rs ' . number_format($amount);
?>

<?php $__env->startSection('content'); ?>
<section class="home-hero position-relative overflow-hidden">
    <div class="hero-grid"></div>
    <div class="container-page pt-16 pb-20">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge-soft mb-4">
                    <span class="pulse-dot"></span>
                    <i class="bi bi-stars"></i>
                    AI-powered mobile discovery
                </span>
                <h1 class="font-display hero-title fw-bold mb-4">
                    Discover the phone <br class="d-none d-md-block">
                    built for <span class="text-gradient-brand">the way you live.</span>
                </h1>
                <p class="hero-copy text-muted mb-4">
                    Explora curates 50+ smartphones across 16 brands. Filter with precision, compare side-by-side, and let AI recommend your perfect match in seconds.
                </p>

                <form class="hero-search position-relative" action="<?php echo e(route('mobiles')); ?>" method="get">
                    <i class="bi bi-search"></i>
                    <input name="q" class="form-control" type="search" placeholder="Try iPhone 15, Galaxy S24, or Pixel 8 Pro">
                    <button class="btn btn-explora rounded-pill" type="submit">
                        Search <i class="bi bi-arrow-right"></i>
                    </button>
                </form>

                <div class="mt-3 d-flex flex-wrap gap-2 align-items-center text-xs text-muted">
                    <strong class="text-dark">Popular:</strong>
                    <?php $__currentLoopData = ['Galaxy S24 Ultra', 'iPhone 15 Pro', 'Pixel 8', 'OnePlus 12', 'Xiaomi 14']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $term): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('mobiles')); ?>?q=<?php echo e(urlencode($term)); ?>" class="quick-chip"><?php echo e($term); ?></a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-4 d-flex flex-wrap align-items-center gap-4 text-sm">
                    <div class="d-flex align-items-center gap-2">
                        <div class="avatar-stack">
                            <?php $__currentLoopData = [47, 12, 32, 5]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $avatar): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <img src="https://i.pravatar.cc/40?img=<?php echo e($avatar); ?>" alt="Shopper">
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <span class="text-muted"><strong class="text-dark">12k+</strong> shoppers helped</span>
                    </div>
                    <span class="vr small-vr"></span>
                    <div class="d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-accent"></i>
                        <strong>4.9</strong>
                        <span class="text-muted">/ 5 rating</span>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ai-card text-white">
                    <div class="ai-glow ai-glow-top"></div>
                    <div class="ai-glow ai-glow-bottom"></div>
                    <div class="position-relative">
                        <div class="d-flex align-items-center gap-2 fw-semibold mb-3">
                            <span class="icon-glass"><i class="bi bi-stars"></i></span>
                            Ask Explora AI
                        </div>
                        <p class="text-white-70 text-sm mb-4">Describe what you need: budget, use case, must-haves. Get personalized picks.</p>
                        <form class="d-flex gap-2" action="<?php echo e(route('ai')); ?>" method="get">
                            <input name="q" class="form-control input-glass" placeholder="Best camera phone under 100k?">
                            <button class="btn btn-accent" type="submit">Ask</button>
                        </form>
                        <div class="mt-4 d-flex flex-wrap gap-2">
                            <?php $__currentLoopData = ['Under 50k with great camera', 'Best for gaming', 'Long battery for travel']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prompt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a class="prompt-chip" href="<?php echo e(route('ai')); ?>?q=<?php echo e(urlencode($prompt)); ?>"><?php echo e($prompt); ?></a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>

                <article class="editor-card mt-4">
                    <img src="<?php echo e($editorPick['image']); ?>" alt="<?php echo e($editorPick['model']); ?>">
                    <div class="min-w-0 flex-fill">
                        <div class="mini-kicker">Editor's Pick</div>
                        <h2 class="h6 fw-bold mb-1 text-truncate"><?php echo e($editorPick['brand']); ?> <?php echo e($editorPick['model']); ?></h2>
                        <div class="text-xs text-muted d-flex align-items-center gap-2">
                            <i class="bi bi-star-fill text-accent"></i>
                            <?php echo e(number_format($editorPick['rating'], 1)); ?> - <?php echo e($rupees($editorPick['price'])); ?>

                        </div>
                    </div>
                    <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-ghost rounded-circle"><i class="bi bi-chevron-right"></i></a>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="container-page stats-lift">
    <div class="stat-card">
        <?php $__currentLoopData = [['Mobiles catalogued', '50+'], ['Top brands', count($brands)], ['AI recommendations', '12k'], ['Editor guides', count($blogs)]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="stat-item">
                <div class="stat-value text-gradient-brand"><?php echo e($stat[1]); ?></div>
                <div class="stat-label"><?php echo e($stat[0]); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Browse by use case</div>
            <h2 class="fw-bold">What are you looking for?</h2>
            <p class="text-muted mb-0">Shortcut to the phones that match your priorities.</p>
        </div>
    </div>
    <div class="row g-3">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="<?php echo e(route('mobiles')); ?>?q=<?php echo e(urlencode($category['label'])); ?>" class="category-card <?php echo e($category['tint']); ?>">
                    <span class="category-icon"><i class="bi <?php echo e($category['icon']); ?>"></i></span>
                    <strong><?php echo e($category['label']); ?></strong>
                    <small>Top picks <i class="bi bi-arrow-right"></i></small>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Top manufacturers</div>
            <h2 class="fw-bold">Shop by brand</h2>
        </div>
        <a href="<?php echo e(route('brands')); ?>" class="btn btn-ghost rounded-pill">All brands <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="brand-grid">
        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('brands')); ?>" class="brand-logo-card">
                <span><?php echo e(strtoupper(substr(str_replace(' ', '', $brand), 0, 2))); ?></span>
                <strong><?php echo e($brand); ?></strong>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Just launched</div>
            <h2 class="fw-bold">Latest mobiles</h2>
            <p class="text-muted mb-0">Freshly announced devices worth watching.</p>
        </div>
        <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-ghost rounded-pill">Browse all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $latest; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="<?php echo e(route('mobiles')); ?>" class="catalog-image">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
                        <span class="badge-ui <?php echo e($phone['status'] === 'Upcoming' ? 'outline' : ''); ?>"><?php echo e($phone['status']); ?></span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted"><?php echo e($phone['brand']); ?></div>
                        <a href="<?php echo e(route('mobiles')); ?>" class="catalog-title"><?php echo e($phone['model']); ?></a>
                        <div class="rating-line mt-1">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                            <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span><?php echo e($phone['ram']); ?>GB / <?php echo e($phone['storage']); ?>GB</span>
                            <span><?php echo e($phone['battery']); ?> mAh</span>
                            <span><?php echo e($phone['display']); ?>"</span>
                            <span><?php echo e($phone['network']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm"><?php echo e($rupees($phone['price'])); ?></strong>
                                <small class="text-muted text-decoration-line-through d-block"><?php echo e($rupees($phone['old'])); ?></small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="row g-4">
        <?php $__currentLoopData = [
            ['bi-arrow-left-right', 'Compare side-by-side', 'Pick up to 4 phones and see specs, pros and cons, and an AI verdict.', route('compare'), 'category-violet'],
            ['bi-stars', 'AI recommendations', 'Chat your requirements and get tailored picks with reasoning.', route('ai'), 'category-amber'],
            ['bi-graph-up-arrow', 'Editor guides', 'Curated buying guides for gaming, camera, budget and more.', route('reviews'), 'category-emerald'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <a href="<?php echo e($feature[3]); ?>" class="feature-card <?php echo e($feature[4]); ?>">
                    <span class="category-icon"><i class="bi <?php echo e($feature[0]); ?>"></i></span>
                    <h3><?php echo e($feature[1]); ?></h3>
                    <p><?php echo e($feature[2]); ?></p>
                    <strong>Learn more <i class="bi bi-arrow-right"></i></strong>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Trending now</div>
            <h2 class="fw-bold">Popular right now</h2>
        </div>
        <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-ghost rounded-pill">See all <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $popular; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="<?php echo e(route('mobiles')); ?>" class="catalog-image">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
                        <span class="badge-ui <?php echo e($phone['status'] === 'Upcoming' ? 'outline' : ''); ?>"><?php echo e($phone['status']); ?></span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted"><?php echo e($phone['brand']); ?></div>
                        <a href="<?php echo e(route('mobiles')); ?>" class="catalog-title"><?php echo e($phone['model']); ?></a>
                        <div class="rating-line mt-1">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                            <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span><?php echo e($phone['ram']); ?>GB / <?php echo e($phone['storage']); ?>GB</span>
                            <span><?php echo e($phone['battery']); ?> mAh</span>
                            <span><?php echo e($phone['display']); ?>"</span>
                            <span><?php echo e($phone['network']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm"><?php echo e($rupees($phone['price'])); ?></strong>
                                <small class="text-muted text-decoration-line-through d-block"><?php echo e($rupees($phone['old'])); ?></small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Best value</div>
            <h2 class="fw-bold">Under Rs 50,000</h2>
            <p class="text-muted mb-0">Great performance without breaking the bank.</p>
        </div>
        <a href="<?php echo e(route('price', 'under-50000')); ?>" class="btn btn-ghost rounded-pill">All <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $budget; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="<?php echo e(route('mobiles')); ?>" class="catalog-image">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
                        <span class="badge-ui <?php echo e($phone['status'] === 'Upcoming' ? 'outline' : ''); ?>"><?php echo e($phone['status']); ?></span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted"><?php echo e($phone['brand']); ?></div>
                        <a href="<?php echo e(route('mobiles')); ?>" class="catalog-title"><?php echo e($phone['model']); ?></a>
                        <div class="rating-line mt-1">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                            <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span><?php echo e($phone['ram']); ?>GB / <?php echo e($phone['storage']); ?>GB</span>
                            <span><?php echo e($phone['battery']); ?> mAh</span>
                            <span><?php echo e($phone['display']); ?>"</span>
                            <span><?php echo e($phone['network']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm"><?php echo e($rupees($phone['price'])); ?></strong>
                                <small class="text-muted text-decoration-line-through d-block"><?php echo e($rupees($phone['old'])); ?></small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Head to head</div>
            <h2 class="fw-bold">Popular comparisons</h2>
            <p class="text-muted mb-0">See how flagship rivals stack up on specs, price, and value.</p>
        </div>
        <a href="<?php echo e(route('compare')); ?>" class="btn btn-ghost rounded-pill">Open compare <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $comparisons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$left, $right]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-6">
                <article class="comparison-card">
                    <div class="comparison-main">
                        <?php $__currentLoopData = [$left, $right]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('mobiles')); ?>" class="compare-phone">
                                <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['model']); ?>">
                                <small><?php echo e($phone['brand']); ?></small>
                                <strong><?php echo e($phone['model']); ?></strong>
                                <span><?php echo e($rupees($phone['price'])); ?></span>
                            </a>
                            <?php if($index === 0): ?>
                                <div class="vs-badge">VS</div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <div class="comparison-specs">
                        <span><small>RAM</small><strong><?php echo e($left['ram']); ?>GB - <?php echo e($right['ram']); ?>GB</strong></span>
                        <span><small>Battery</small><strong><?php echo e($left['battery']); ?> - <?php echo e($right['battery']); ?></strong></span>
                        <span><small>Rating</small><strong><?php echo e($left['rating']); ?> - <?php echo e($right['rating']); ?></strong></span>
                    </div>
                    <a href="<?php echo e(route('compare')); ?>" class="btn btn-explora-outline rounded-pill w-100 mt-3">
                        <i class="bi bi-arrow-left-right"></i> Compare in detail
                    </a>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="spotlight-section text-white py-14">
    <div class="container-page">
        <div class="section-head">
            <div>
                <div class="section-eyebrow text-accent">Spotlight</div>
                <h2 class="fw-bold">Flagships worth every rupee</h2>
                <p class="text-white-70 mb-0">Hand-picked devices leading the charts on performance, imaging, and design.</p>
            </div>
            <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-light-outline rounded-pill">Explore all <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <?php $__currentLoopData = $showcase; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <a href="<?php echo e(route('mobiles')); ?>" class="spotlight-card">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['model']); ?>">
                        <span>
                            <small><?php echo e($phone['brand']); ?></small>
                            <strong><?php echo e($phone['model']); ?></strong>
                            <em><?php echo e($rupees($phone['price'])); ?></em>
                        </span>
                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Loved by shoppers</div>
            <h2 class="fw-bold">What people say</h2>
            <p class="text-muted mb-0">Real feedback from folks who found their phone with Explora.</p>
        </div>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $testimonial): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <article class="testimonial-card">
                    <i class="bi bi-quote"></i>
                    <p>"<?php echo e($testimonial['quote']); ?>"</p>
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo e($testimonial['avatar']); ?>" alt="<?php echo e($testimonial['name']); ?>">
                        <span>
                            <strong><?php echo e($testimonial['name']); ?></strong>
                            <small><?php echo e($testimonial['role']); ?></small>
                        </span>
                        <span class="ms-auto rating-stars">★★★★★</span>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">Coming soon</div>
            <h2 class="fw-bold">Upcoming mobiles</h2>
            <p class="text-muted mb-0">Devices launching in the next season.</p>
        </div>
        <a href="<?php echo e(route('upcoming')); ?>" class="btn btn-ghost rounded-pill">All upcoming <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $upcoming; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-6 col-md-3">
                <article class="catalog-card">
                    <a href="<?php echo e(route('mobiles')); ?>" class="catalog-image">
                        <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
                        <span class="badge-ui <?php echo e($phone['status'] === 'Upcoming' ? 'outline' : ''); ?>"><?php echo e($phone['status']); ?></span>
                    </a>
                    <div class="p-3">
                        <div class="text-xs text-muted"><?php echo e($phone['brand']); ?></div>
                        <a href="<?php echo e(route('mobiles')); ?>" class="catalog-title"><?php echo e($phone['model']); ?></a>
                        <div class="rating-line mt-1">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="bi bi-star-fill"></i>
                            <?php endfor; ?>
                            <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                        </div>
                        <div class="catalog-specs mt-2">
                            <span><?php echo e($phone['ram']); ?>GB / <?php echo e($phone['storage']); ?>GB</span>
                            <span><?php echo e($phone['battery']); ?> mAh</span>
                            <span><?php echo e($phone['display']); ?>"</span>
                            <span><?php echo e($phone['network']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                            <span>
                                <strong class="text-primary text-sm"><?php echo e($rupees($phone['price'])); ?></strong>
                                <small class="text-muted text-decoration-line-through d-block"><?php echo e($rupees($phone['old'])); ?></small>
                            </span>
                            <label class="compare-check">
                                <input type="checkbox">
                                <span>Compare</span>
                            </label>
                        </div>
                    </div>
                </article>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-12">
    <div class="section-head">
        <div>
            <div class="section-eyebrow">From the blog</div>
            <h2 class="fw-bold">Latest guides & reviews</h2>
        </div>
        <a href="<?php echo e(route('reviews')); ?>" class="btn btn-ghost rounded-pill">All articles <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $blog): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-md-4">
                <a href="<?php echo e(route('reviews')); ?>" class="blog-card">
                    <img src="<?php echo e($blog['cover']); ?>" alt="<?php echo e($blog['title']); ?>">
                    <span class="d-block p-4">
                        <span class="badge-ui secondary mb-2"><?php echo e($blog['category']); ?></span>
                        <strong class="blog-title"><?php echo e($blog['title']); ?></strong>
                        <span class="text-muted text-sm d-block mt-2"><?php echo e($blog['excerpt']); ?></span>
                        <small class="text-muted d-block mt-3"><?php echo e($blog['author']); ?> - <?php echo e(date('M j, Y', strtotime($blog['date']))); ?></small>
                    </span>
                </a>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<section class="container-page py-16">
    <div class="cta-card">
        <div class="row align-items-center g-5 position-relative">
            <div class="col-md-8">
                <div class="mini-kicker text-accent"><i class="bi bi-trophy"></i> Buying guide</div>
                <h2 class="fw-bold mt-3">Not sure which phone to buy?</h2>
                <p class="text-white-70 mt-3 mb-4">Answer a few quick questions and let Explora's AI match you to the perfect device based on your budget, use case, and preferences.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?php echo e(route('ai')); ?>" class="btn btn-accent btn-lg rounded-pill"><i class="bi bi-lightning-charge"></i> Get AI recommendation</a>
                    <a href="<?php echo e(route('compare')); ?>" class="btn btn-light-outline btn-lg rounded-pill"><i class="bi bi-arrow-left-right"></i> Start comparing</a>
                </div>
            </div>
            <div class="col-md-4 d-none d-md-flex justify-content-end">
                <div class="rocket-tile"><i class="bi bi-rocket-takeoff"></i></div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\pages\home.blade.php ENDPATH**/ ?>