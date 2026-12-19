<?php $__env->startSection('content'); ?>
<div class="flex flex-col gap-6 min-w-0">

    
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Manage Mobiles</h1>
            <p class="text-sm text-muted-foreground">View, search, edit, and update smartphones in Explora.</p>
        </div>
        <a href="<?php echo e(route('admin.mobiles.create')); ?>"
           class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 shadow-sm hover:bg-zinc-800 transition border-0">
            <i data-lucide="plus" class="h-4 w-4"></i> Add New Mobile
        </a>
    </div>

    
    <div class="p-4 border rounded-xl bg-card shadow-card min-w-0 overflow-hidden">

        
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <div class="relative flex-1 min-w-[200px] max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                <input type="text" placeholder="Filter by name, brand, processor…"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
            </div>
            <select class="h-9 rounded-md border border-input bg-transparent px-3 py-1 text-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                <option value="">All Brands</option>
                <option>Apple</option>
                <option>Samsung</option>
                <option>Google Pixel</option>
                <option>OnePlus</option>
            </select>
            <select class="h-9 rounded-md border border-input bg-transparent px-3 py-1 text-sm focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring">
                <option value="">All Statuses</option>
                <option>Latest</option>
                <option>Popular</option>
                <option>Upcoming</option>
            </select>
        </div>

        
        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[820px]">
                <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                    <tr>
                        <th class="p-3 font-medium">Device</th>
                        <th class="p-3 font-medium">Processor / GPU</th>
                        <th class="p-3 font-medium">OS</th>
                        <th class="p-3 font-medium">Storage / RAM</th>
                        <th class="p-3 font-medium">Price</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__currentLoopData = $mobiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="border-t hover:bg-muted/30 transition">
                        <td class="p-3">
                            <div class="flex items-center gap-3">
                                <img src="<?php echo e($mobile['image']); ?>" alt="" class="h-10 w-10 rounded-lg object-cover ring-1 ring-border shrink-0" />
                                <div>
                                    <div class="font-medium"><?php echo e($mobile['brand']); ?></div>
                                    <div class="text-xs text-muted-foreground"><?php echo e($mobile['model']); ?></div>
                                </div>
                            </div>
                        </td>
                        <td class="p-3 text-muted-foreground text-xs">
                            <div><?php echo e($mobile['processor']); ?></div>
                            <div class="text-[10px] text-zinc-400"><?php echo e($mobile['gpu']); ?></div>
                        </td>
                        <td class="p-3 text-muted-foreground text-xs"><?php echo e($mobile['os']); ?></td>
                        <td class="p-3 text-muted-foreground text-xs"><?php echo e($mobile['storage']); ?>GB / <?php echo e($mobile['ram']); ?>GB</td>
                        <td class="p-3 font-medium text-xs"><?php echo e(number_format($mobile['price'])); ?> PKR</td>
                        <td class="p-3">
                            <?php echo $__env->make('admin.partials.status-badge', ['status' => $mobile['status']], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </td>
                        <td class="p-3 text-right whitespace-nowrap">
                            <a href="<?php echo e(route('admin.mobiles.edit', $mobile['slug'])); ?>"
                               class="inline-flex items-center p-1 rounded hover:bg-muted/20" title="Edit">
                                <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                            </a>
                            <form method="POST" action="<?php echo e(route('admin.mobiles.destroy', $mobile['slug'])); ?>"
                                  class="inline" onsubmit="return confirm('Delete this mobile?');">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit"
                                    class="inline-flex items-center p-1 rounded hover:bg-muted/20 text-rose-500" title="Delete">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\mobiles\index.blade.php ENDPATH**/ ?>