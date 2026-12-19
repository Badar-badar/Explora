<?php
    $rupees = fn ($amount) => 'PKR ' . number_format($amount);
    $keySpecs = [
        ['bi-cpu', 'Processor', $phone['processor']],
        ['bi-device-hdd', 'RAM / Storage', "{$phone['ram']}GB / {$phone['storage']}GB"],
        ['bi-battery-full', 'Battery', "{$phone['battery']} mAh"],
        ['bi-camera', 'Camera', $phone['rearCamera']],
        ['bi-phone', 'Display', number_format($phone['displaySize'], 1) . '" ' . $phone['displayType']],
        ['bi-lightning-charge', 'Charging', "{$phone['charging']}W"],
    ];
    $specRows = [
        ['Brand', $phone['brand']], ['Model', $phone['model']], ['Release', $phone['releaseDate']],
        ['OS', $phone['os']], ['Processor', $phone['processor']], ['GPU', $phone['gpu']],
        ['Display', number_format($phone['displaySize'], 1) . '" ' . $phone['displayType'] . ', ' . $phone['refreshRate'] . 'Hz'],
        ['Resolution', $phone['resolution']], ['RAM', "{$phone['ram']}GB"], ['Storage', "{$phone['storage']}GB"],
        ['Rear Camera', $phone['rearCamera']], ['Front Camera', $phone['frontCamera']],
        ['Battery', "{$phone['battery']} mAh"], ['Charging', "{$phone['charging']}W"],
        ['Network', $phone['network']], ['SIM', $phone['simType']], ['Build', $phone['build']],
        ['Weight', "{$phone['weight']}g"], ['Colors', implode(', ', $phone['colors'])], ['Warranty', $phone['warranty']],
    ];
?>

