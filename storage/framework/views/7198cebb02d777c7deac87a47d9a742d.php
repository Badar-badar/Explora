<?php $__env->startSection('content'); ?>
<?php
    $brandMeta = [
        'Apple' => ['description' => 'Premium ecosystem devices with industry-leading chips and cameras.', 'founded' => '1976, USA'],
        'Samsung' => ['description' => 'Global leader in Android flagships and displays.', 'founded' => '1938, South Korea'],
        'Xiaomi' => ['description' => 'Feature-packed devices with aggressive pricing.', 'founded' => '2010, China'],
        'Redmi' => ['description' => "Xiaomi's value-focused sub-brand.", 'founded' => '2013, China'],
        'Poco' => ['description' => 'Performance-first phones for enthusiasts.', 'founded' => '2018, China'],
        'Oppo' => ['description' => 'Design-led phones with fast charging.', 'founded' => '2004, China'],
        'Vivo' => ['description' => 'Camera and selfie-focused smartphones.', 'founded' => '2009, China'],
        'Realme' => ['description' => 'Youth-oriented phones with dashing specs.', 'founded' => '2018, China'],
        'OnePlus' => ['description' => 'Flagship-killer performance and clean OS.', 'founded' => '2013, China'],
        'Infinix' => ['description' => 'Affordable phones for emerging markets.', 'founded' => '2013, Hong Kong'],
        'Tecno' => ['description' => 'Innovative camera tech at accessible prices.', 'founded' => '2006, China'],
        'Motorola' => ['description' => 'Classic brand with clean Android experience.', 'founded' => '1928, USA'],
        'Google Pixel' => ['description' => 'Pure Android with computational photography.', 'founded' => '2016, USA'],
        'Honor' => ['description' => 'Bold designs with balanced performance.', 'founded' => '2013, China'],
        'Huawei' => ['description' => 'Innovative hardware and imaging systems.', 'founded' => '1987, China'],
        'Nothing' => ['description' => 'Transparent design and unique interfaces.', 'founded' => '2020, UK'],
    ];

    $brandNames = array_keys($brandMeta);
    $phoneImages = [
        'photo-1592750475338-74b7b21085ab', 'photo-1511707171634-5f897ff02aa9',
        'photo-1598327105666-5b89351aff97', 'photo-1567581935884-3349723552ca',
        'photo-1580910051074-3eb694886505', 'photo-1585060544812-6b45742d762f',
        'photo-1616348436168-de43ad0db179', 'photo-1533228876829-65c94e7b5025',
        'photo-1574944985070-8f3ebc6b79d2', 'photo-1546054454-aa26e2b734c7',
        'photo-1520923642038-b4259acecbd7', 'photo-1512428559087-560fa5ceab42',
        'photo-1601972602288-3be527b4f18d', 'photo-1550367363-ea12860cc124',
        'photo-1529653762956-b0a27278529c', 'photo-1556656793-08538906a9f8',
    ];

    $modelCounts = [4, 4, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3, 3];
    $statuses = ['Upcoming', 'Latest', 'Popular', 'Latest', 'Discontinued', 'Latest', 'Popular'];
    $brands = [];
    $imageIndex = 0;

    foreach ($brandNames as $index => $brand) {
        $devices = $modelCounts[$index] ?? 3;
        $ratings = [];
        $latest = 0;

        for ($i = 0; $i < $devices; $i++) {
            $status = $statuses[($imageIndex + $i) % count($statuses)];
            $latest += $status === 'Latest' ? 1 : 0;
            $ratings[] = 3.6 + ((($imageIndex + $i) * 13) % 15) / 10;
        }

        [$founded, $country] = array_pad(array_map('trim', explode(',', $brandMeta[$brand]['founded'], 2)), 2, 'Global');

        $brands[] = [
            'name' => $brand,
            'slug' => str($brand)->slug()->toString(),
            'devices' => $devices,
            'avgRating' => array_sum($ratings) / count($ratings),
            'latest' => $latest,
            'logo' => 'https://images.unsplash.com/' . $phoneImages[$index % count($phoneImages)] . '?auto=format&fit=crop&w=120&h=120&q=80',
            'founded' => $founded,
            'country' => $country,
            'description' => $brandMeta[$brand]['description'],
        ];

        $imageIndex += $devices;
    }
?>

