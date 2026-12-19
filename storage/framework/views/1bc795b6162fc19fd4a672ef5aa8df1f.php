<?php
    $brandsList = [
        "Apple","Samsung","Xiaomi","Redmi","Poco","Oppo","Vivo","Realme",
        "OnePlus","Infinix","Tecno","Motorola","Google Pixel","Honor","Huawei","Nothing",
    ];
?>

<?php $__env->startSection('content'); ?>
<form action="/admin/mobiles" method="GET" onsubmit="alert('Created Mobile (mock)'); window.location.href='/admin/mobiles'; return false;" class="space-y-6">
    <!-- Form Header -->
    <div class="flex items-center gap-3">
        <a href="/admin/mobiles" class="inline-flex h-9 w-9 items-center justify-center rounded-xl hover:bg-zinc-100 transition text-zinc-600 border border-zinc-200 bg-white">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
        </a>
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-zinc-900">Add Mobile</h1>
            <p class="text-sm text-zinc-500">Create a new device listing</p>
        </div>
        <div class="ml-auto">
            <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
                <i data-lucide="save" class="h-4 w-4"></i> Save Device
            </button>
        </div>
    </div>

    <!-- Basic Information Form Section -->
    <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-zinc-950 text-base">Basic information</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Identity and marketing copy</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Brand</label>
                <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                    <option value="">Select brand</option>
                    <?php $__currentLoopData = $brandsList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($b); ?>"><?php echo e($b); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Model</label>
                <input type="text" placeholder="e.g. Galaxy S25 Ultra" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Slug</label>
                <input type="text" placeholder="samsung-galaxy-s25-ultra" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Status</label>
                <select class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
                    <option value="Latest">Latest</option>
                    <option value="Popular">Popular</option>
                    <option value="Upcoming">Upcoming</option>
                    <option value="Discontinued">Discontinued</option>
                </select>
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Short description</label>
                <textarea rows="3" placeholder="One-line marketing summary" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300"></textarea>
            </div>
        </div>
    </div>

    <!-- Pricing Section -->
    <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-zinc-950 text-base">Pricing</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Local currency values</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Current price</label>
                <input type="number" placeholder="49999" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Old price</label>
                <input type="number" placeholder="54999" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Currency</label>
                <input type="text" value="PKR" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Warranty</label>
                <input type="text" placeholder="1 year official" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
        </div>
    </div>

    <!-- Specifications Section -->
    <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-zinc-950 text-base">Specifications</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Core hardware details</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Processor</label>
                <input type="text" placeholder="Snapdragon 8 Gen 3" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">GPU</label>
                <input type="text" placeholder="Adreno 750" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">RAM (GB)</label>
                <input type="number" placeholder="12" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Storage (GB)</label>
                <input type="number" placeholder="256" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Display size</label>
                <input type="text" placeholder="6.7 inches" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Battery (mAh)</label>
                <input type="number" placeholder="5000" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Rear camera</label>
                <input type="text" placeholder="50MP + 12MP + 10MP" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div>
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Front camera</label>
                <input type="text" placeholder="32MP" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
        </div>
    </div>

    <!-- Media Section -->
    <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-zinc-950 text-base">Media</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Product imagery</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Primary image URL</label>
                <input type="text" placeholder="https://..." class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Gallery URLs (comma separated)</label>
                <textarea rows="3" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300"></textarea>
            </div>
        </div>
    </div>

    <!-- SEO Section -->
    <div class="rounded-2xl border border-zinc-100 bg-white p-6 shadow-sm">
        <div class="mb-5">
            <h3 class="font-bold text-zinc-950 text-base">SEO</h3>
            <p class="text-xs text-zinc-400 mt-0.5">Search visibility</p>
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Meta title</label>
                <input type="text" class="flex h-9 w-full rounded-xl border border-zinc-200 bg-transparent px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300">
            </div>
            <div class="sm:col-span-2">
                <label class="mb-1.5 block text-xs font-semibold text-zinc-400 uppercase tracking-widest">Meta description</label>
                <textarea rows="3" class="flex w-full rounded-xl border border-zinc-200 bg-transparent px-3.5 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-zinc-300"></textarea>
            </div>
        </div>
    </div>

    <!-- Cancel and Submit Footer -->
    <div class="flex justify-end gap-2">
        <a href="/admin/mobiles" class="inline-flex items-center justify-center px-4 py-2 rounded-xl text-sm font-semibold text-zinc-700 bg-white border border-zinc-200 hover:bg-zinc-50 transition text-decoration-none">
            Cancel
        </a>
        <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-sm font-semibold text-white bg-zinc-900 hover:bg-zinc-800 shadow-sm transition border-0">
            <i data-lucide="save" class="h-4 w-4"></i> Save Device
        </button>
    </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('admin.layout.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views\admin\mobiles\create.blade.php ENDPATH**/ ?>