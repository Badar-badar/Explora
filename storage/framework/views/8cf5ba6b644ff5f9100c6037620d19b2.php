<?php
    $rupees = fn ($amount) => 'PKR ' . number_format($amount);
    $brandOrder = ['Apple', 'Samsung', 'Xiaomi', 'Redmi', 'Poco', 'Oppo', 'Vivo', 'Realme', 'OnePlus', 'Infinix', 'Tecno', 'Motorola', 'Google Pixel', 'Honor'];
    $brands = collect($brandOrder)->merge(collect($allPhones ?? $phones)->pluck('brand'))->unique()->values();
    $selectedBrands = $filters['brand'] ?? [];
    $selectedRam = array_map('intval', $filters['ram'] ?? []);
    $selectedStorage = array_map('intval', $filters['storage'] ?? []);
    $selectedNetwork = $filters['network'] ?? [];
    $selectedStatus = $filters['status'] ?? [];
    $selectedCategory = $filters['category'] ?? [];
    $selectedRefresh = array_map('intval', $filters['refresh'] ?? []);
    $selectedRating = array_map('floatval', $filters['rating'] ?? []);
    $selectedPrice = $filters['price'] ?? 500000;
    $selectedSort = $filters['sort'] ?? 'latest';
    $selectedSearch = $filters['search'] ?? '';
    $filterGroups = [
        ['id' => 'Network', 'name' => 'network', 'label' => 'Network', 'options' => ['4G', '5G'], 'selected' => $selectedNetwork],
        ['id' => 'Status', 'name' => 'status', 'label' => 'Launch', 'options' => ['Latest', 'Upcoming', 'Popular', 'Discontinued'], 'selected' => $selectedStatus],
        ['id' => 'Category', 'name' => 'category', 'label' => 'Category', 'options' => ['Gaming', 'Camera', 'Budget', 'Premium', 'Battery', 'Student', 'Business'], 'selected' => $selectedCategory],
        ['id' => 'Refresh', 'name' => 'refresh', 'label' => 'Refresh Rate', 'options' => [60, 90, 120, 144], 'selected' => $selectedRefresh],
        ['id' => 'Rating', 'name' => 'rating', 'label' => 'Rating', 'options' => [['Any', 0], ['3+', 3], ['3.5+', 3.5], ['4+', 4], ['4.5+', 4.5]], 'selected' => $selectedRating],
    ];
?>

