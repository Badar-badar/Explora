<?php $__env->startSection('content'); ?>
<?php
    $deviceImages = [
        'iPhone 15 Pro Max' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=120&h=120&q=80',
        'Galaxy S24 Ultra' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=120&h=120&q=80',
        'Pixel 8 Pro' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=120&h=120&q=80',
        'OnePlus 12' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=120&h=120&q=80',
        'Xiaomi 14 Pro' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=120&h=120&q=80',
        'Nothing Phone 2' => 'https://images.unsplash.com/photo-1546054454-aa26e2b734c7?auto=format&fit=crop&w=120&h=120&q=80',
    ];

    $comments = [
        ['id' => '1', 'device' => 'iPhone 15 Pro Max', 'user' => 'Ali Raza', 'avatar' => 'https://i.pravatar.cc/80?img=12', 'text' => 'Excellent phone, camera and battery are top notch.', 'rating' => 5, 'status' => 'Active', 'date' => '2h ago', 'likes' => 24],
        ['id' => '2', 'device' => 'Galaxy S24 Ultra', 'user' => 'Sara Khan', 'avatar' => 'https://i.pravatar.cc/80?img=32', 'text' => 'Battery lasts all day even with heavy use.', 'rating' => 4, 'status' => 'Pending', 'date' => '5h ago', 'likes' => 12],
        ['id' => '3', 'device' => 'Pixel 8 Pro', 'user' => 'Bilal Ahmed', 'avatar' => 'https://i.pravatar.cc/80?img=15', 'text' => 'Camera is amazing especially in low light.', 'rating' => 5, 'status' => 'Active', 'date' => '1d ago', 'likes' => 41],
        ['id' => '4', 'device' => 'OnePlus 12', 'user' => 'Zara Malik', 'avatar' => 'https://i.pravatar.cc/80?img=45', 'text' => 'Fast charging is a game changer honestly.', 'rating' => 5, 'status' => 'Active', 'date' => '1d ago', 'likes' => 18],
        ['id' => '5', 'device' => 'Xiaomi 14 Pro', 'user' => 'Hamza Iqbal', 'avatar' => 'https://i.pravatar.cc/80?img=8', 'text' => 'MIUI still needs work, but the hardware is great.', 'rating' => 3, 'status' => 'Pending', 'date' => '2d ago', 'likes' => 6],
        ['id' => '6', 'device' => 'Nothing Phone 2', 'user' => 'Anonymous', 'avatar' => 'https://i.pravatar.cc/80?img=68', 'text' => 'Spam link removed by moderator.', 'rating' => 1, 'status' => 'Blocked', 'date' => '3d ago', 'likes' => 0],
    ];

    $counts = [
        'total' => count($comments),
        'pending' => count(array_filter($comments, fn ($comment) => $comment['status'] === 'Pending')),
        'active' => count(array_filter($comments, fn ($comment) => $comment['status'] === 'Active')),
        'blocked' => count(array_filter($comments, fn ($comment) => $comment['status'] === 'Blocked')),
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
    .comments-toast {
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
    .comments-toast.show {
        transform: translateY(0);
        opacity: 1;
    }
</style>

<div>
    <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight mb-1">User Comments</h1>
            <p class="text-sm text-muted-foreground mb-0">Moderate reviews and discussions across all devices</p>
        </div>
    </div>

    <div class="grid gap-3 sm:grid-cols-4 mb-6">
        <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-xl text-white bg-gradient-to-br from-blue-500 to-indigo-600">
                <i data-lucide="message-square" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-xs text-muted-foreground uppercase tracking-wider">Total</div>
                <div class="text-2xl font-bold font-display" data-count="total"><?php echo e($counts['total']); ?></div>
            </div>
        </div>
        <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-xl text-white bg-gradient-to-br from-amber-400 to-orange-500">
                <i data-lucide="filter" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-xs text-muted-foreground uppercase tracking-wider">Pending</div>
                <div class="text-2xl font-bold font-display" data-count="pending"><?php echo e($counts['pending']); ?></div>
            </div>
        </div>
        <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-xl text-white bg-gradient-to-br from-emerald-500 to-teal-600">
                <i data-lucide="check" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-xs text-muted-foreground uppercase tracking-wider">Active</div>
                <div class="text-2xl font-bold font-display" data-count="active"><?php echo e($counts['active']); ?></div>
            </div>
        </div>
        <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card flex items-center gap-3">
            <div class="grid h-10 w-10 place-items-center rounded-xl text-white bg-gradient-to-br from-rose-500 to-pink-600">
                <i data-lucide="trash-2" class="h-5 w-5"></i>
            </div>
            <div>
                <div class="text-xs text-muted-foreground uppercase tracking-wider">Blocked</div>
                <div class="text-2xl font-bold font-display" data-count="blocked"><?php echo e($counts['blocked']); ?></div>
            </div>
        </div>
    </div>

    <div class="rounded-xl border bg-card text-card-foreground p-4 shadow-card">
        <div class="flex flex-wrap items-center gap-3 mb-4">
            <div class="relative flex-1 min-w-[220px]">
                <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground"></i>
                <input type="text" id="comment-search" placeholder="Search user, device, text..." class="flex h-9 w-full rounded-md border border-input bg-transparent pl-9 pr-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
            </div>
            <div class="relative w-[170px]">
                <i data-lucide="filter" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground pointer-events-none"></i>
                <select id="comment-status" class="flex h-9 w-full appearance-none items-center justify-between whitespace-nowrap rounded-md border border-input bg-transparent pl-9 pr-8 py-2 text-sm shadow-sm cursor-pointer focus-ring">
                    <option value="all">All statuses</option>
                    <option value="Pending">Pending</option>
                    <option value="Active">Approved</option>
                    <option value="Blocked">Blocked</option>
                </select>
                <i data-lucide="chevron-down" class="absolute right-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground pointer-events-none opacity-50"></i>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm min-w-[840px]">
                <thead class="bg-muted/50 text-left text-xs text-muted-foreground uppercase tracking-wider">
                    <tr>
                        <th class="p-3 font-medium">User</th>
                        <th class="p-3 font-medium">Device</th>
                        <th class="p-3 font-medium">Comment</th>
                        <th class="p-3 font-medium">Rating</th>
                        <th class="p-3 font-medium">Status</th>
                        <th class="p-3 font-medium">Date</th>
                        <th class="p-3 font-medium text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="comments-body">
                    <?php $__currentLoopData = $comments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $comment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $badgeClass = [
                                'Pending' => 'bg-amber-100 text-amber-800',
                                'Active' => 'bg-emerald-100 text-emerald-800',
                                'Blocked' => 'bg-rose-100 text-rose-800',
                            ][$comment['status']];
                        ?>
                        <tr class="comment-row border-t hover:bg-muted/30 align-top" data-id="<?php echo e($comment['id']); ?>" data-status="<?php echo e($comment['status']); ?>" data-search="<?php echo e(strtolower($comment['user'] . ' ' . $comment['device'] . ' ' . $comment['text'])); ?>">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <img src="<?php echo e($comment['avatar']); ?>" alt="" class="h-9 w-9 rounded-full ring-1 ring-border">
                                    <div>
                                        <div class="font-medium"><?php echo e($comment['user']); ?></div>
                                        <div class="text-xs text-muted-foreground inline-flex items-center gap-1"><i data-lucide="thumbs-up" class="h-3 w-3"></i><?php echo e($comment['likes']); ?></div>
                                    </div>
                                </div>
                            </td>
                            <td class="p-3">
                                <div class="flex items-center gap-2">
                                    <img src="<?php echo e($deviceImages[$comment['device']]); ?>" alt="" class="h-8 w-8 rounded object-cover">
                                    <div class="text-xs"><?php echo e($comment['device']); ?></div>
                                </div>
                            </td>
                            <td class="p-3 max-w-[320px]"><p class="line-clamp-2 text-muted-foreground mb-0"><?php echo e($comment['text']); ?></p></td>
                            <td class="p-3"><span class="inline-flex items-center gap-1"><i data-lucide="star" class="h-3.5 w-3.5 fill-amber-400 text-amber-400"></i><?php echo e($comment['rating']); ?></span></td>
                            <td class="p-3"><span class="comment-status-badge inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium <?php echo e($badgeClass); ?>"><?php echo e($comment['status']); ?></span></td>
                            <td class="p-3 text-xs text-muted-foreground"><?php echo e($comment['date']); ?></td>
                            <td class="p-3 text-right whitespace-nowrap">
                                <button type="button" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors js-reply" aria-label="Reply to <?php echo e($comment['user']); ?>"><i data-lucide="reply" class="h-3.5 w-3.5"></i></button>
                                <button type="button" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors js-approve" aria-label="Approve <?php echo e($comment['user']); ?> comment"><i data-lucide="check" class="h-3.5 w-3.5 text-emerald-600"></i></button>
                                <button type="button" class="inline-flex h-8 items-center justify-center rounded-md px-3 text-xs font-medium hover:bg-accent hover:text-accent-foreground transition-colors js-delete" aria-label="Delete <?php echo e($comment['user']); ?> comment"><i data-lucide="trash-2" class="h-3.5 w-3.5 text-rose-500"></i></button>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <tr id="no-comments-row" class="d-none"><td colspan="7" class="p-6 text-center text-sm text-muted-foreground">No comments match the current filters.</td></tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="comments-toast" class="comments-toast alert shadow-card mb-0" role="status" aria-live="polite"></div>

<script>
    (() => {
        const search = document.getElementById('comment-search');
        const status = document.getElementById('comment-status');
        const emptyRow = document.getElementById('no-comments-row');
        const toast = document.getElementById('comments-toast');
        let toastTimer = null;

        function rows() {
            return Array.from(document.querySelectorAll('.comment-row'));
        }

        function badgeClass(value) {
            return {
                Pending: 'bg-amber-100 text-amber-800',
                Active: 'bg-emerald-100 text-emerald-800',
                Blocked: 'bg-rose-100 text-rose-800',
            }[value] || 'bg-zinc-100 text-zinc-800';
        }

        function showToast(message, type = 'info') {
            clearTimeout(toastTimer);
            toast.textContent = message;
            toast.className = 'comments-toast alert shadow-card mb-0 alert-' + (type === 'error' ? 'danger' : type === 'success' ? 'success' : 'info');
            requestAnimationFrame(() => toast.classList.add('show'));
            toastTimer = setTimeout(() => toast.classList.remove('show'), 2200);
        }

        function updateCounts() {
            const allRows = rows();
            const counts = {
                total: allRows.length,
                pending: allRows.filter((row) => row.dataset.status === 'Pending').length,
                active: allRows.filter((row) => row.dataset.status === 'Active').length,
                blocked: allRows.filter((row) => row.dataset.status === 'Blocked').length,
            };

            Object.entries(counts).forEach(([key, value]) => {
                const target = document.querySelector(`[data-count="${key}"]`);
                if (target) target.textContent = value;
            });
        }

        function filterRows() {
            const term = search.value.trim().toLowerCase();
            const selected = status.value;
            let visible = 0;

            rows().forEach((row) => {
                const matchesSearch = row.dataset.search.includes(term);
                const matchesStatus = selected === 'all' || row.dataset.status === selected;
                const show = matchesSearch && matchesStatus;
                row.style.display = show ? '' : 'none';
                if (show) visible++;
            });

            emptyRow.classList.toggle('d-none', visible > 0);
        }

        function approve(row) {
            row.dataset.status = 'Active';
            const badge = row.querySelector('.comment-status-badge');
            badge.textContent = 'Active';
            badge.className = 'comment-status-badge inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ' + badgeClass('Active');
            updateCounts();
            filterRows();
            showToast('Approved', 'success');
        }

        search.addEventListener('input', filterRows);
        status.addEventListener('change', filterRows);

        document.addEventListener('click', (event) => {
            const reply = event.target.closest('.js-reply');
            const approveButton = event.target.closest('.js-approve');
            const deleteButton = event.target.closest('.js-delete');

            if (reply) {
                showToast('Reply', 'info');
            }

            if (approveButton) {
                approve(approveButton.closest('.comment-row'));
            }

            if (deleteButton) {
                deleteButton.closest('.comment-row').remove();
                updateCounts();
                filterRows();
                showToast('Deleted', 'error');
            }
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/admin/comments/index.blade.php ENDPATH**/ ?>