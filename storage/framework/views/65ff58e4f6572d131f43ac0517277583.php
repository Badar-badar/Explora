<?php $__env->startSection('content'); ?>
<div class="space-y-5">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight">Manage Users</h1>
        <p class="text-sm text-muted-foreground"><?php echo e($users->total()); ?> registered accounts</p>
    </div>
    <?php if(session('status')): ?><div class="alert alert-success"><?php echo e(session('status')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="alert alert-danger"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <section class="rounded-xl border bg-white p-4 shadow-sm">
        <form action="<?php echo e(route('admin.users')); ?>" method="GET" class="mb-4 flex max-w-lg gap-2">
            <input type="search" name="q" value="<?php echo e($search); ?>" maxlength="100" placeholder="Search by name, email, role, or status" class="form-control">
            <button class="btn btn-outline-secondary">Search</button>
            <?php if($search !== ''): ?><a href="<?php echo e(route('admin.users')); ?>" class="btn btn-link">Clear</a><?php endif; ?>
        </form>
        <div class="overflow-x-auto">
            <table class="table align-middle">
                <thead><tr><th>User</th><th>Role</th><th>Status</th><th>Joined</th><th>Action</th></tr></thead>
                <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $initials = collect(explode(' ', $user->name))->map(fn ($part) => substr($part, 0, 1))->join('');
                        $statusClass = ['Active' => 'text-bg-success', 'Pending' => 'text-bg-warning', 'Blocked' => 'text-bg-danger'][$user->status] ?? 'text-bg-secondary';
                    ?>
                    <tr>
                        <td><div class="d-flex align-items-center gap-3"><span class="d-inline-grid rounded-circle bg-primary text-white place-items-center" style="width:2.25rem;height:2.25rem"><?php echo e($initials); ?></span><div><div class="fw-semibold"><?php echo e($user->name); ?></div><small class="text-muted"><?php echo e($user->email); ?></small></div></div></td>
                        <td><?php echo e($user->role); ?></td><td><span class="badge <?php echo e($statusClass); ?>"><?php echo e($user->status); ?></span></td>
                        <td><?php echo e($user->created_at?->format('M j, Y') ?? '—'); ?></td>
                        <td><a href="<?php echo e(route('admin.users.edit', $user)); ?>" class="btn btn-sm btn-outline-primary">Edit access</a></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="5" class="py-4 text-center text-muted"><?php echo e($search !== '' ? 'No users match your search.' : 'No users are registered yet.'); ?></td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php echo e($users->links()); ?>

    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/users/index.blade.php ENDPATH**/ ?>