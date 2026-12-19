<div class="relative flex h-full flex-col text-[var(--admin-sidebar-foreground)] overflow-hidden">
    <!-- Aurora background -->
    <div class="absolute inset-0 bg-[var(--admin-sidebar)]"></div>
    <div class="absolute inset-0 opacity-70"
        style="background-image: radial-gradient(600px 300px at -10% -10%, oklch(0.55 0.22 295 / 0.55), transparent 60%), radial-gradient(500px 300px at 110% 100%, oklch(0.78 0.16 65 / 0.28), transparent 60%);">
    </div>
    <div class="absolute inset-0 opacity-[0.06]"
        style="background-image: linear-gradient(oklch(1 0 0) 1px, transparent 1px), linear-gradient(90deg, oklch(1 0 0) 1px, transparent 1px); background-size: 32px 32px;">
    </div>

    <!-- Brand Header -->
    <div class="relative flex h-16 items-center gap-2.5 px-5 border-b border-white/10">
        <div class="grid h-9 w-9 place-items-center rounded-xl bg-gradient-to-br from-[var(--admin-sidebar-active)] to-[oklch(0.62_0.22_35)] text-black shadow-[0_8px_24px_-8px_oklch(0.8_0.16_75/0.7)]">
            <i data-lucide="compass" class="h-5 w-5" stroke-width="2.4"></i>
        </div>
        <div class="min-w-0">
            <div class="text-sm font-bold text-white leading-tight"><?php echo e($siteSettings['site_name'] ?? 'Explora'); ?></div>
            <div class="text-[10px] uppercase tracking-[0.18em] text-white/50">Admin Console</div>
        </div>
    </div>

    <!-- Navigation List -->
    <nav class="relative flex-1 overflow-y-auto custom-scrollbar p-3 space-y-5">
        <?php $__currentLoopData = $navGroups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <div class="px-3 mb-2 text-[10px] uppercase tracking-[0.18em] text-white/40 font-semibold"><?php echo e($group['label']); ?></div>
                <div class="space-y-0.5">
                    <?php $__currentLoopData = $group['items']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $active = $isActive($n); ?>
                        <a href="<?php echo e($n['to']); ?>" 
                           class="group relative flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm transition-all text-decoration-none <?php echo e($active ? 'bg-gradient-to-r from-white/15 to-white/5 text-white font-semibold shadow-[inset_0_1px_0_0_oklch(1_0_0/0.15)] border-t border-white/5' : 'text-white/70 hover:bg-white/8 hover:text-white'); ?>">
                            <?php if($active): ?>
                                <span class="absolute left-0 top-2 bottom-2 w-1 rounded-r-full bg-[var(--admin-sidebar-active)] shadow-[0_0_10px_oklch(0.8_0.16_75/0.8)]"></span>
                            <?php endif; ?>
                            <i data-lucide="<?php echo e($n['icon']); ?>" class="h-4 w-4 <?php echo e($active ? 'text-[var(--admin-sidebar-active)]' : ''); ?>"></i>
                            <span class="flex-1"><?php echo e($n['label']); ?></span>
                            <?php if(!empty($n['badge'])): ?>
                                <span class="text-[10px] rounded-full px-1.5 py-0.5 <?php echo e($active ? 'bg-white/20 text-white' : 'bg-white/10 text-white/70'); ?>"><?php echo e($n['badge']); ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <!-- Tips Banner -->
    <div class="relative m-3 rounded-2xl p-4 bg-gradient-to-br from-white/10 to-white/5 border border-white/10 backdrop-blur">
        <div class="flex items-center gap-2 text-xs font-semibold text-white">
            <i data-lucide="sparkles" class="h-4 w-4 text-[var(--admin-sidebar-active)]"></i> Pro tips
        </div>
        <p class="mt-1.5 text-[11px] text-white/60 leading-relaxed">
            <?php if($siteSettings['enable_ai'] ?? true): ?>
                <?php echo e($activePromptCount); ?> active suggestions are available on the AI Assistant page.
            <?php else: ?>
                The AI Assistant is disabled in public site settings.
            <?php endif; ?>
        </p>
        <a href="<?php echo e(($siteSettings['enable_ai'] ?? true) ? route('admin.prompts') : route('admin.settings')); ?>" class="mt-3 inline-flex items-center gap-1 text-[11px] font-medium text-[var(--admin-sidebar-active)] hover:underline text-decoration-none">
            <?php echo e(($siteSettings['enable_ai'] ?? true) ? 'Configure prompts' : 'Enable AI assistant'); ?> <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
        </a>
    </div>

    <!-- Footer -->
    <div class="relative p-4 border-t border-white/10 text-[10px] text-white/40 flex items-center justify-between">
        <span>v1.0 · Explora</span>
        <span class="inline-flex items-center gap-1"><span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span> All systems normal</span>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/layout/sidebar-content.blade.php ENDPATH**/ ?>