<?php
    // Brands list
    $brandsList = [
        "Apple","Samsung","Xiaomi","Redmi","Poco","Oppo","Vivo","Realme",
        "OnePlus","Infinix","Tecno","Motorola","Google Pixel","Honor","Huawei","Nothing",
    ];

    $processors = [
        "Apple A17 Pro","Apple A16 Bionic","Snapdragon 8 Gen 3","Snapdragon 8 Gen 2",
        "Snapdragon 7 Gen 3","Snapdragon 695","Dimensity 9300","Dimensity 8300",
        "Dimensity 7200","Exynos 2400","Tensor G3","Kirin 9000S","Unisoc T616",
    ];

    $gpus = ["Apple GPU","Adreno 750","Adreno 740","Adreno 710","Mali-G720","Mali-G610","Xclipse 940","Immortalis-G715"];
    
    $osList = [
        "iOS 17","Android 14, One UI 6","Android 14, MIUI 15","Android 14, HyperOS","Android 14, ColorOS 14",
        "Android 14, Funtouch 14","Android 14, Realme UI 5","OxygenOS 14","Android 14, XOS 14","Android 14, HiOS 14",
        "Android 14 Pixel","Android 14, MagicOS 8","HarmonyOS 4","Nothing OS 2.5"
    ];

    $displays = ["LTPO Super Retina XDR OLED","Dynamic AMOLED 2X","AMOLED","LTPO AMOLED","Super AMOLED","IPS LCD","POLED"];
    
    $rearCams = [
        "48MP + 12MP + 12MP","50MP + 12MP + 10MP","200MP + 12MP + 10MP","108MP + 8MP + 2MP",
        "50MP + 50MP + 12MP","64MP + 8MP + 2MP","50MP + 8MP","13MP + 2MP","50MP + 48MP + 12MP",
    ];

    $frontCams = ["12MP TrueDepth","32MP","16MP","10MP","44MP","8MP"];
    
    $builds = ["Titanium frame, Ceramic back","Aluminum frame, Glass back","Plastic frame, Glass back","Plastic body","Aluminum frame, Vegan leather"];
    
    $colorsPool = [
        ["Black","Silver","Gold","Blue"],
        ["Phantom Black","Cream","Green","Lavender"],
        ["Midnight","Starlight","Pink"],
        ["Graphite","Obsidian","Bay"]
    ];

    $categoryPool = ["Gaming","Camera","Budget","Premium","Battery","Student","Business"];

    $modelNames = [
        "Apple" => ["iPhone 15 Pro Max","iPhone 15 Pro","iPhone 15","iPhone 14"],
        "Samsung" => ["Galaxy S24 Ultra","Galaxy S24+","Galaxy A55","Galaxy Z Flip5"],
        "Xiaomi" => ["14 Pro","14","13T Pro"],
        "Redmi" => ["Note 13 Pro+","Note 13","12C"],
        "Poco" => ["X6 Pro","F6","M6 Pro"],
        "Oppo" => ["Find X7 Ultra","Reno 11 Pro","A79"],
        "Vivo" => ["X100 Pro","V30 Pro","Y100"],
        "Realme" => ["GT 5 Pro","12 Pro+","Narzo 70"],
        "OnePlus" => ["12","Nord 3","Open"],
        "Infinix" => ["Zero 30 5G","Note 40 Pro","Hot 40"],
        "Tecno" => ["Phantom V Flip","Camon 30","Spark 20"],
        "Motorola" => ["Edge 50 Ultra","Razr 50","G84"],
        "Google Pixel" => ["Pixel 8 Pro","Pixel 8","Pixel 7a"],
        "Honor" => ["Magic 6 Pro","90 Pro","X9b"],
        "Huawei" => ["Pura 70 Ultra","Mate 60 Pro","Nova 12"],
        "Nothing" => ["Phone (2)","Phone (2a)","Phone (1)"],
    ];

    $phoneImages = [
        "photo-1592750475338-74b7b21085ab",
        "photo-1511707171634-5f897ff02aa9",
        "photo-1598327105666-5b89351aff97",
        "photo-1567581935884-3349723552ca",
        "photo-1580910051074-3eb694886505",
        "photo-1585060544812-6b45742d762f",
        "photo-1616348436168-de43ad0db179",
        "photo-1533228876829-65c94e7b5025",
        "photo-1574944985070-8f3ebc6b79d2",
        "photo-1546054454-aa26e2b734c7",
        "photo-1520923642038-b4259acecbd7",
        "photo-1512428559087-560fa5ceab42",
        "photo-1601972602288-3be527b4f18d",
        "photo-1550367363-ea12860cc124",
        "photo-1529653762956-b0a27278529c",
        "photo-1556656793-08538906a9f8",
        "photo-1565849904461-04a58ad377e0",
        "photo-1591337676887-a217a6970a8a",
        "photo-1531104985437-903f0ea5ee38",
        "photo-1585060544812-6b45742d762f",
    ];

    $pick = function($arr, $i) {
        return $arr[$i % count($arr)];
    };

    $pickTags = function($i) use ($pick, $categoryPool) {
        $tags = [];
        $tags[] = $pick($categoryPool, $i);
        $tags[] = $pick($categoryPool, $i + 2);
        return array_unique($tags);
    };

    $phoneImg = function($i, $w = 600, $h = 800) use ($phoneImages) {
        return "https://images.unsplash.com/" . $phoneImages[$i % count($phoneImages)] . "?auto=format&fit=crop&w=" . $w . "&h=" . $h . "&q=80";
    };

    $slugify = function($s) {
        $s = strtolower($s);
        $s = preg_replace('/[^a-z0-9]+/i', '-', $s);
        return trim($s, '-');
    };

    $mobiles = [];
    $idCounter = 1;
    foreach ($brandsList as $brand) {
        if (!isset($modelNames[$brand])) continue;
        $models = $modelNames[$brand];
        foreach ($models as $model) {
            $i = $idCounter - 1;
            $price = 15000 + (($i * 4177) % 200000);
            
            if ($i % 11 === 0) {
                $status = 'Upcoming';
            } elseif ($i % 7 === 0) {
                $status = 'Discontinued';
            } elseif ($i % 3 === 0) {
                $status = 'Popular';
            } else {
                $status = 'Latest';
            }

            $idVal = (string)$idCounter;
            $slug = $slugify($brand . '-' . $model);
            
            $mobiles[] = [
                'id' => $idVal,
                'brand' => $brand,
                'model' => $model,
                'slug' => $slug,
                'image' => $phoneImg($i),
                'gallery' => array_map(function($n) use ($phoneImg, $i) { return $phoneImg($i + $n, 800, 1000); }, [1, 2, 3, 4]),
                'price' => $price,
                'oldPrice' => (int)round($price * 1.12),
                'currency' => 'PKR',
                'status' => $status,
                'releaseDate' => $status === 'Upcoming' ? '' : '202' . (3 + ($i % 2)) . '-0' . (1 + ($i % 9)) . '-15',
                'expectedLaunch' => $status === 'Upcoming' ? '2026-Q1' : null,
                'ram' => $pick([4, 6, 8, 12, 16], $i),
                'storage' => $pick([64, 128, 256, 512, 1024], $i),
                'processor' => $pick($processors, $i),
                'gpu' => $pick($gpus, $i),
                'os' => $brand === 'Apple' ? 'iOS 17' : $pick($osList, $i),
                'displaySize' => 6.1 + (($i % 8) * 0.1),
                'displayType' => $pick($displays, $i),
                'resolution' => $i % 2 === 0 ? '2778 x 1284' : '2400 x 1080',
                'refreshRate' => $pick([60, 90, 120, 144], $i),
                'rearCamera' => $pick($rearCams, $i),
                'frontCamera' => $pick($frontCams, $i),
                'battery' => 3500 + (($i * 137) % 3000),
                'charging' => $pick([18, 25, 33, 45, 67, 80, 100, 120], $i),
                'network' => $i % 5 === 0 ? '4G' : '5G',
                'simType' => 'Dual SIM (Nano)',
                'build' => $pick($builds, $i),
                'weight' => 170 + ($i % 40),
                'colors' => $pick($colorsPool, $i),
                'warranty' => '1 year official',
                'rating' => 3.6 + (($i * 13) % 15) / 10,
                'popularity' => 60 + (($i * 47) % 40),
                'tags' => $pickTags($i),
                'specs' => [
                    'Dimensions' => '158.2 x 74.1 x 8.4 mm',
                    'In the box' => 'Handset, Cable, SIM tool, Documentation',
                    'Sensors' => 'Fingerprint (under display), Face ID, Accelerometer, Gyro',
                    'Bluetooth' => '5.3',
                    'Wi-Fi' => 'Wi-Fi 6E',
                    'USB' => 'Type-C 2.0',
                    'Colors available' => implode(', ', $pick($colorsPool, $i)),
                ],
                'pros' => ['Bright display', 'Fast charging', 'Great performance', 'Solid build'],
                'cons' => ['No charger in box', 'Average low-light photos'],
                'aiSummary' => "{$brand} {$model} is a " . strtolower($status) . " device offering strong " . $pick(['performance', 'camera', 'battery', 'display'], $i) . " for its class.",
                'similarIds' => [],
            ];
            $idCounter++;
            if (count($mobiles) >= 50) break;
        }
        if (count($mobiles) >= 50) break;
    }

    $m = $mobile;