<style>
    :root {
        --foreground: #09090b;
        --card: #ffffff;
        --card-foreground: #09090b;
        --muted-foreground: #71717a;
        --accent: #f4f4f5;
        --accent-foreground: #18181b;
        --border: #e4e4e7;
        --input: #e4e4e7;
        --ring: #18181b;
        --primary-foreground: #ffffff;
    }

    .bg-card { background-color: var(--card); }
    .text-card-foreground { color: var(--card-foreground); }
    .text-muted-foreground { color: var(--muted-foreground); }
    .text-foreground { color: var(--foreground); }
    .border-input { border-color: var(--input); }
    .ring-border { --tw-ring-color: var(--border); }
    .bg-muted\/50 { background-color: rgb(244 244 245 / 0.5); }
    .hover\:bg-muted\/30:hover { background-color: rgb(244 244 245 / 0.3); }
    .hover\:bg-accent:hover { background-color: var(--accent); }
    .hover\:text-accent-foreground:hover { color: var(--accent-foreground); }
    .shadow-card { box-shadow: 0 1px 2px rgb(15 23 42 / 0.05), 0 10px 30px -18px rgb(15 23 42 / 0.35); }
    .shadow-elevated { box-shadow: 0 16px 40px -24px rgb(15 23 42 / 0.45); }
    .focus-ring:focus-visible { outline: 0; box-shadow: 0 0 0 1px var(--ring); }
    .view-button[data-active="true"] { background: var(--admin-primary); color: var(--primary-foreground); box-shadow: 0 1px 2px rgb(15 23 42 / 0.15); }
    .view-button[data-active="false"]:hover { background: var(--accent); color: var(--accent-foreground); }
    .brand-grid-card .brand-actions { opacity: 0; }
    .brand-grid-card:hover .brand-actions,
    .brand-grid-card:focus-within .brand-actions { opacity: 1; }
</style>

