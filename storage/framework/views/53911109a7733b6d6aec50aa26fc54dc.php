<?php $__env->startSection('content'); ?>
<?php
    $blogs = [
        [
            'title'    => 'Explora Launches New AI Feature',
            'category' => 'AI',
            'author'   => 'Admin',
            'date'     => '2h ago',
            'status'   => 'Active',
            'excerpt'  => 'We are excited to announce a new AI-powered search.',
            'cover'    => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=120&h=80&q=80',
        ],
        [
            'title'    => 'Mobile Hub Review: Top Phones of 2025',
            'category' => 'Review',
            'author'   => 'Tech Guru',
            'date'     => '1d ago',
            'status'   => 'Active',
            'excerpt'  => 'A deep dive into the best smartphones released this year.',
            'cover'    => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=120&h=80&q=80',
        ],
        [
            'title'    => 'Best Budget Phones Under 30k PKR',
            'category' => 'Budget',
            'author'   => 'Admin',
            'date'     => '3d ago',
            'status'   => 'Draft',
            'excerpt'  => 'Great value options for every budget-conscious buyer.',
            'cover'    => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=120&h=80&q=80',
        ],
    ];
    $blogs = collect($blogs)
        ->map(fn ($blog) => $blog + ['slug' => str($blog['title'])->slug()->toString()])
        ->all();
    $categories = array_unique(array_column($blogs, 'category'));
?>

<div class="flex flex-col gap-6 min-w-0">

    
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Manage Blogs</h1>
            <p class="text-sm text-muted-foreground"><?php echo e(count($blogs)); ?> articles in catalog</p>
        </div>
        <a href="<?php echo e(route('admin.blogs.create')); ?>" class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 shadow-sm hover:bg-zinc-800 transition border-0 text-decoration-none">
            <i data-lucide="plus" class="h-4 w-4"></i> New Post
        </a>
    </div>

    
    <div class="p-4 border rounded-xl bg-card shadow-card min-w-0 overflow-hidden">

        
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                <input type="text" placeholder="Search articles…"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
            </div>
            <select class="h-9 rounded-md border border-input bg-transparent px-3 py-1 text-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                <option value="all">All categories</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c); ?>"><?php echo e($c); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[820px]">
                <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                    <tr>
                        <th class="p-3 font-medium">Article</th>
                        <th class="p-3 font-medium">Category</th>
                        <th class="p-3 font-medium">Author</th>
                        <th class="p-3 font-medium">Published</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $blogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t hover:bg-muted/30 transition align-top">
                        <td class="p-3">
                            <div class="flex items-start gap-3 max-w-sm">
                                <img src="<?php echo e($b['cover']); ?>" alt="" class="h-12 w-16 rounded-lg object-cover ring-1 ring-border shrink-0" />
                                <div class="min-w-0">
                                    <div class="font-medium truncate"><?php echo e($b['title']); ?></div>
                                    <div class="text-xs text-muted-foreground line-clamp-1 mt-0.5"><?php echo e($b['excerpt']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-3">
                            <span class="inline-flex items-center rounded-full bg-violet-50 text-violet-700 text-xs px-2 py-0.5 font-medium"><?php echo e($b['category']); ?></span>
                        </td>
                        <td class="p-3 text-muted-foreground">
                            <span class="inline-flex items-center gap-1"><i data-lucide="user" class="h-3 w-3"></i><?php echo e($b['author']); ?></span>
                        </td>
                        <td class="p-3 text-muted-foreground">
                            <span class="inline-flex items-center gap-1"><i data-lucide="calendar" class="h-3 w-3"></i><?php echo e($b['date']); ?></span>
                        </td>
                        <td class="p-3">
                            <?php if($b['status'] === 'Active'): ?>
                                <span class="px-2 py-0.5 rounded-full text-xs bg-emerald-100 text-emerald-800">Active</span>
                            <?php else: ?>
                                <span class="px-2 py-0.5 rounded-full text-xs bg-amber-100 text-amber-800">Draft</span>
                            <?php endif; ?>
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="<?php echo e(route('admin.blogs.show', $b['slug'])); ?>" class="inline-flex items-center p-1 rounded hover:bg-muted/20" title="Preview"><i data-lucide="eye" class="h-3.5 w-3.5"></i></a>
                            <a href="<?php echo e(route('admin.blogs.edit', $b['slug'])); ?>" class="inline-flex items-center p-1 rounded hover:bg-muted/20" title="Edit"><i data-lucide="pencil" class="h-3.5 w-3.5"></i></a>
                            <button class="inline-flex items-center p-1 rounded hover:bg-muted/20 text-rose-500" title="Delete"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/blogs/index.blade.php ENDPATH**/ ?>