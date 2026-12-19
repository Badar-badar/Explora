<?php $__env->startSection('content'); ?>
<?php
    $settings = [
        'site_name' => 'MobileHub',
        'contact_email' => 'hello@mobilehub.example',
        'enable_ai' => true,
        'show_upcoming' => true,
    ];
?>

<style>
    :root {
        --foreground: #09090b;
        --card: #ffffff;
        --card-foreground: #09090b;
        --muted-foreground: #71717a;
        --accent: #f4f4f5;
        --accent-foreground: #18181b;
        --border: #e4e4e7;
        --input: #e4e4e7;
        --ring: #18181b;
        --primary-foreground: #ffffff;
    }

    .bg-card { background-color: var(--card); }
    .text-card-foreground { color: var(--card-foreground); }
    .text-muted-foreground { color: var(--muted-foreground); }
    .border-input { border-color: var(--input); }
    .shadow-card { box-shadow: 0 1px 2px rgb(15 23 42 / 0.05), 0 10px 30px -18px rgb(15 23 42 / 0.35); }
    .focus-ring:focus-visible { outline: 0; box-shadow: 0 0 0 1px var(--ring); }
    .settings-label { font-size: 0.875rem; font-weight: 500; line-height: 1; color: var(--foreground); }
    .settings-switch {
        position: relative;
        display: inline-flex;
        height: 1.25rem;
        width: 2.25rem;
        flex-shrink: 0;
        cursor: pointer;
        align-items: center;
        border-radius: 9999px;
        border: 2px solid transparent;
        background: var(--input);
        box-shadow: 0 1px 2px rgb(15 23 42 / 0.15);
        transition: background-color 160ms ease;
    }
    .settings-switch input { position: absolute; opacity: 0; pointer-events: none; }
    .settings-switch span {
        pointer-events: none;
        display: block;
        height: 1rem;
        width: 1rem;
        border-radius: 9999px;
        background: #ffffff;
        box-shadow: 0 2px 8px rgb(15 23 42 / 0.22);
        transform: translateX(0);
        transition: transform 160ms ease;
    }
    .settings-switch:has(input:checked) { background: var(--admin-primary); }
    .settings-switch:has(input:checked) span { transform: translateX(1rem); }
    .settings-toast {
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
    .settings-toast.show { transform: translateY(0); opacity: 1; }
</style>

<div>
    <h1 class="text-xl font-semibold mb-4">Settings</h1>

    <div class="rounded-xl border bg-card text-card-foreground shadow-card p-6 max-w-xl space-y-5">
        <div>
            <label for="site-name" class="settings-label">Site name</label>
            <input id="site-name" type="text" value="<?php echo e($settings['site_name']); ?>" class="mt-1 flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
        </div>

        <div>
            <label for="contact-email" class="settings-label">Contact email</label>
            <input id="contact-email" type="email" value="<?php echo e($settings['contact_email']); ?>" class="mt-1 flex h-9 w-full rounded-md border border-input bg-transparent px-3 py-1 text-base shadow-sm transition-colors placeholder:text-muted-foreground focus-ring md:text-sm">
        </div>

        <div class="flex items-center justify-between gap-4">
            <div>
                <label for="enable-ai" class="settings-label">Enable AI assistant</label>
                <p class="text-xs text-muted-foreground mb-0 mt-1">Show AI recommendation features to users</p>
            </div>
            <label class="settings-switch" aria-label="Enable AI assistant">
                <input id="enable-ai" type="checkbox" <?php if($settings['enable_ai']): echo 'checked'; endif; ?>>
                <span></span>
            </label>
        </div>

        <div class="flex items-center justify-between gap-4">
            <div>
                <label for="show-upcoming" class="settings-label">Show upcoming devices</label>
            </div>
            <label class="settings-switch" aria-label="Show upcoming devices">
                <input id="show-upcoming" type="checkbox" <?php if($settings['show_upcoming']): echo 'checked'; endif; ?>>
                <span></span>
            </label>
        </div>

        <button id="save-settings" type="button" class="inline-flex h-9 items-center justify-center gap-2 whitespace-nowrap rounded-md px-4 py-2 text-sm font-medium cursor-pointer transition-colors text-white shadow hover:opacity-95 focus-ring" style="background: var(--admin-primary);">
            Save changes
        </button>
    </div>
</div>

<div id="settings-toast" class="settings-toast alert alert-success shadow-card mb-0" role="status" aria-live="polite">Settings saved</div>

<script>
    (() => {
        const button = document.getElementById('save-settings');
        const toast = document.getElementById('settings-toast');
        let timer = null;

        button.addEventListener('click', () => {
            clearTimeout(timer);
            toast.classList.add('show');
            timer = setTimeout(() => toast.classList.remove('show'), 2200);
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\settings\index.blade.php ENDPATH**/ ?>