?>

<?php $__env->startSection('content'); ?>
<?php if(!$m): ?>
    <div class="py-16 text-center">
        <i data-lucide="package-open" class="h-10 w-10 mx-auto text-zinc-400"></i>
        <div class="mt-3 font-semibold text-zinc-900">Device not found</div>
        <a href="/admin/mobiles" class="text-sm text-[var(--admin-primary)] mt-2 hover:underline">Back to mobiles</a>
    </div>
<?php else: ?>
    <form action="/admin/mobiles" method="GET" onsubmit="alert('<?php echo e($m['brand']); ?> <?php echo e($m['model']); ?> updated (mock)'); window.location.href='/admin/mobiles'; return false;" class="space-y-6">
        <!-- Form Header -->
        <div class="flex items-center gap-3">
            <a href="/admin/mobiles" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit Mobile</h1>
                <p class="text-sm text-zinc-500"><?php echo e($m['brand']); ?> <?php echo e($m['model']); ?></p>
            </div>
            <div class="ml-auto">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                    <i data-lucide="save" class="h-4 w-4"></i> Save Changes
                </button>
            </div>
        </div>

        <!-- Basic Information Form Section -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h3 class="font-bold text-zinc-950 text-base">Basic information</h3>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Brand</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        <?php $__currentLoopData = $brandsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($b); ?>" <?php echo e($m['brand'] === $b ? 'selected' : ''); ?>><?php echo e($b); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Model</label>
                    <input type="text" value="<?php echo e($m['model']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Slug</label>
                    <input type="text" value="<?php echo e($m['slug']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Status</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        <option value="Latest" <?php echo e($m['status'] === 'Latest' ? 'selected' : ''); ?>>Latest</option>
                        <option value="Popular" <?php echo e($m['status'] === 'Popular' ? 'selected' : ''); ?>>Popular</option>
                        <option value="Upcoming" <?php echo e($m['status'] === 'Upcoming' ? 'selected' : ''); ?>>Upcoming</option>
                        <option value="Discontinued" <?php echo e($m['status'] === 'Discontinued' ? 'selected' : ''); ?>>Discontinued</option>
                    </select>
                </div>
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Summary</label>
                    <textarea rows="3" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300"><?php echo e($m['aiSummary']); ?></textarea>
                </div>
            </div>
        </div>

        <!-- Pricing Section -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h3 class="font-bold text-zinc-950 text-base">Pricing</h3>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Current price</label>
                    <input type="number" value="<?php echo e($m['price']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Old price</label>
                    <input type="number" value="<?php echo e($m['oldPrice']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Currency</label>
                    <input type="text" value="<?php echo e($m['currency']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Warranty</label>
                    <input type="text" value="<?php echo e($m['warranty']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>

        <!-- Specifications Section -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h3 class="font-bold text-zinc-950 text-base">Specifications</h3>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Processor</label>
                    <input type="text" value="<?php echo e($m['processor']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">GPU</label>
                    <input type="text" value="<?php echo e($m['gpu']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">RAM (GB)</label>
                    <input type="number" value="<?php echo e($m['ram']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Storage (GB)</label>
                    <input type="number" value="<?php echo e($m['storage']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Display size</label>
                    <input type="text" value="<?php echo e($m['displaySize']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Battery (mAh)</label>
                    <input type="number" value="<?php echo e($m['battery']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Rear camera</label>
                    <input type="text" value="<?php echo e($m['rearCamera']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Front camera</label>
                    <input type="text" value="<?php echo e($m['frontCamera']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>

        <!-- Media Section -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="mb-5">
                <h3 class="font-bold text-zinc-950 text-base">Media</h3>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Primary image URL</label>
                    <input type="text" value="<?php echo e($m['image']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>

        <!-- Cancel and Submit Footer -->
        <div class="flex justify-end gap-2">
            <a href="/admin/mobiles" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-zinc-700 bg-white border border-zinc-200 hover:bg-zinc-50 transition text-decoration-none">
                Cancel
            </a>
            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                <i data-lucide="save" class="h-4 w-4"></i> Save Changes
            </button>
        </div>
    </form>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\mobiles\edit.blade.php ENDPATH**/ ?>