<?php $__env->startSection('content'); ?>
<div class="space-y-8">
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Specifications</h1>
            <p class="text-sm text-muted-foreground">Global spec catalog used across mobiles</p>
        </div>
        <div>
            <button class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 shadow-sm hover:bg-zinc-800 transition border-0">
                <i data-lucide="plus" class="h-4 w-4"></i> Add Spec Group
            </button>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="grid gap-6 lg:grid-cols-[1fr_320px]">
        <!-- Specifications Table -->
        <div class="p-4 border rounded-lg shadow-card bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[560px]">
                    <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                        <tr>
                            <th class="p-3 font-medium">Group</th>
                            <th class="p-3 font-medium">Key</th>
                            <th class="p-3 font-medium">Type</th>
                            <th class="p-3 font-medium">Unit</th>
                            <th class="p-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $rows = [
                                ['group' => 'Display', 'key' => 'Refresh rate', 'type' => 'Number', 'unit' => 'Hz'],
                                ['group' => 'Display', 'key' => 'Resolution', 'type' => 'Text', 'unit' => ''],
                                ['group' => 'Performance', 'key' => 'Processor', 'type' => 'Text', 'unit' => ''],
                                ['group' => 'Performance', 'key' => 'RAM', 'type' => 'Number', 'unit' => 'GB'],
                                ['group' => 'Camera', 'key' => 'Rear camera', 'type' => 'Text', 'unit' => 'MP'],
                                ['group' => 'Battery', 'key' => 'Capacity', 'type' => 'Number', 'unit' => 'mAh'],
                                ['group' => 'Battery', 'key' => 'Charging', 'type' => 'Number', 'unit' => 'W'],
                                ['group' => 'Network', 'key' => '5G Support', 'type' => 'Boolean', 'unit' => ''],
                            ];

                            $rows = collect($rows)
                                ->map(fn ($row) => $row + ['slug' => str("{$row['group']} {$row['key']}")->slug()->toString()])
                                ->all();
                        ?>
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t hover:bg-muted/30">
                            <td class="p-3 text-muted-foreground"><?php echo e($r['group']); ?></td>
                            <td class="p-3 font-medium"><?php echo e($r['key']); ?></td>
                            <td class="p-3"><?php echo e($r['type']); ?></td>
                            <td class="p-3"><?php echo e($r['unit'] ?: '—'); ?></td>
                            <td class="p-3 text-right">
                                <a href="<?php echo e(route('admin.specifications.edit', $r['slug'])); ?>" class="inline-flex items-center p-1 rounded hover:bg-muted/20" title="Edit">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <button class="inline-flex items-center p-1 rounded hover:bg-muted/20 text-rose-500" title="Delete">
                                    <i data-lucide="trash" class="h-3.5 w-3.5"></i>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- Add Specification Form -->
        <div class="p-5 h-fit border rounded-lg shadow-card bg-white">
            <div class="font-semibold mb-3">Add specification</div>
            <div class="space-y-3">
                <input type="text" placeholder="Group (e.g. Display)" class="w-full rounded-md border border-input bg-transparent px-3 py-1 text-base focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
                <input type="text" placeholder="Key (e.g. Refresh rate)" id="spec-key" class="w-full rounded-md border border-input bg-transparent px-3 py-1 text-base focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
                <input type="text" placeholder="Unit (optional)" class="w-full rounded-md border border-input bg-transparent px-3 py-1 text-base focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
                <button class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-md text-sm font-medium text-white bg-zinc-900 hover:bg-zinc-800 transition">
                    <i data-lucide="plus" class="h-4 w-4"></i> Add
                </button>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/specifications/index.blade.php ENDPATH**/ ?>