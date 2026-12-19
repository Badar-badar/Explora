<?php $__env->startSection('content'); ?>
<?php
    $catalog = collect($catalog ?? []);
    $selectedSlugs = collect((array) request()->query('phones', []))
        ->filter()
        ->unique()
        ->take(4)
        ->values();
    $mobiles = $catalog
        ->filter(fn ($mobile) => $selectedSlugs->contains($mobile['slug']))
        ->sortBy(fn ($mobile) => $selectedSlugs->search($mobile['slug']))
        ->map(fn ($mobile) => $mobile + [
            'display' => number_format($mobile['displaySize'], 1) . '" ' . $mobile['displayType'],
        ])
        ->values();
    $availableMobiles = $catalog
        ->reject(fn ($mobile) => $selectedSlugs->contains($mobile['slug']))
        ->values();
    $maxReached = $selectedSlugs->count() >= 4;
    $selectedForClient = $mobiles
        ->map(fn ($mobile) => [
            'slug' => $mobile['slug'],
            'name' => $mobile['model'],
            'brand' => $mobile['brand'],
            'image' => $mobile['image'],
        ])
        ->values();

    $formatPrice = fn ($n) => 'PKR ' . number_format($n);
    $bestLow = fn ($key) => collect($mobiles)->sortBy($key)->first();
    $bestCamera = collect($mobiles)->sortByDesc(fn ($mobile) => (int) $mobile['rearCamera'])->first();
    $bestBattery = collect($mobiles)->sortByDesc(fn ($mobile) => $mobile['battery'] + ($mobile['charging'] * 20))->first();
    $bestPerformance = collect($mobiles)->sortByDesc(fn ($mobile) => ($mobile['ram'] * 10) + ($mobile['rating'] * 5))->first();

    $winners = [
        'gaming' => collect($mobiles)->sortByDesc(fn ($mobile) => ($mobile['refreshRate'] * 0.4) + ($mobile['ram'] * 5))->first(),
        'camera' => $bestCamera,
        'battery' => $bestBattery,
        'budget' => $bestLow('price'),
        'performance' => $bestPerformance,
    ];

    $rows = [
        ['label' => 'Price', 'key' => 'price', 'better' => 'low', 'format' => 'price'],
        ['label' => 'Rating', 'key' => 'rating', 'better' => 'high'],
        ['label' => 'Processor', 'key' => 'processor'],
        ['label' => 'RAM', 'key' => 'ram', 'better' => 'high', 'suffix' => 'GB'],
        ['label' => 'Storage', 'key' => 'storage', 'better' => 'high', 'suffix' => 'GB'],
        ['label' => 'Display', 'key' => 'display'],
        ['label' => 'Refresh Rate', 'key' => 'refreshRate', 'better' => 'high', 'suffix' => 'Hz'],
        ['label' => 'Rear Camera', 'key' => 'rearCamera'],
        ['label' => 'Front Camera', 'key' => 'frontCamera'],
        ['label' => 'Battery', 'key' => 'battery', 'better' => 'high', 'suffix' => 'mAh'],
        ['label' => 'Charging', 'key' => 'charging', 'better' => 'high', 'suffix' => 'W'],
        ['label' => 'Network', 'key' => 'network'],
        ['label' => 'Weight', 'key' => 'weight', 'better' => 'low', 'suffix' => 'g'],
        ['label' => 'OS', 'key' => 'os'],
    ];

    $bestValueFor = function ($row) use ($mobiles) {
        if (!isset($row['better'])) {
            return null;
        }

        $values = collect($mobiles)->pluck($row['key']);

        return $row['better'] === 'low' ? $values->min() : $values->max();
    };

    $compareUrl = function ($slugs) {
        $query = collect($slugs)->values()->map(fn ($slug) => 'phones[]=' . urlencode($slug))->implode('&');

        return route('compare') . ($query ? '?' . $query : '?phones=');
    };
?>