<?php $__env->startSection('content'); ?>
<section class="container-page py-6 mobile-detail-page">
    <div class="breadcrumb-line">
        <a href="<?php echo e(route('home')); ?>">Home</a> /
        <a href="<?php echo e(route('mobiles')); ?>">Mobiles</a> /
        <span><?php echo e($phone['brand']); ?></span> /
        <strong><?php echo e($phone['model']); ?></strong>
    </div>

    <div class="detail-layout">
        <div>
            <div class="detail-gallery-main">
                <img src="<?php echo e($phone['gallery'][0]); ?>" alt="<?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?>">
            </div>
            <div class="detail-thumbs">
                <?php $__currentLoopData = $phone['gallery']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <button class="<?php echo e($index === 0 ? 'active' : ''); ?>" type="button">
                        <img src="<?php echo e($image); ?>" alt="">
                    </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge-ui secondary"><?php echo e($phone['brand']); ?></span>
                <span class="badge-ui"><?php echo e($phone['status']); ?></span>
                <?php $__currentLoopData = $phone['tags']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="badge-ui outline"><?php echo e($tag); ?></span>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <h1 class="detail-title"><?php echo e($phone['brand']); ?> <?php echo e($phone['model']); ?></h1>
            <div class="d-flex align-items-center gap-3 mt-2">
                <div class="rating-line">
                    <?php for($i = 1; $i <= 5; $i++): ?>
                        <i class="bi bi-star-fill"></i>
                    <?php endfor; ?>
                    <small><?php echo e(number_format($phone['rating'], 1)); ?></small>
                </div>
                <span class="text-xs text-muted">Popularity <?php echo e($phone['popularity']); ?>%</span>
            </div>

            <div class="detail-price-row">
                <div class="detail-price"><?php echo e($rupees($phone['price'])); ?></div>
                <div class="text-sm text-muted text-decoration-line-through"><?php echo e($rupees($phone['oldPrice'])); ?></div>
            </div>

            <div class="d-flex gap-2 flex-wrap mt-4">
                <a href="<?php echo e(route('compare')); ?>?phones[]=<?php echo e(urlencode($phone['slug'])); ?>" class="btn btn-explora rounded-pill">
                    <i class="bi bi-arrow-left-right"></i> Add to compare
                </a>
                <a href="<?php echo e(route('ai')); ?>" class="btn btn-explora-outline rounded-pill"><i class="bi bi-stars"></i> Ask AI</a>
            </div>

            <div class="key-spec-grid mt-5">
                <?php $__currentLoopData = $keySpecs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$icon, $label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="key-spec-card">
                        <div><i class="bi <?php echo e($icon); ?>"></i><?php echo e($label); ?></div>
                        <strong><?php echo e($value); ?></strong>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <article class="ai-summary-card mt-5">
                <div class="fw-semibold"><i class="bi bi-stars text-primary"></i> AI Summary</div>
                <p><?php echo e($phone['aiSummary']); ?></p>
            </article>
        </div>
    </div>

    <div class="mt-10">
        <ul class="nav tabs-list" id="mobileDetailTabs" role="tablist">
            <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#specs" type="button">Full Specifications</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#proscons" type="button">Pros & Cons</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#price" type="button">Price History</button></li>
            <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#reviews" type="button">Reviews</button></li>
        </ul>

        <div class="tab-content mt-4">
            <div class="tab-pane fade show active" id="specs">
                <div class="spec-table-wrap">
                    <table class="table mb-0 align-middle">
                        <tbody>
                            <?php $__currentLoopData = array_merge($specRows, collect($phone['specs'])->map(fn ($value, $key) => [$key, $value])->values()->all()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $value]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <th><?php echo e($label); ?></th>
                                    <td><?php echo e($value); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-pane fade" id="proscons">
                <div class="row g-4">
                    <div class="col-md-6">
                        <article class="pros-card">
                            <h2><i class="bi bi-hand-thumbs-up"></i> Pros</h2>
                            <ul>
                                <?php $__currentLoopData = $phone['pros']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </article>
                    </div>
                    <div class="col-md-6">
                        <article class="pros-card cons">
                            <h2><i class="bi bi-hand-thumbs-down"></i> Cons</h2>
                            <ul>
                                <?php $__currentLoopData = $phone['cons']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($item); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </article>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="price">
                <div class="empty-state">
                    Price history tracking coming soon. Current price <?php echo e($rupees($phone['price'])); ?>.
                </div>
            </div>

            <div class="tab-pane fade" id="reviews">
                <div class="comments-section">
                    <h2>User Reviews (3)</h2>
                    <article class="review-form-card">
                        <input class="form-control" placeholder="Your name">
                        <div class="rating-line my-3">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <button type="button"><i class="bi bi-star-fill"></i></button>
                            <?php endfor; ?>
                        </div>
                        <textarea class="form-control" rows="4" placeholder="Share your experience..."></textarea>
                        <button class="btn btn-explora mt-3" type="button">Post Review</button>
                    </article>

                    <?php $__currentLoopData = [['Ali', 5, 'Fantastic device, love the display and camera.', '2025-10-11'], ['Sara', 4, 'Battery lasts a full day. Would recommend.', '2025-09-28'], ['Bilal', 4, 'Fast and smooth. Fingerprint could be faster.', '2025-09-15']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$name, $stars, $text, $date]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <article class="comment-card">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold"><?php echo e($name); ?></div>
                                    <div class="rating-line">
                                        <?php for($i = 1; $i <= $stars; $i++): ?>
                                            <i class="bi bi-star-fill"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <span class="text-xs text-muted"><?php echo e($date); ?></span>
                            </div>
                            <p><?php echo e($text); ?></p>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>

    <section class="mt-12">
        <h2 class="h4 fw-semibold mb-4">Similar mobiles</h2>
        <div class="row g-4">
            <?php $__currentLoopData = $similar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-6 col-md-3">
                    <article class="catalog-card">
                        <a href="<?php echo e(route('mobiles.show', $item['slug'])); ?>" class="catalog-image">
                            <img src="<?php echo e($item['image']); ?>" alt="<?php echo e($item['brand']); ?> <?php echo e($item['model']); ?>">
                            <span class="badge-ui"><?php echo e($item['status']); ?></span>
                        </a>
                        <div class="p-3">
                            <div class="text-xs text-muted"><?php echo e($item['brand']); ?></div>
                            <a href="<?php echo e(route('mobiles.show', $item['slug'])); ?>" class="catalog-title"><?php echo e($item['model']); ?></a>
                            <strong class="text-primary text-sm d-block mt-2"><?php echo e($rupees($item['price'])); ?></strong>
                        </div>
                    </article>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\pages\mobile-detail.blade.php ENDPATH**/ ?>