<?php $__env->startSection('content'); ?>
<?php
    $users = [
        ['id' => 'u1', 'name' => 'Alia Khan', 'email' => 'alia@example.com', 'role' => 'Admin', 'status' => 'Active', 'joined' => '2024-11-01'],
        ['id' => 'u2', 'name' => 'Bilal Ahmed', 'email' => 'bilal@example.com', 'role' => 'Editor', 'status' => 'Active', 'joined' => '2025-02-14'],
        ['id' => 'u3', 'name' => 'Sara Malik', 'email' => 'sara@example.com', 'role' => 'User', 'status' => 'Pending', 'joined' => '2025-06-22'],
        ['id' => 'u4', 'name' => 'Hamza Iqbal', 'email' => 'hamza@example.com', 'role' => 'User', 'status' => 'Blocked', 'joined' => '2025-08-04'],
        ['id' => 'u5', 'name' => 'Ayesha Noor', 'email' => 'ayesha@example.com', 'role' => 'User', 'status' => 'Active', 'joined' => '2026-01-18'],
    ];
?>

<style>
    :root {
        --foreground: #09090b;
        --card: #ffffff;
        --card-foreground: #09090b;
        --muted: #f4f4f5;
        --muted-foreground: #71717a;
        --accent: #f4f4f5;
        --accent-foreground: #18181b;
        --border: #e4e4e7;
        --input: #e4e4e7;
        --ring: #18181b;
    }

    .bg-card { background-color: var(--card); }
    .text-card-foreground { color: var(--card-foreground); }
    .text-muted-foreground { color: var(--muted-foreground); }
    .border-input { border-color: var(--input); }
    .ring-border { --tw-ring-color: var(--border); }
    .bg-muted\/50 { background-color: rgb(244 244 245 / 0.5); }
    .hover\:bg-muted\/30:hover { background-color: rgb(244 244 245 / 0.3); }
    .hover\:bg-accent:hover { background-color: var(--accent); }
    .hover\:text-accent-foreground:hover { color: var(--accent-foreground); }
    .shadow-card { box-shadow: 0 1px 2px rgb(15 23 42 / 0.05), 0 10px 30px -18px rgb(15 23 42 / 0.35); }
    .focus-ring:focus-visible { outline: 0; box-shadow: 0 0 0 1px var(--ring); }
    .users-toast {
        position: fixed;
        right: 1.25rem;
        bottom: 1.25rem;
        z-index: 1080;
        min-width: 220px;
        transform: translateY(8px);
        opacity: 0;
        pointer-events: none;
        transition: opacity 160ms ease, transform 160ms ease;
    }
    .users-toast.show {
        transform: translateY(0);
        opacity: 1;
    }
</style>

<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight mb-1">Manage Users</h1>
            <p class="text-sm text-muted-foreground mb-0"><span id="user-count"><?php echo e(count($users)); ?></span> registered accounts</p>
        </div>
    </div>

    <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card">
        <div class="relative mb-4 max-w-md">
            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
            <input type="text" id="user-search" placeholder="Search users..." class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[640px]">
                <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                    <tr>
                        <th class="p-3 font-medium">User</th>
                        <th class="p-3 font-medium">Role</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 font-medium">Joined</th>
                        <th class="p-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="users-body">
                    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $initials = collect(explode(' ', $user['name']))->map(fn ($part) => substr($part, 0, 1))->join('');
                            $statusClass = [
                                'Active' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
                                'Pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
                                'Blocked' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/50',
                            ][$user['status']] ?? 'bg-slate-50 text-slate-700 ring-1 ring-slate-200/50';
                        ?>
                        <tr class="user-row border-t hover:bg-muted/30 transition" data-search="<?php echo e(strtolower($user['name'] . ' ' . $user['email'] . ' ' . $user['role'] . ' ' . $user['status'])); ?>">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div class="grid h-9 w-9 place-items-center rounded-full bg-[var(--admin-primary)] text-white text-xs font-semibold">
                                        <?php echo e($initials); ?>

                                    </div>
                                    <div>
                                        <div class="font-medium"><?php echo e($user['name']); ?></div>
                                        <div class="text-xs text-muted-foreground"><?php echo e($user['email']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3"><?php echo e($user['role']); ?></td>
                            <td class="p-3">
                                <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium <?php echo e($statusClass); ?>"><?php echo e($user['status']); ?></span>
                            </td>
                            <td class="p-3 text-muted-foreground"><?php echo e($user['joined']); ?></td>
                            <td class="p-3 text-right whitespace-nowrap">
                                <a href="<?php echo e(route('admin.users.edit', $user['id'])); ?>" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors" aria-label="Edit <?php echo e($user['name']); ?>">
                                    <i data-lucide="pencil" class="h-3.5 w-3.5"></i>
                                </a>
                                <button type="button" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors js-delete" aria-label="Delete <?php echo e($user['name']); ?>">
                                    <i data-lucide="trash-2" class="h-3.5 w-3.5 text-rose-500"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr id="no-users-row" class="d-none">
                        <td colspan="5" class="p-6 text-center text-sm text-muted-foreground">No users match the current search.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="users-toast" class="users-toast alert shadow-card mb-0" role="status" aria-live="polite"></div>

<script>
    (() => {
        const search = document.getElementById('user-search');
        const count = document.getElementById('user-count');
        const emptyRow = document.getElementById('no-users-row');
        const toast = document.getElementById('users-toast');
        let toastTimer = null;

        function rows() {
            return Array.from(document.querySelectorAll('.user-row'));
        }

        function showToast(message, type = 'info') {
            clearTimeout(toastTimer);
            toast.textContent = message;
            toast.className = 'users-toast alert shadow-card mb-0 alert-' + (type === 'error' ? 'danger' : 'info');
            requestAnimationFrame(() => toast.classList.add('show'));
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
        }

        function filterRows() {
            const term = search.value.trim().toLowerCase();
            let visible = 0;

            rows().forEach((row) => {
                const match = row.dataset.search.includes(term);
                row.style.display = match ? '' : 'none';
                if (match) visible++;
            });

            count.textContent = visible;
            emptyRow.classList.toggle('d-none', visible > 0);
        }

        search.addEventListener('input', filterRows);

        document.addEventListener('click', (event) => {
            const editButton = event.target.closest('.js-edit');
            const deleteButton = event.target.closest('.js-delete');

            if (editButton) {
                showToast('Edit user');
            }

            if (deleteButton) {
                deleteButton.closest('.user-row').remove();
                filterRows();
                showToast('Deleted', 'error');
            }
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\users\index.blade.php ENDPATH**/ ?>