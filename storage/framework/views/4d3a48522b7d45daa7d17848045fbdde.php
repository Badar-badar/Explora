<?php $__env->startSection('content'); ?>
    <form action="<?php echo e(route('admin.users')); ?>" method="GET" onsubmit="alert('<?php echo e($user['name']); ?> updated (mock)'); window.location.href='<?php echo e(route('admin.users')); ?>'; return false;" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="<?php echo e(route('admin.users')); ?>" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
            </a>
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Edit User</h1>
                <p class="text-sm text-zinc-500"><?php echo e($user['name']); ?></p>
            </div>
            <div class="ml-auto">
                <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                    <i data-lucide="save" class="h-4 w-4"></i> Save Changes
                </button>
            </div>
        </div>

        <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Name</label>
                    <input type="text" value="<?php echo e($user['name']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Email</label>
                    <input type="email" value="<?php echo e($user['email']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Role</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        <?php $__currentLoopData = ['Admin', 'Editor', 'User']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($role); ?>" <?php echo e($user['role'] === $role ? 'selected' : ''); ?>><?php echo e($role); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Status</label>
                    <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                        <?php $__currentLoopData = ['Active', 'Pending', 'Blocked']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $status): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($status); ?>" <?php echo e($user['status'] === $status ? 'selected' : ''); ?>><?php echo e($status); ?></option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Joined</label>
                    <input type="date" value="<?php echo e($user['joined']); ?>" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                </div>
            </div>
        </div>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\users\edit.blade.php ENDPATH**/ ?>