<?php $__env->startSection('content'); ?>
<section class="container-page py-6 mobiles-page">
    <div class="catalog-toolbar">
        <div>
            <h1 class="text-2xl fw-semibold mb-1">All Mobiles</h1>
            <p class="text-sm text-muted mb-0"><?php echo e($phones->total()); ?> devices in the static Explora catalog</p>
        </div>
        <form class="d-flex align-items-center gap-2 flex-wrap" action="<?php echo e(route('mobiles')); ?>" method="get" data-sort-form>
            <?php if($selectedSearch !== ''): ?>
                <input type="hidden" name="search" value="<?php echo e($selectedSearch); ?>">
            <?php endif; ?>
            <?php $__currentLoopData = ($filters['brand'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="brand[]" value="<?php echo e($brand); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = ($filters['ram'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ram): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="ram[]" value="<?php echo e($ram); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             
            <?php $__currentLoopData = ($filters['storage'] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <input type="hidden" name="storage[]" value="<?php echo e($storage); ?>">
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php $__currentLoopData = ['network', 'status', 'category', 'refresh', 'rating']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterKey): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = ($filters[$filterKey] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filterValue): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="hidden" name="<?php echo e($filterKey); ?>[]" value="<?php echo e($filterValue); ?>">
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <input type="hidden" name="price" value="<?php echo e($filters['price'] ?? 500000); ?>">
            <button class="btn btn-explora-outline btn-sm rounded-pill d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterSheet">
                <i class="bi bi-sliders"></i> Filters
            </button>
            <select class="form-select form-select-sm catalog-select" name="sort" data-auto-submit>
                <option value="latest" <?php if(($filters['sort'] ?? 'latest') === 'latest'): echo 'selected'; endif; ?>>Latest</option>
                <option value="price_asc" <?php if(($filters['sort'] ?? '') === 'price_asc'): echo 'selected'; endif; ?>>Price: Low to High</option>
                <option value="price_desc" <?php if(($filters['sort'] ?? '') === 'price_desc'): echo 'selected'; endif; ?>>Price: High to Low</option>
                <option value="popularity" <?php if(($filters['sort'] ?? '') === 'popularity'): echo 'selected'; endif; ?>>Popularity</option>
                <option value="rating" <?php if(($filters['sort'] ?? '') === 'rating'): echo 'selected'; endif; ?>>Rating</option>
            </select>
            <div class="view-toggle">
                <button type="button" class="active" aria-label="Grid view"><i class="bi bi-grid-3x3-gap"></i></button>
                <button type="button" aria-label="List view"><i class="bi bi-list-ul"></i></button>
            </div>
        </form>
    </div>

    <div class="catalog-layout">
        <aside class="filter-sidebar d-none d-lg-block">
            <?php $filterId = 'desktop'; ?>
            <form class="filter-panel" action="<?php echo e(route('mobiles')); ?>" method="get" data-filter-form>
                <?php if($selectedSearch !== ''): ?>
                    <input type="hidden" name="search" value="<?php echo e($selectedSearch); ?>">
                <?php endif; ?>
                <input type="hidden" name="sort" value="<?php echo e($selectedSort); ?>">

                <div class="filter-panel-head">
                    <h2>Filters</h2>
                    <a href="<?php echo e(route('mobiles')); ?>" class="filter-reset">Reset</a>
                </div>

                <div class="accordion filter-accordion" id="mobileFilters<?php echo e($filterId); ?>">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterBrand<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterBrand<?php echo e($filterId); ?>">Brand</button>
                        </h3>
                        <div id="filterBrand<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-check-grid">
                                    <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label>
                                            <input type="checkbox" name="brand[]" value="<?php echo e($brand); ?>" <?php if(in_array($brand, $selectedBrands, true)): echo 'checked'; endif; ?> data-auto-submit>
                                            <span><?php echo e($brand); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterPrice<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterPrice<?php echo e($filterId); ?>">Price</button>
                        </h3>
                        <div id="filterPrice<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <input type="range" class="form-range filter-price-range" name="price" min="0" max="500000" value="<?php echo e($selectedPrice); ?>" step="5000" data-filter-price data-auto-submit-on-release>
                                <div class="filter-price-labels">
                                    <span>PKR 0</span>
                                    <span data-price-label>PKR <?php echo e(number_format($selectedPrice)); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterRam<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterRam<?php echo e($filterId); ?>">RAM</button>
                        </h3>
                        <div id="filterRam<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    <?php $__currentLoopData = [4, 6, 8, 12, 16]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ram): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="filter-pill">
                                            <input type="checkbox" name="ram[]" value="<?php echo e($ram); ?>" <?php if(in_array($ram, $selectedRam, true)): echo 'checked'; endif; ?> data-auto-submit>
                                            <span><?php echo e($ram); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterStorage<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterStorage<?php echo e($filterId); ?>">Storage</button>
                        </h3>
                        <div id="filterStorage<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    <?php $__currentLoopData = [64, 128, 256, 512, 1024]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <label class="filter-pill">
                                            <input type="checkbox" name="storage[]" value="<?php echo e($storage); ?>" <?php if(in_array($storage, $selectedStorage, true)): echo 'checked'; endif; ?> data-auto-submit>
                                            <span><?php echo e($storage); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php $__currentLoopData = $filterGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>"><?php echo e($group['label']); ?></button>
                            </h3>
                            <div id="filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                                <div class="accordion-body">
                                    <div class="filter-toggle-group">
                                        <?php $__currentLoopData = $group['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                [$label, $value] = is_array($option) ? $option : [$option, $option];
                                                $selectedValues = $group['selected'];
                                                $isSelected = in_array($value, $selectedValues, true) || in_array((string) $value, array_map('strval', $selectedValues), true);
                                            ?>
                                            <label class="filter-pill">
                                                <input type="checkbox" name="<?php echo e($group['name']); ?>[]" value="<?php echo e($value); ?>" <?php if($isSelected): echo 'checked'; endif; ?> data-auto-submit>
                                                <span><?php echo e($label); ?></span>
                                            </label>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </form>
        </aside>

        <div>
            <div class="row g-4">
                <?php $__empty_1 = true; $__currentLoopData = $phones; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $phone): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="col-6 col-md-4">
                        <article class="catalog-card mobile-react-card">
                            <a href="<?php echo e(route('mobiles.show', $phone['slug'])); ?>" class="catalog-image">
                                <img src="<?php echo e($phone['image']); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
                                <span class="badge-ui <?php echo e($phone['status'] === 'Upcoming' ? 'outline' : ''); ?>"><?php echo e($phone['status']); ?></span>
                            </a>
                            <div class="p-4">
                                <div class="text-xs text-muted"><?php echo e($phone['brand']); ?></div>
                                <a href="<?php echo e(route('mobiles.show', $phone['slug'])); ?>" class="catalog-title"><?php echo e($phone['model']); ?></a>
                                <div class="rating-line mt-1">
                                    <?php for($i = 1; $i <= 5; $i++): ?>
                                        <i class="bi bi-star-fill"></i>
                                    <?php endfor; ?>
                                    <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                                </div>
                                <div class="catalog-specs mt-2">
                                    <span><?php echo e($phone['ram']); ?>GB / <?php echo e($phone['storage']); ?>GB</span>
                                    <span><?php echo e($phone['battery']); ?> mAh</span>
                                    <span><?php echo e(number_format($phone['displaySize'], 1)); ?>"</span>
                                    <span><?php echo e($phone['network']); ?></span>
                                </div>
                                <div class="d-flex justify-content-between align-items-end mt-3 gap-2">
                                    <span>
                                        <strong class="text-primary text-sm"><?php echo e($rupees($phone['price'])); ?></strong>
                                        <small class="text-muted text-decoration-line-through d-block"><?php echo e($rupees($phone['oldPrice'])); ?></small>
                                    </span>
                                    <label class="compare-check">
                                        <input
                                            type="checkbox"
                                            value="<?php echo e($phone['slug']); ?>"
                                            data-compare-toggle
                                            data-slug="<?php echo e($phone['slug']); ?>"
                                            data-name="<?php echo e($phone['model']); ?>"
                                            data-brand="<?php echo e($phone['brand']); ?>"
                                            data-image="<?php echo e($phone['image']); ?>"
                                        >
                                        <span>Compare</span>
                                    </label>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-12">
                        <div class="empty-state p-5 text-center">
                            <h2 class="h5 fw-semibold mb-2">No mobiles found</h2>
                            <p class="text-muted mb-3">Try a wider price range or clear a filter.</p>
                            <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-explora rounded-pill">Reset filters</a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <?php if($phones->hasPages()): ?>
            <nav class="pagination-wrap mt-8" aria-label="pagination">
                <ul class="pagination-list">
                    <li>
                        <a href="<?php echo e($phones->previousPageUrl() ?? '#'); ?>" class="page-link-ui wide <?php echo e($phones->onFirstPage() ? 'disabled' : ''); ?>" aria-label="Previous page">
                            <i class="bi bi-chevron-left"></i><span>Previous</span>
                        </a>
                    </li>
                    <?php $__currentLoopData = $phones->getUrlRange(1, $phones->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li>
                            <a href="<?php echo e($url); ?>" class="page-link-ui <?php echo e($phones->currentPage() === $page ? 'active' : ''); ?>" aria-label="Page <?php echo e($page); ?>"><?php echo e($page); ?></a>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <li>
                        <a href="<?php echo e($phones->nextPageUrl() ?? '#'); ?>" class="page-link-ui wide <?php echo e($phones->hasMorePages() ? '' : 'disabled'); ?>" aria-label="Next page">
                            <span>Next</span><i class="bi bi-chevron-right"></i>
                        </a>
                    </li>
                </ul>
            </nav>
            <?php endif; ?>
        </div>
    </div>
</section>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterSheet">
    <div class="offcanvas-header">
        <h2 class="h6 mb-0">Filters</h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <?php $filterId = 'mobile'; ?>
        <form class="filter-panel" action="<?php echo e(route('mobiles')); ?>" method="get" data-filter-form>
            <?php if($selectedSearch !== ''): ?>
                <input type="hidden" name="search" value="<?php echo e($selectedSearch); ?>">
            <?php endif; ?>
            <input type="hidden" name="sort" value="<?php echo e($selectedSort); ?>">

            <div class="filter-panel-head">
                <h2>Filters</h2>
                <a href="<?php echo e(route('mobiles')); ?>" class="filter-reset">Reset</a>
            </div>

            <div class="accordion filter-accordion" id="mobileFilters<?php echo e($filterId); ?>">
                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterBrand<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterBrand<?php echo e($filterId); ?>">Brand</button>
                    </h3>
                    <div id="filterBrand<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-check-grid">
                                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label>
                                        <input type="checkbox" name="brand[]" value="<?php echo e($brand); ?>" <?php if(in_array($brand, $selectedBrands, true)): echo 'checked'; endif; ?> data-auto-submit>
                                        <span><?php echo e($brand); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterPrice<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterPrice<?php echo e($filterId); ?>">Price</button>
                    </h3>
                    <div id="filterPrice<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <input type="range" class="form-range filter-price-range" name="price" min="0" max="500000" value="<?php echo e($selectedPrice); ?>" step="5000" data-filter-price data-auto-submit-on-release>
                            <div class="filter-price-labels">
                                <span>PKR 0</span>
                                <span data-price-label>PKR <?php echo e(number_format($selectedPrice)); ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterRam<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterRam<?php echo e($filterId); ?>">RAM</button>
                    </h3>
                    <div id="filterRam<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-toggle-group">
                                <?php $__currentLoopData = [4, 6, 8, 12, 16]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ram): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="filter-pill">
                                        <input type="checkbox" name="ram[]" value="<?php echo e($ram); ?>" <?php if(in_array($ram, $selectedRam, true)): echo 'checked'; endif; ?> data-auto-submit>
                                        <span><?php echo e($ram); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h3 class="accordion-header">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filterStorage<?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filterStorage<?php echo e($filterId); ?>">Storage</button>
                    </h3>
                    <div id="filterStorage<?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                        <div class="accordion-body">
                            <div class="filter-toggle-group">
                                <?php $__currentLoopData = [64, 128, 256, 512, 1024]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $storage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <label class="filter-pill">
                                        <input type="checkbox" name="storage[]" value="<?php echo e($storage); ?>" <?php if(in_array($storage, $selectedStorage, true)): echo 'checked'; endif; ?> data-auto-submit>
                                        <span><?php echo e($storage); ?></span>
                                    </label>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <?php $__currentLoopData = $filterGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>" aria-expanded="true" aria-controls="filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>"><?php echo e($group['label']); ?></button>
                        </h3>
                        <div id="filter<?php echo e($group['id']); ?><?php echo e($filterId); ?>" class="accordion-collapse collapse show">
                            <div class="accordion-body">
                                <div class="filter-toggle-group">
                                    <?php $__currentLoopData = $group['options']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $option): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            [$label, $value] = is_array($option) ? $option : [$option, $option];
                                            $selectedValues = $group['selected'];
                                            $isSelected = in_array($value, $selectedValues, true) || in_array((string) $value, array_map('strval', $selectedValues), true);
                                        ?>
                                        <label class="filter-pill">
                                            <input type="checkbox" name="<?php echo e($group['name']); ?>[]" value="<?php echo e($value); ?>" <?php if($isSelected): echo 'checked'; endif; ?> data-auto-submit>
                                            <span><?php echo e($label); ?></span>
                                        </label>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/mobiles.blade.php ENDPATH**/ ?>