<style>
    .compare-shell {
        --compare-surface: #fff;
        --compare-muted-surface: rgba(242, 240, 247, 0.52);
        --compare-border: rgba(34, 30, 55, 0.12);
        --compare-success: #0d8f66;
    }

    .compare-card-static {
        overflow: hidden;
        border: 1px solid var(--compare-border);
        border-radius: 0.75rem;
        background: var(--compare-surface);
        box-shadow: var(--shadow-soft);
    }

    .compare-table-static {
        min-width: 760px;
        color: var(--foreground);
        font-size: 0.875rem;
    }

    .compare-table-static th,
    .compare-table-static td {
        padding: 0.82rem 0.95rem;
        vertical-align: middle;
    }

    .compare-table-static thead th {
        border-bottom: 1px solid var(--compare-border);
        color: var(--foreground);
        font-weight: 600;
    }

    .compare-table-static tbody tr:nth-child(even) {
        background: var(--compare-muted-surface);
    }

    .compare-spec-head,
    .compare-spec-label {
        width: 10rem;
        background: #faf9fd;
        color: var(--muted) !important;
        font-weight: 600;
    }

    .compare-phone-thumb {
        width: 3.5rem;
        height: 4rem;
        border-radius: 0.45rem;
        object-fit: cover;
        background: var(--muted-bg);
    }

    .compare-remove {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        border: 0;
        background: transparent;
        color: var(--muted);
        font-size: 0.75rem;
        padding: 0.25rem 0 0;
    }

    .compare-remove:hover {
        color: #d43f55;
    }

    .compare-add-select {
        min-width: 12.5rem;
        height: 2.25rem;
        border-color: var(--compare-border);
        border-radius: 0.45rem;
        color: var(--muted);
        font-size: 0.875rem;
        box-shadow: 0 4px 14px -12px rgba(25, 20, 45, 0.35);
    }

    .best-cell {
        color: var(--compare-success) !important;
        font-weight: 700;
    }

    .best-badge-static {
        display: inline-flex;
        align-items: center;
        border: 1px solid rgba(13, 143, 102, 0.3);
        border-radius: 0.45rem;
        color: var(--compare-success);
        font-size: 0.72rem;
        font-weight: 700;
        line-height: 1;
        margin-left: 0.5rem;
        padding: 0.22rem 0.45rem;
    }

    .ai-verdict-card {
        border: 1px solid rgba(109, 74, 255, 0.2);
        border-radius: 0.75rem;
        background: rgba(238, 233, 255, 0.48);
        box-shadow: var(--shadow-soft);
        padding: 1.25rem;
    }

    .winner-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 0.75rem;
    }

    .winner-card {
        border: 1px solid var(--compare-border);
        border-radius: 0.75rem;
        background: #fff;
        box-shadow: var(--shadow-soft);
        padding: 1rem;
    }

    .winner-kicker {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        color: var(--muted);
        font-size: 0.75rem;
        text-transform: capitalize;
    }

    @media (max-width: 991.98px) {
        .winner-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .winner-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="compare-shell container-page py-12" data-compare-current='<?php echo json_encode($selectedForClient, 15, 512) ?>'>
    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Comparison</h1>
            <p class="text-sm text-muted mb-0">Comparing <?php echo e($mobiles->count()); ?> devices</p>
        </div>
        <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-explora rounded-pill d-inline-flex align-items-center gap-2">
            <i class="bi bi-phone"></i>
            Browse Mobiles
        </a>
    </div>

    <?php if($mobiles->isEmpty()): ?>
        <div class="empty-state compare-empty-state mt-4">
            <h2 class="h3 fw-semibold mb-3">Compare Mobiles</h2>
            <p class="text-muted fs-5 mb-4">Add up to 4 mobiles from the listing pages to compare them side-by-side.</p>
            <a href="<?php echo e(route('mobiles')); ?>" class="btn btn-explora rounded-pill d-inline-flex align-items-center gap-2">
                Browse Mobiles
            </a>
        </div>
    <?php else: ?>
        <div class="compare-card-static table-responsive mt-4">
            <table class="compare-table-static table mb-0">
                <thead>
                    <tr>
                        <th class="compare-spec-head">Specification</th>
                        <?php $__currentLoopData = $mobiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <th class="min-w-[180px]">
                                <div class="d-flex align-items-start gap-3">
                                    <img src="<?php echo e($mobile['image']); ?>" alt="<?php echo e($mobile['brand']); ?> <?php echo e($mobile['model']); ?>" class="compare-phone-thumb">
                                    <div class="min-w-0">
                                        <div class="text-xs text-muted"><?php echo e($mobile['brand']); ?></div>
                                        <a href="<?php echo e(route('mobiles.show', ['slug' => $mobile['slug']])); ?>" class="fw-semibold d-block text-truncate hover:text-primary">
                                            <?php echo e($mobile['model']); ?>

                                        </a>
                                        <a href="<?php echo e($compareUrl($selectedSlugs->reject(fn ($selectedSlug) => $selectedSlug === $mobile['slug']))); ?>" class="compare-remove">
                                            <i class="bi bi-x-lg"></i>
                                            Remove
                                        </a>
                                    </div>
                                </div>
                            </th>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <th class="align-top">
                            <form action="<?php echo e(route('compare')); ?>" method="get" class="position-relative">
                                <?php $__currentLoopData = $selectedSlugs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $selectedSlug): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <input type="hidden" name="phones[]" value="<?php echo e($selectedSlug); ?>">
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <i class="bi bi-plus position-absolute top-50 translate-middle-y ms-2 text-muted"></i>
                                <select class="form-select compare-add-select ps-4" name="phones[]" aria-label="Add mobile" data-auto-submit <?php if($maxReached): echo 'disabled'; endif; ?>>
                                    <option value="" selected><?php echo e($maxReached ? 'Maximum 4 selected' : 'Add mobile'); ?></option>
                                    <?php if (! ($maxReached)): ?>
                                        <?php $__currentLoopData = $availableMobiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <option value="<?php echo e($mobile['slug']); ?>"><?php echo e($mobile['brand']); ?> <?php echo e($mobile['model']); ?></option>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    <?php endif; ?>
                                </select>
                            </form>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $bestValue = $bestValueFor($row);
                        ?>
                        <tr>
                            <td class="compare-spec-label"><?php echo e($row['label']); ?></td>
                            <?php $__currentLoopData = $mobiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $value = $mobile[$row['key']];
                                    $isBest = !is_null($bestValue) && $value === $bestValue;
                                    $display = ($row['format'] ?? null) === 'price'
                                        ? $formatPrice($value)
                                        : $value . ($row['suffix'] ?? '');
                                ?>
                                <td class="<?php echo e($isBest ? 'best-cell' : ''); ?>">
                                    <?php echo e($display); ?>

                                    <?php if($isBest): ?>
                                        <span class="best-badge-static">Best</span>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <td></td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        <div class="ai-verdict-card mt-4">
            <div class="d-flex align-items-center gap-2 fw-semibold">
                <i class="bi bi-stars text-primary"></i>
                AI Verdict
            </div>
            <p class="mt-2 mb-0 text-sm text-muted">
                Based on specs,
                <strong class="text-dark"><?php echo e($winners['performance']['brand']); ?> <?php echo e($winners['performance']['model']); ?></strong>
                stands out overall. It combines strong RAM and rating for balanced performance across daily use.
            </p>
        </div>

        <div class="winner-grid mt-3">
            <?php $__currentLoopData = $winners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category => $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="winner-card">
                    <div class="winner-kicker">
                        <i class="bi bi-trophy"></i>
                        Best for <?php echo e($category); ?>

                    </div>
                    <div class="mt-1 fw-semibold text-sm"><?php echo e($mobile['brand']); ?> <?php echo e($mobile['model']); ?></div>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/compare.blade.php ENDPATH**/ ?>