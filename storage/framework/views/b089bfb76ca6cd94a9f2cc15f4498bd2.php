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

            $id = (string)$idCounter;
            $slug = $slugify($brand . '-' . $model);
            
            $mobiles[] = [
                'id' => $id,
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

    // Blogs List
    $blogsCover = function($id) {
        return "https://images.unsplash.com/{$id}?auto=format&fit=crop&w=1200&h=700&q=80";
    };

    $blogs = [
        ['slug' => 'best-gaming-phones-2025', 'title' => 'Best Gaming Phones of 2025', 'excerpt' => 'High refresh-rate displays, top-tier chips, and cooling that lasts.', 'category' => 'Gaming', 'date' => '2025-11-02', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1580910051074-3eb694886505'), 'content' => 'Full guide to the best gaming phones with our benchmarks and buying advice.'],
        ['slug' => 'best-camera-phones', 'title' => 'Best Camera Phones Right Now', 'excerpt' => 'From computational photography to periscope zooms.', 'category' => 'Camera', 'date' => '2025-10-20', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1616348436168-de43ad0db179'), 'content' => 'The definitive list of camera phones for enthusiasts and pros.'],
        ['slug' => 'phones-under-50000', 'title' => 'Best Phones Under 50,000', 'excerpt' => 'Value picks that punch above their price.', 'category' => 'Budget', 'date' => '2025-10-14', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1598327105666-5b89351aff97'), 'content' => 'Balanced mid-range phones that stand out.'],
        ['slug' => 'battery-champions', 'title' => 'Phones With the Best Battery Life', 'excerpt' => 'Multi-day endurance without compromise.', 'category' => 'Battery', 'date' => '2025-09-30', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1585060544812-6b45742d762f'), 'content' => 'Endurance test winners and honorable mentions.'],
        ['slug' => 'student-picks', 'title' => 'Top Phones for Students', 'excerpt' => 'Reliable, affordable, and long-lasting.', 'category' => 'Student', 'date' => '2025-09-10', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1511707171634-5f897ff02aa9'), 'content' => 'Great phones for study, streaming, and social.'],
        ['slug' => 'business-phones', 'title' => 'Best Business Phones', 'excerpt' => 'Security, productivity, and battery for the workday.', 'category' => 'Business', 'date' => '2025-08-28', 'author' => 'Editorial Team', 'cover' => $blogsCover('photo-1592750475338-74b7b21085ab'), 'content' => 'Phones built for professionals.'],
    ];

    $upcoming = count(array_filter($mobiles, function($m) { return $m['status'] === 'Upcoming'; }));
    $latest = count(array_filter($mobiles, function($m) { return $m['status'] === 'Latest'; }));

    // Top rated sorted by rating desc
    $topRated = $mobiles;
    usort($topRated, function($a, $b) {
        return $b['rating'] <=> $a['rating'];
    });
    $topRated = array_slice($topRated, 0, 5);

    $formatPrice = function($n) {
        return 'Rs ' . number_format($n);
    };
?>

<?php $__env->startSection('content'); ?>
<div>
    <!-- Top Header Title bar -->
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Dashboard</h1>
            <p class="text-sm text-zinc-500">Welcome back — here's what's happening across Explora today.</p>
        </div>
        <div class="flex gap-2">
            <a href="/admin/blogs" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-zinc-700 bg-white border border-zinc-200 shadow-sm hover:bg-zinc-50 transition border-0 text-decoration-none">
                <i data-lucide="newspaper" class="h-4 w-4 text-zinc-400"></i> New post
            </a>
            <a href="/admin/mobiles" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-[var(--admin-primary)] to-[var(--admin-sidebar-active)] hover:brightness-105 shadow-sm transition border-0 text-decoration-none">
                <i data-lucide="plus" class="h-4 w-4"></i> Add Mobile
            </a>
        </div>
    </div>

    <!-- Stats Grid Rows -->
    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <!-- Stat Card 1 -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute -top-10 -right-10 h-28 w-28 rounded-full opacity-10 blur-2xl bg-gradient-to-br from-blue-500 to-indigo-600"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">Total Mobiles</div>
                    <div class="mt-2 text-3xl font-bold tracking-tight text-zinc-950"><?php echo e(count($mobiles)); ?></div>
                    <div class="text-xs text-emerald-600 mt-1.5 flex items-center gap-1 font-semibold">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> <?php echo e($latest); ?> latest
                    </div>
                </div>
                <div class="grid h-11 w-11 place-items-center rounded-xl text-white shadow-lg bg-gradient-to-br from-blue-500 to-indigo-600">
                    <i data-lucide="smartphone" class="h-5 w-5"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 2 -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute -top-10 -right-10 h-28 w-28 rounded-full opacity-10 blur-2xl bg-gradient-to-br from-emerald-500 to-teal-600"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">Brands</div>
                    <div class="mt-2 text-3xl font-bold tracking-tight text-zinc-950"><?php echo e(count($brandsList)); ?></div>
                    <div class="text-xs text-emerald-600 mt-1.5 flex items-center gap-1 font-semibold">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> +2 this month
                    </div>
                </div>
                <div class="grid h-11 w-11 place-items-center rounded-xl text-white shadow-lg bg-gradient-to-br from-emerald-500 to-teal-600">
                    <i data-lucide="tag" class="h-5 w-5"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 3 -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute -top-10 -right-10 h-28 w-28 rounded-full opacity-10 blur-2xl bg-gradient-to-br from-slate-800 to-slate-950"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">Active Users</div>
                    <div class="mt-2 text-3xl font-bold tracking-tight text-zinc-950">12.4k</div>
                    <div class="text-xs text-emerald-600 mt-1.5 flex items-center gap-1 font-semibold">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> +8% WoW
                    </div>
                </div>
                <div class="grid h-11 w-11 place-items-center rounded-xl text-white shadow-lg bg-gradient-to-br from-slate-800 to-slate-950">
                    <i data-lucide="users" class="h-5 w-5"></i>
                </div>
            </div>
        </div>

        <!-- Stat Card 4 -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-5 shadow-sm relative overflow-hidden group hover:shadow-md transition">
            <div class="absolute -top-10 -right-10 h-28 w-28 rounded-full opacity-10 blur-2xl bg-gradient-to-br from-blue-600 to-emerald-500"></div>
            <div class="relative flex items-start justify-between">
                <div>
                    <div class="text-[10px] font-bold text-zinc-400 uppercase tracking-widest">Upcoming</div>
                    <div class="mt-2 text-3xl font-bold tracking-tight text-zinc-950"><?php echo e($upcoming); ?></div>
                    <div class="text-xs text-emerald-600 mt-1.5 flex items-center gap-1 font-semibold">
                        <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> Launch window Q1
                    </div>
                </div>
                <div class="grid h-11 w-11 place-items-center rounded-xl text-white shadow-lg bg-gradient-to-br from-blue-600 to-emerald-500">
                    <i data-lucide="trending-up" class="h-5 w-5"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Traffic & Activities Row -->
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Traffic Chart Card -->
        <div class="lg:col-span-2 rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="font-bold text-zinc-950 text-base flex items-center gap-2">
                            <i data-lucide="activity" class="h-4.5 w-4.5 text-[var(--admin-primary)]"></i> Traffic overview
                        </h3>
                        <p class="text-xs text-zinc-400 mt-0.5">Pageviews vs AI queries · last 12 months</p>
                    </div>
                    <div class="flex items-center gap-3 text-xs font-semibold">
                        <span class="inline-flex items-center gap-1.5 text-zinc-500">
                            <span class="h-2 w-4 rounded bg-[oklch(0.46_0.2_258)]"></span> Views
                        </span>
                        <span class="inline-flex items-center gap-1.5 text-zinc-500">
                            <span class="h-2 w-4 rounded bg-[oklch(0.62_0.16_158)]"></span> AI
                        </span>
                    </div>
                </div>

                <!-- Sparkline Chart -->
                <div class="relative h-40 w-full mb-4">
                    <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-full w-full">
                        <defs>
                            <linearGradient id="g1" x1="0" x2="0" y1="0" y2="1">
                                <stop offset="0%" stop-color="oklch(0.46 0.2 258)" stop-opacity="0.35" />
                                <stop offset="100%" stop-color="oklch(0.46 0.2 258)" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <polygon points="0,100 0,73.81 9.09,64.29 18.18,69.05 27.27,52.38 36.36,57.14 45.45,38.1 54.54,42.86 63.63,28.57 72.72,34.52 81.81,14.29 90.9,19.05 100,0 100,100" fill="url(#g1)" />
                        <polyline points="0,73.81 9.09,64.29 18.18,69.05 27.27,52.38 36.36,57.14 45.45,38.1 54.54,42.86 63.63,28.57 72.72,34.52 81.81,14.29 90.9,19.05 100,0" fill="none" stroke="oklch(0.46 0.2 258)" stroke-width="1.5" vector-effect="non-scaling-stroke" />
                        <polyline points="0,81.67 9.09,75 18.18,78.33 27.27,66.67 36.36,70 45.45,56.67 54.54,60 63.63,50 72.72,54.17 81.81,40 90.9,43.33 100,30" fill="none" stroke="oklch(0.62 0.16 158)" stroke-width="1.5" stroke-dasharray="3,3" vector-effect="non-scaling-stroke" />
                    </svg>
                </div>
            </div>

            <!-- Stats breakdown summary footer -->
            <div class="grid grid-cols-3 gap-4 pt-4 border-t border-zinc-100">
                <div>
                    <div class="text-[10px] text-zinc-400 uppercase tracking-widest font-semibold">Views</div>
                    <div class="font-bold text-zinc-900 text-lg">128,402</div>
                </div>
                <div>
                    <div class="text-[10px] text-zinc-400 uppercase tracking-widest font-semibold">AI queries</div>
                    <div class="font-bold text-zinc-900 text-lg">8,214</div>
                </div>
                <div>
                    <div class="text-[10px] text-zinc-400 uppercase tracking-widest font-semibold">Avg session</div>
                    <div class="font-bold text-zinc-900 text-lg">4m 12s</div>
                </div>
            </div>
        </div>

        <!-- Activity Feed -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <h3 class="font-bold text-zinc-950 text-base mb-5 flex items-center gap-2">
                <i data-lucide="message-square" class="h-4.5 w-4.5 text-zinc-500"></i> Activity feed
            </h3>
            <ol class="relative border-l border-zinc-100 ml-2 space-y-5 text-sm">
                <?php
                    $feedItems = [
                        ['t' => "{$mobiles[0]['brand']} {$mobiles[0]['model']} added to catalog", 'tag' => 'catalog', 'h' => '1h ago'],
                        ['t' => '3 new user reviews awaiting approval', 'tag' => 'review', 'h' => '2h ago'],
                        ['t' => 'AI assistant received 127 queries', 'tag' => 'ai', 'h' => '3h ago'],
                        ['t' => 'Homepage banner updated', 'tag' => 'content', 'h' => '4h ago'],
                        ['t' => 'New brand onboarded: Nothing', 'tag' => 'brand', 'h' => '5h ago'],
                    ];
                ?>
                <?php $__currentLoopData = $feedItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $x): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="pl-4 relative">
                        <span class="absolute -left-[5.5px] top-1.5 h-2.5 w-2.5 rounded-full bg-[var(--admin-primary)] ring-4 ring-purple-100"></span>
                        <div class="text-zinc-800 text-xs font-medium leading-snug"><?php echo e($x['t']); ?></div>
                        <div class="text-[10px] text-zinc-400 mt-1"><?php echo e($x['h']); ?> · <?php echo e($x['tag']); ?></div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </div>
    </div>

    <!-- Mobiles List & Top Rated Row -->
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Recently Added Devices -->
        <div class="lg:col-span-2 rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <h3 class="font-bold text-zinc-950 text-base">Recently added devices</h3>
                    <a href="/admin/mobiles" class="text-xs font-semibold text-[var(--admin-primary)] hover:underline text-decoration-none">
                        View all →
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-zinc-100 text-[10px] text-zinc-400 uppercase tracking-widest font-semibold bg-zinc-50/50">
                                <th class="p-3 font-semibold">Device</th>
                                <th class="p-3 font-semibold">Price</th>
                                <th class="p-3 font-semibold">Status</th>
                                <th class="p-3 font-semibold">Rating</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-100">
                            <?php $__currentLoopData = array_slice($mobiles, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr class="group hover:bg-zinc-50/50 transition-colors">
                                    <td class="p-3">
                                        <div class="flex items-center gap-3">
                                            <img src="<?php echo e($m['image']); ?>" alt="" class="h-9 w-9 rounded-lg object-cover ring-1 ring-zinc-200">
                                            <div>
                                                <div class="font-semibold text-zinc-800 text-xs"><?php echo e($m['model']); ?></div>
                                                <div class="text-[10px] text-zinc-400"><?php echo e($m['brand']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="p-3 font-medium text-zinc-800 text-xs"><?php echo e($formatPrice($m['price'])); ?></td>
                                    <td class="p-3">
                                        <?php echo $__env->make('admin.partials.status-badge', ['status' => $m['status']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                    </td>
                                    <td class="p-3 text-xs text-zinc-800">
                                        <span class="inline-flex items-center gap-1">
                                            <i data-lucide="star" class="h-3.5 w-3.5 fill-amber-400 text-amber-400"></i><?php echo e(number_format($m['rating'], 1)); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Rated Devices List -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm flex flex-col justify-between">
            <div>
                <h3 class="font-bold text-zinc-950 text-base mb-5 flex items-center gap-2">
                    <i data-lucide="star" class="h-4.5 w-4.5 text-amber-500"></i> Top rated
                </h3>
                <ul class="space-y-4">
                    <?php $__currentLoopData = $topRated; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="flex items-center gap-3">
                            <div class="text-xs font-bold text-zinc-400 w-4"><?php echo e($index + 1); ?></div>
                            <img src="<?php echo e($m['image']); ?>" alt="" class="h-9 w-9 rounded-lg object-cover ring-1 ring-zinc-200">
                            <div class="flex-1 min-w-0">
                                <div class="text-xs font-semibold text-zinc-800 truncate"><?php echo e($m['model']); ?></div>
                                <div class="text-[10px] text-zinc-400"><?php echo e($m['brand']); ?></div>
                            </div>
                            <div class="text-xs font-bold text-zinc-900"><?php echo e(number_format($m['rating'], 1)); ?></div>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
            <div class="mt-6 pt-4 border-t border-zinc-50">
                <a href="/admin/mobiles" class="inline-flex items-center gap-1.5 text-xs font-semibold text-[var(--admin-primary)] hover:underline text-decoration-none">
                    View catalog <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i>
                </a>
            </div>
        </div>
    </div>

    <!-- Brand Distribution & Recent Reviews Row -->
    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        <!-- Catalog by Brand Progress Bars -->
        <div class="lg:col-span-2 rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="font-bold text-zinc-950 text-base flex items-center gap-2">
                        <i data-lucide="tag" class="h-4.5 w-4.5 text-[var(--admin-primary)]"></i> Catalog by brand
                    </h3>
                    <p class="text-xs text-zinc-400 mt-0.5">Device count across top manufacturers</p>
                </div>
                <a href="/admin/brands" class="text-xs font-semibold text-[var(--admin-primary)] hover:underline text-decoration-none">
                    Manage →
                </a>
            </div>
            
            <?php
                $brandCounts = [];
                foreach ($brandsList as $b) {
                    $brandCounts[$b] = count(array_filter($mobiles, function($m) use ($b) {
                        return $m['brand'] === $b;
                    }));
                }
                $brandCounts = array_filter($brandCounts, function($c) { return $c > 0; });
                arsort($brandCounts);
                $brandCounts = array_slice($brandCounts, 0, 10, true);
                $maxBrandCount = max($brandCounts);
            ?>

            <div class="space-y-3.5">
                <?php $barIndex = 0; ?>
                <?php $__currentLoopData = $brandCounts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b => $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="grid grid-cols-[110px_1fr_36px] items-center gap-3 text-sm">
                        <div class="text-xs font-semibold text-zinc-700 truncate"><?php echo e($b); ?></div>
                        <div class="h-2.5 rounded-full bg-zinc-100 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-[oklch(0.46_0.2_258)] to-[oklch(0.62_0.16_158)]"
                                 style="width: <?php echo e(($n / $maxBrandCount) * 100); ?>%; opacity: <?php echo e(1 - $barIndex * 0.05); ?>;">
                            </div>
                        </div>
                        <div class="text-right text-[10px] font-bold text-zinc-400"><?php echo e($n); ?></div>
                    </div>
                    <?php $barIndex++; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between mb-5">
                <h3 class="font-bold text-zinc-950 text-base flex items-center gap-2">
                    <i data-lucide="message-square" class="h-4.5 w-4.5 text-[var(--admin-primary)]"></i> Recent reviews
                </h3>
                <a href="/admin/comments" class="text-xs font-semibold text-[var(--admin-primary)] hover:underline text-decoration-none">
                    All →
                </a>
            </div>
            
            <ul class="space-y-4">
                <?php $__currentLoopData = array_slice($mobiles, 0, 4); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="flex gap-3">
                        <img src="https://i.pravatar.cc/48?img=<?php echo e(20 + $index); ?>" alt="" class="h-9 w-9 rounded-full ring-1 ring-zinc-200 shrink-0">
                        <div class="min-w-0 flex-1">
                            <div class="text-xs">
                                <span class="font-bold text-zinc-800">User<?php echo e($index + 1); ?></span>
                                <span class="text-zinc-400"> on </span>
                                <span class="font-semibold text-zinc-700"><?php echo e($m['brand']); ?> <?php echo e($m['model']); ?></span>
                            </div>
                            <div class="text-[11px] text-zinc-500 line-clamp-2 mt-1 leading-snug">"Camera and battery are amazing at this price point — highly recommend."</div>
                            <div class="mt-2 flex items-center gap-1">
                                <?php
                                    $roundedRating = (int)round($m['rating']);
                                ?>
                                <?php for($k = 0; $k < 5; $k++): ?>
                                    <i data-lucide="star" class="h-3 w-3 <?php echo e($k < $roundedRating ? 'fill-amber-400 text-amber-400' : 'text-zinc-200'); ?>"></i>
                                <?php endfor; ?>
                                <span class="text-[9px] text-zinc-400 ml-1.5"><?php echo e($index + 1); ?>h ago</span>
                            </div>
                        </div>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>

    <!-- Small Bottom KPI Strip -->
    <div class="mt-6 grid gap-4 sm:grid-cols-3">
        <!-- KPI 1 -->
        <div class="p-5 rounded-2xl shadow-sm flex items-center gap-3 bg-gradient-to-br from-blue-50 to-white border border-blue-100 hover:shadow-md transition">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-blue-600 text-white shadow-md shadow-blue-200">
                <i data-lucide="eye" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-[10px] text-zinc-400 uppercase tracking-wider font-semibold">Blog reads</div>
                <div class="text-xl font-bold tracking-tight text-zinc-900 mt-0.5"><?php echo e(number_format(count($blogs) * 1240)); ?></div>
            </div>
        </div>

        <!-- KPI 2 -->
        <div class="p-5 rounded-2xl shadow-sm flex items-center gap-3 bg-gradient-to-br from-emerald-50 to-white border border-emerald-100 hover:shadow-md transition">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-600 text-white shadow-md shadow-emerald-200">
                <i data-lucide="sparkles" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-[10px] text-zinc-400 uppercase tracking-wider font-semibold">AI suggestions</div>
                <div class="text-xl font-bold tracking-tight text-zinc-900 mt-0.5">3,412</div>
            </div>
        </div>

        <!-- KPI 3 -->
        <div class="p-5 rounded-2xl shadow-sm flex items-center gap-3 bg-gradient-to-br from-slate-900 to-slate-800 text-white border-0 hover:shadow-md transition">
            <div class="grid h-11 w-11 place-items-center rounded-xl bg-white/15">
                <i data-lucide="message-square" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-[10px] text-white/60 uppercase tracking-wider font-semibold">Comments</div>
                <div class="text-xl font-bold tracking-tight text-white mt-0.5"><?php echo e(count($mobiles) * 14); ?></div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/admin.blade.php ENDPATH**/ ?>