<div class="min-w-0">
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight mb-1">Manage Brands</h1>
            <p class="text-sm text-muted-foreground mb-0"><span id="brand-count"><?php echo e(count($brands)); ?></span> of <?php echo e(count($brandNames)); ?> brands</p>
        </div>

        <div class="flex items-center gap-2">
            <div class="inline-flex rounded-lg border bg-white p-1">
                <button type="button" class="view-button inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors h-7 px-3" data-view-button="list" data-active="true" aria-label="List view">
                    <i data-lucide="list" class="h-3.5 w-3.5"></i>
                </button>
                <button type="button" class="view-button inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium cursor-pointer transition-colors h-7 px-3" data-view-button="grid" data-active="false" aria-label="Grid view">
                    <i data-lucide="layout-grid" class="h-3.5 w-3.5"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px] min-w-0">
        <div class="rounded-xl border bg-card text-card-foreground shadow-card p-4 min-w-0 overflow-hidden">
            <div class="relative mb-4 max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                <input type="text" id="brand-search" placeholder="Search brands..." class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
            </div>

            <div id="list-view" class="overflow-x-auto">
                <table class="w-full text-sm min-w-[620px]">
                    <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                        <tr>
                            <th class="p-3 font-medium">Brand</th>
                            <th class="p-3 font-medium">Country</th>
                            <th class="p-3 font-medium">Founded</th>
                            <th class="p-3 font-medium">Devices</th>
                            <th class="p-3 font-medium">Avg rating</th>
                            <th class="p-3 font-medium">Status</th>
                            <th class="p-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="brand-row border-t hover:bg-muted/30 transition" data-name="<?php echo e(strtolower($brand['name'])); ?>">
                                <td class="p-3">
                                    <div class="flex items-center gap-3">
                                        <img src="<?php echo e($brand['logo']); ?>" alt="<?php echo e($brand['name']); ?>" class="h-10 w-10 rounded-lg object-cover ring-1 ring-border">
                                        <div class="font-medium"><?php echo e($brand['name']); ?></div>
                                    </div>
                                </td>
                                <td class="p-3 text-muted-foreground"><?php echo e($brand['country']); ?></td>
                                <td class="p-3 text-muted-foreground"><?php echo e($brand['founded']); ?></td>
                                <td class="p-3 font-medium"><?php echo e($brand['devices']); ?></td>
                                <td class="p-3"><span class="inline-flex items-center gap-1"><i data-lucide="star" class="h-3.5 w-3.5 fill-amber-400 text-amber-400"></i><?php echo e(number_format($brand['avgRating'], 1)); ?></span></td>
                                <td class="p-3">
                                    <?php if($brand['latest'] > 0): ?>
                                        <span class="inline-flex items-center rounded-full bg-blue-100 px-2 py-0.5 text-xs font-medium text-blue-800">Latest</span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">Active</span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-3 text-right whitespace-nowrap">
                                    <a href="<?php echo e(route('admin.brands.edit', $brand['slug'])); ?>" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors" aria-label="Edit <?php echo e($brand['name']); ?>"><i data-lucide="pencil" class="h-3.5 w-3.5"></i></a>
                                    <button type="button" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors js-action" data-message="Deleted <?php echo e($brand['name']); ?>" aria-label="Delete <?php echo e($brand['name']); ?>"><i data-lucide="trash-2" class="h-3.5 w-3.5 text-rose-500"></i></button>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div id="grid-view" class="grid grid-cols-2 sm:grid-cols-3 gap-3 d-none">
                <?php $__currentLoopData = $brands; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $brand): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="brand-grid-card brand-row relative rounded-xl border p-4 hover:shadow-elevated hover:border-primary/30 transition bg-white" data-name="<?php echo e(strtolower($brand['name'])); ?>">
                        <img src="<?php echo e($brand['logo']); ?>" alt="<?php echo e($brand['name']); ?>" class="h-14 w-14 rounded-xl object-cover ring-1 ring-border">
                        <div class="mt-3 font-semibold"><?php echo e($brand['name']); ?></div>
                        <div class="text-xs text-muted-foreground"><?php echo e($brand['devices']); ?> devices &middot; * <?php echo e(number_format($brand['avgRating'], 1)); ?></div>
                        <div class="mt-2 text-xs text-muted-foreground line-clamp-2"><?php echo e($brand['description']); ?></div>
                        <div class="brand-actions mt-3 flex gap-1 transition">
                            <a href="<?php echo e(route('admin.brands.edit', $brand['slug'])); ?>" class="inline-flex h-7 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent" aria-label="Edit <?php echo e($brand['name']); ?>"><i data-lucide="pencil" class="h-3 w-3"></i></a>
                            <button type="button" class="inline-flex h-7 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent js-action" data-message="Deleted <?php echo e($brand['name']); ?>" aria-label="Delete <?php echo e($brand['name']); ?>"><i data-lucide="trash-2" class="h-3 w-3 text-rose-500"></i></button>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="rounded-xl border bg-card text-card-foreground shadow-card p-5 h-fit">
            <div id="brand-alert" class="alert alert-success py-2 px-3 text-sm d-none" role="alert"></div>
            <div class="font-semibold mb-3 flex items-center gap-2"><i data-lucide="plus" class="h-4 w-4 text-[var(--admin-primary)]"></i> Add Brand</div>

            <form id="brand-form" class="space-y-3">
                <input type="text" id="brand-name" placeholder="Brand name" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
                <div class="relative">
                    <i data-lucide="globe" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                    <input type="text" placeholder="Country of origin" class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
                </div>
                <div class="relative">
                    <i data-lucide="calendar" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                    <input type="text" placeholder="Founded (year)" class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
                </div>
                <input type="text" placeholder="Logo URL (optional)" class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
                <button type="submit" class="inline-flex h-9 w-full items-center justify-center gap-2 whitespace-nowrap rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition-colors text-white shadow disabled:pointer-events-none disabled:opacity-50" style="background: linear-gradient(90deg, var(--admin-primary), var(--admin-sidebar-active));"><i data-lucide="plus" class="h-4 w-4"></i> Add Brand</button>
            </form>

            <div class="mt-5 pt-5 border-t text-xs text-muted-foreground">
                <div class="font-semibold text-foreground mb-2">Quick tips</div>
                <ul class="space-y-1.5 list-disc pl-4 mb-0">
                    <li>Upload square logos for best fit.</li>
                    <li>Brands can be reassigned per device.</li>
                    <li>Deleting a brand keeps existing devices.</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    (() => {
        const search = document.getElementById('brand-search');
        const count = document.getElementById('brand-count');
        const listView = document.getElementById('list-view');
        const gridView = document.getElementById('grid-view');
        const buttons = document.querySelectorAll('[data-view-button]');
        const form = document.getElementById('brand-form');
        const nameInput = document.getElementById('brand-name');
        const alertBox = document.getElementById('brand-alert');

        function filterBrands() {
            const term = (search.value || '').toLowerCase();
            let visible = 0;
            const activeContainer = gridView.classList.contains('d-none') ? listView : gridView;

            activeContainer.querySelectorAll('.brand-row').forEach((row) => {
                const match = row.dataset.name.includes(term);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            (activeContainer === listView ? gridView : listView).querySelectorAll('.brand-row').forEach((row) => {
                row.style.display = row.dataset.name.includes(term) ? '' : 'none';
            });

            count.textContent = visible;
        }

        function setView(view) {
            listView.classList.toggle('d-none', view !== 'list');
            gridView.classList.toggle('d-none', view !== 'grid');
            buttons.forEach((button) => button.dataset.active = String(button.dataset.viewButton === view));
            filterBrands();
        }

        function showAlert(message, danger = false) {
            alertBox.textContent = message;
            alertBox.classList.toggle('alert-success', !danger);
            alertBox.classList.toggle('alert-danger', danger);
            alertBox.classList.remove('d-none');
            window.setTimeout(() => alertBox.classList.add('d-none'), 2200);
        }

        search.addEventListener('input', filterBrands);
        buttons.forEach((button) => button.addEventListener('click', () => setView(button.dataset.viewButton)));
        document.querySelectorAll('.js-action').forEach((button) => {
            button.addEventListener('click', () => showAlert(button.dataset.message, button.dataset.message.startsWith('Deleted')));
        });

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            const name = nameInput.value.trim();
            if (!name) {
                showAlert('Please enter a brand name.', true);
                return;
            }
            showAlert(`${name} added`);
            form.reset();
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\brands\index.blade.php ENDPATH**/ ?>