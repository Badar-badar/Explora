<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($title ?? 'Explora Admin'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: 'var(--admin-primary)',
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --admin-sidebar: #09090b; /* zinc-950 */
            --admin-sidebar-foreground: #a1a1aa; /* zinc-400 */
            --admin-sidebar-active: #fbbf24; /* amber-400 / gold */
            --admin-bg: #f8fafc; /* slate-50 */
            --admin-primary: #6d4aff; /* Explora violet/primary */
        }

        body {
            font-family: 'Instrument Sans', sans-serif;
            background-color: var(--admin-bg);
            color: #0f172a;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 5px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 99px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body class="min-h-screen bg-[var(--admin-bg)]">
    <?php
        $navGroups = [
            [
                'label' => 'Overview',
                'items' => [
                    ['to' => '/admin', 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'exact' => true],
                ],
            ],
            [
                'label' => 'Catalog',
                'items' => [
                    ['to' => '/admin/mobiles', 'label' => 'Mobiles', 'icon' => 'smartphone', 'badge' => '50'],
                    ['to' => '/admin/brands', 'label' => 'Brands', 'icon' => 'tag'],
                    ['to' => '/admin/specifications', 'label' => 'Specifications', 'icon' => 'list-tree'],
                ],
            ],
            [
                'label' => 'Content',
                'items' => [
                    ['to' => '/admin/blogs', 'label' => 'Blogs', 'icon' => 'newspaper'],
                    ['to' => '/admin/comments', 'label' => 'Comments', 'icon' => 'message-square'],
                    ['to' => '/admin/prompts', 'label' => 'AI Prompts', 'icon' => 'sparkles'],
                ],
            ],
            [
                'label' => 'System',
                'items' => [
                    ['to' => '/admin/users', 'label' => 'Users', 'icon' => 'users'],
                    ['to' => '/admin/settings', 'label' => 'Settings', 'icon' => 'settings'],
                ],
            ],
        ];

        $currentPath = '/' . ltrim(request()->path(), '/');
        $isActive = function($item) use ($currentPath) {
            $to = $item['to'];
            if (!empty($item['exact'])) {
                return $currentPath === $to;
            }
            return $currentPath === $to || strpos($currentPath, $to . '/') === 0;
        };
    ?>

    <!-- Mobile Offcanvas Sidebar Drawer -->
    <div class="offcanvas offcanvas-start bg-[var(--admin-sidebar)] text-white w-64 border-0 p-0" tabindex="-1" id="adminSidebarSheet" aria-labelledby="adminSidebarSheetLabel">
        <div class="offcanvas-body p-0 h-full flex flex-col justify-between overflow-hidden">
            <?php echo $__env->make('admin.layout.sidebar-content', ['navGroups' => $navGroups, 'isActive' => $isActive], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <!-- Desktop Sidebar -->
    <aside class="hidden lg:flex fixed inset-y-0 left-0 w-64 z-30 flex-col">
        <div class="h-full flex flex-col justify-between overflow-hidden relative">
            <?php echo $__env->make('admin.layout.sidebar-content', ['navGroups' => $navGroups, 'isActive' => $isActive], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="lg:pl-64 min-h-screen flex flex-col">
        <!-- Topbar Header -->
        <header class="sticky top-0 z-20 flex h-16 items-center gap-3 border-b border-zinc-100 bg-white/85 backdrop-blur-xl px-4 md:px-6">
            <button class="btn btn-link text-zinc-600 p-0 lg:hidden flex items-center hover:text-zinc-900 border-0 shadow-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebarSheet" aria-controls="adminSidebarSheet">
                <i data-lucide="menu" class="h-5 w-5"></i>
            </button>

            <!-- Search Bar -->
            <div class="relative flex-1 max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-zinc-400"></i>
                <input type="text" placeholder="Search mobiles, brands, users…" class="flex h-10 w-full rounded-md border-0 bg-zinc-100/80 pl-9 pr-12 text-sm transition-all focus:outline-none focus:bg-white focus:ring-1 focus:ring-zinc-200">
                <kbd class="hidden md:inline-flex absolute right-2.5 top-1/2 -translate-y-1/2 items-center gap-1 rounded border border-zinc-200 bg-white px-1.5 py-0.5 text-[10px] font-mono text-zinc-400 shadow-sm">⌘K</kbd>
            </div>

            <!-- Header Actions -->
            <div class="ml-auto flex items-center gap-3">
                <a href="/" class="hidden md:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-zinc-700 hover:bg-zinc-100 transition-colors text-decoration-none border border-zinc-200 bg-white">
                    <i data-lucide="arrow-up-right" class="h-3.5 w-3.5"></i> View site
                </a>
                
                <button class="relative p-2 rounded-xl text-zinc-600 hover:bg-zinc-100 hover:text-zinc-900 border-0 bg-transparent transition-colors">
                    <i data-lucide="bell" class="h-5 w-5"></i>
                    <span class="absolute top-1.5 right-1.5 h-2 w-2 rounded-full bg-[var(--admin-sidebar-active)] ring-2 ring-white"></span>
                </button>

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="flex items-center gap-2 rounded-xl pl-1 pr-2 py-1 hover:bg-zinc-100 transition border-0 bg-transparent text-left shadow-none" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="grid h-8 w-8 place-items-center rounded-full bg-gradient-to-br from-[var(--admin-primary)] to-[var(--admin-sidebar-active)] text-white text-xs font-bold shadow-sm">AD</div>
                        <div class="hidden md:block">
                            <div class="text-sm font-semibold leading-tight text-zinc-800">Admin</div>
                            <div class="text-[11px] text-zinc-500 leading-tight">admin@explora.io</div>
                        </div>
                        <i data-lucide="chevron-down" class="h-4 w-4 text-zinc-400"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border border-zinc-100 rounded-xl p-1.5 w-56 mt-2">
                        <li><span class="dropdown-header text-zinc-500 font-semibold text-xs px-2 py-1.5">My Account</span></li>
                        <li><hr class="dropdown-divider my-1 border-zinc-100"></li>
                        <li>
                            <a class="dropdown-item flex items-center gap-2 rounded-lg px-2.5 py-2 text-sm text-zinc-700 hover:bg-zinc-50 hover:text-zinc-900 border-0 text-decoration-none" href="/admin/settings">
                                <i data-lucide="user" class="h-4 w-4 text-zinc-400"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item flex items-center gap-2 rounded-lg px-2.5 py-2 text-sm text-zinc-700 hover:bg-zinc-50 hover:text-zinc-900 border-0 text-decoration-none" href="/admin/settings">
                                <i data-lucide="settings" class="h-4 w-4 text-zinc-400"></i> Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1 border-zinc-100"></li>
                        <li>
                            <a class="dropdown-item flex items-center gap-2 rounded-lg px-2.5 py-2 text-sm text-red-600 hover:bg-red-50 hover:text-red-700 border-0 text-decoration-none" href="/">
                                <i data-lucide="log-out" class="h-4 w-4 text-red-400"></i> Exit to site
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Body -->
        <main class="flex-1 p-4 md:p-8">
            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Bootstrap Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        lucide.createIcons();
    </script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/layout/app.blade.php ENDPATH**/ ?>