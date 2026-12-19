<?php $__env->startSection('content'); ?>
<?php
    $prompts = [
        ['text' => 'Best phone under 50,000',       'category' => 'Budget',   'uses' => 428],
        ['text' => 'Best gaming phone',             'category' => 'Gaming',   'uses' => 312],
        ['text' => 'Compare iPhone vs Samsung',     'category' => 'Compare',  'uses' => 289],
        ['text' => 'Best camera phone',             'category' => 'Camera',   'uses' => 264],
        ['text' => 'Phones with longest battery',   'category' => 'Battery',  'uses' => 198],
        ['text' => 'Flagship phones for 2026',      'category' => 'Flagship', 'uses' => 156],
    ];

    $prompts = collect($prompts)
        ->map(fn ($prompt) => $prompt + ['slug' => str($prompt['text'])->slug()->toString()])
        ->all();
?>

<div class="flex flex-col gap-6 min-w-0">

    
    <div class="flex items-center justify-between flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">AI Prompts</h1>
            <p class="text-sm text-muted-foreground">Suggested prompts shown on the AI Assistant page</p>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-[1fr_340px] min-w-0">

        
        <div class="p-4 border rounded-xl bg-card shadow-card min-w-0 overflow-hidden">

            
            <div class="relative mb-4 max-w-md">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                <input type="text" id="prompt-search" oninput="filterPrompts(this.value)" placeholder="Search prompts…"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
            </div>

            
            <div class="overflow-x-auto">
                <table class="w-full text-sm min-w-[520px]">
                    <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                        <tr>
                            <th class="p-3 font-medium">Prompt</th>
                            <th class="p-3 font-medium">Category</th>
                            <th class="p-3 font-medium">Uses</th>
                            <th class="p-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $prompts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="prompt-row border-t hover:bg-muted/30 transition" data-text="<?php echo e(strtolower($p['text'])); ?>">
                            <td class="p-3">
                                <div class="flex items-center gap-2">
                                    <i data-lucide="sparkles" class="h-4 w-4 shrink-0" style="color:var(--admin-primary)"></i>
                                    <span class="font-medium"><?php echo e($p['text']); ?></span>
                                </div>
                            </td>
                            <td class="p-3">
                                <span class="inline-flex items-center rounded-full bg-emerald-50 text-emerald-700 text-xs px-2 py-0.5 font-medium"><?php echo e($p['category']); ?></span>
                            </td>
                            <td class="p-3">
                                <span class="inline-flex items-center gap-1 text-muted-foreground">
                                    <i data-lucide="trending-up" class="h-3.5 w-3.5"></i><?php echo e($p['uses']); ?>

                                </span>
                            </td>
                            <td class="p-3 text-right whitespace-nowrap">
                                <a href="<?php echo e(route('admin.prompts.edit', $p['slug'])); ?>" class="inline-flex items-center p-1 rounded hover:bg-muted/20" title="Edit"><i data-lucide="pencil" class="h-3.5 w-3.5"></i></a>
                                <button class="inline-flex items-center p-1 rounded hover:bg-muted/20 text-rose-500" title="Delete"><i data-lucide="trash-2" class="h-3.5 w-3.5"></i></button>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div class="p-5 h-fit border rounded-xl bg-card shadow-card">
            <div class="font-semibold mb-3 flex items-center gap-2">
                <i data-lucide="plus" class="h-4 w-4 text-zinc-700"></i> Add Prompt
            </div>
            <div class="space-y-3">
                <input type="text" placeholder="e.g. Best 5G phone under 40k"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
                <input type="text" placeholder="Category"
                    class="flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-1 focus-visible:ring-ring" />
                <button class="inline-flex w-full items-center justify-center gap-2 rounded-md px-4 py-2 text-sm font-medium text-white bg-zinc-900 hover:bg-zinc-800 transition">
                    <i data-lucide="plus" class="h-4 w-4"></i> Add
                </button>
            </div>
            <div class="mt-5 pt-5 border-t text-xs text-muted-foreground">
                <div class="font-semibold text-foreground mb-2">Guidelines</div>
                <ul class="space-y-1.5 list-disc pl-4">
                    <li>Keep prompts under 60 characters.</li>
                    <li>Focus on device discovery — budget, use‑case, comparisons.</li>
                </ul>
            </div>
        </div>

    </div>
</div>

<script>
function filterPrompts(q) {
    const term = q.toLowerCase();
    document.querySelectorAll('.prompt-row').forEach(row => {
        row.style.display = row.dataset.text.includes(term) ? '' : 'none';
    });
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\prompts\index.blade.php ENDPATH**/ ?>