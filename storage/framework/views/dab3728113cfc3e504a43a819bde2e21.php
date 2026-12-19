<?php $__env->startSection('content'); ?>
    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('admin.blogs')); ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">View Blog Post</h1>
                <p class="text-sm text-zinc-500"><?php echo e($blog['title']); ?></p>
            </div>
            <div class="ml-auto">
                <a href="<?php echo e(route('admin.blogs.edit', $blog['slug'])); ?>" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0 text-decoration-none">
                    <i data-lucide="pencil" class="h-4 w-4"></i> Edit
                </a>
            </div>
        </div>

        <article class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <img src="<?php echo e($blog['cover']); ?>" alt="" class="mb-5 h-56 w-full rounded-xl object-cover">
            <div class="mb-3 flex flex-wrap items-center gap-2 text-sm text-zinc-500">
                <span class="rounded-full bg-violet-50 px-2 py-0.5 text-xs font-medium text-violet-700"><?php echo e($blog['category']); ?></span>
                <span><?php echo e($blog['author']); ?></span>
                <span><?php echo e($blog['date']); ?></span>
                <span><?php echo e($blog['status']); ?></span>
            </div>
            <h2 class="mb-3 text-2xl font-bold text-zinc-950"><?php echo e($blog['title']); ?></h2>
            <p class="text-sm leading-6 text-zinc-600"><?php echo e($blog['excerpt']); ?></p>
        </article>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/blogs/show.blade.php ENDPATH**/ ?>