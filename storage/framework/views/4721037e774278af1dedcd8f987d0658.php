<?php
    $badgeStatus = $status ?? 'Active';
    $statusMap = [
        'Latest' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
        'Popular' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/50',
        'Upcoming' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
        'Discontinued' => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
        'Active' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/50',
        'Pending' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/50',
        'Blocked' => 'bg-rose-50 text-rose-700 ring-1 ring-rose-200/50',
    ];
    $badgeClass = $statusMap[$badgeStatus] ?? 'bg-slate-50 text-slate-700 ring-1 ring-slate-200/50';
?>
<span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium <?php echo e($badgeClass); ?>">
    <?php echo e($badgeStatus); ?>

</span>
<?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\partials\status-badge.blade.php ENDPATH**/ ?>