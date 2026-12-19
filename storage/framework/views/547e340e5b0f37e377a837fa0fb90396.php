<?php $__env->startSection('content'); ?>
<?php
    $mobiles = [
        ['id' => '1', 'brand' => 'Apple', 'model' => 'iPhone 15 Pro Max', 'slug' => 'apple-iphone-15-pro-max', 'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 459999, 'currency' => 'PKR', 'processor' => 'Apple A17 Pro', 'refreshRate' => 120, 'rearCamera' => '48MP + 12MP + 12MP', 'battery' => 4441, 'rating' => 4.9, 'popularity' => 96, 'tags' => ['Premium', 'Camera']],
        ['id' => '2', 'brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'slug' => 'samsung-galaxy-s24-ultra', 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 419999, 'currency' => 'PKR', 'processor' => 'Snapdragon 8 Gen 3', 'refreshRate' => 120, 'rearCamera' => '200MP + 12MP + 10MP', 'battery' => 5000, 'rating' => 4.8, 'popularity' => 98, 'tags' => ['Premium', 'Business']],
        ['id' => '3', 'brand' => 'Google Pixel', 'model' => 'Pixel 8 Pro', 'slug' => 'google-pixel-pixel-8-pro', 'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 269999, 'currency' => 'PKR', 'processor' => 'Tensor G3', 'refreshRate' => 120, 'rearCamera' => '50MP + 48MP + 48MP', 'battery' => 5050, 'rating' => 4.7, 'popularity' => 91, 'tags' => ['Camera', 'Premium']],
        ['id' => '4', 'brand' => 'OnePlus', 'model' => '12', 'slug' => 'oneplus-12', 'image' => 'https://images.unsplash.com/photo-1567581935884-3349723552ca?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 259999, 'currency' => 'PKR', 'processor' => 'Snapdragon 8 Gen 3', 'refreshRate' => 120, 'rearCamera' => '50MP + 64MP + 48MP', 'battery' => 5400, 'rating' => 4.6, 'popularity' => 94, 'tags' => ['Gaming', 'Battery']],
        ['id' => '5', 'brand' => 'Xiaomi', 'model' => '14 Pro', 'slug' => 'xiaomi-14-pro', 'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 224999, 'currency' => 'PKR', 'processor' => 'Snapdragon 8 Gen 3', 'refreshRate' => 120, 'rearCamera' => '50MP + 50MP + 50MP', 'battery' => 4880, 'rating' => 4.5, 'popularity' => 89, 'tags' => ['Camera', 'Gaming']],
        ['id' => '6', 'brand' => 'Vivo', 'model' => 'V30 Pro', 'slug' => 'vivo-v30-pro', 'image' => 'https://images.unsplash.com/photo-1585060544812-6b45742d762f?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 159999, 'currency' => 'PKR', 'processor' => 'Dimensity 8200', 'refreshRate' => 120, 'rearCamera' => '50MP + 50MP + 50MP', 'battery' => 5000, 'rating' => 4.4, 'popularity' => 86, 'tags' => ['Camera', 'Student']],
        ['id' => '7', 'brand' => 'Poco', 'model' => 'X6 Pro', 'slug' => 'poco-x6-pro', 'image' => 'https://images.unsplash.com/photo-1616348436168-de43ad0db179?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 109999, 'currency' => 'PKR', 'processor' => 'Dimensity 8300', 'refreshRate' => 120, 'rearCamera' => '64MP + 8MP + 2MP', 'battery' => 5000, 'rating' => 4.3, 'popularity' => 88, 'tags' => ['Gaming', 'Budget']],
        ['id' => '8', 'brand' => 'Redmi', 'model' => 'Note 13', 'slug' => 'redmi-note-13', 'image' => 'https://images.unsplash.com/photo-1533228876829-65c94e7b5025?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 39999, 'currency' => 'PKR', 'processor' => 'Snapdragon 685', 'refreshRate' => 120, 'rearCamera' => '108MP + 8MP + 2MP', 'battery' => 5000, 'rating' => 4.1, 'popularity' => 82, 'tags' => ['Budget', 'Student']],
        ['id' => '9', 'brand' => 'Realme', 'model' => 'Narzo 70', 'slug' => 'realme-narzo-70', 'image' => 'https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?auto=format&fit=crop&w=600&h=800&q=80', 'price' => 36999, 'currency' => 'PKR', 'processor' => 'Dimensity 7050', 'refreshRate' => 120, 'rearCamera' => '50MP + 2MP', 'battery' => 5000, 'rating' => 4.0, 'popularity' => 84, 'tags' => ['Budget', 'Battery']],
    ];

    $suggested = ['Best phone under 50,000', 'Best gaming phone', 'Compare iPhone vs Samsung', 'Best camera phone', 'Best battery phone', 'Best phone for students'];
    $formatPrice = fn ($n) => 'PKR ' . number_format($n);

    $recommend = function (string $query) use ($mobiles, $formatPrice) {
        $q = strtolower($query);
        preg_match('/(\d{2,7})/', $q, $matches);
        $budget = isset($matches[1]) ? (int) $matches[1] : null;
        $list = collect($mobiles);
        $category = 'general';

        if (preg_match('/gaming|game/', $q)) {
            $list = $list->filter(fn ($mobile) => in_array('Gaming', $mobile['tags']) || $mobile['refreshRate'] >= 120);
            $category = 'gaming';
        } elseif (preg_match('/camera|photo/', $q)) {
            $list = $list->filter(fn ($mobile) => in_array('Camera', $mobile['tags']) || (int) $mobile['rearCamera'] >= 50);
            $category = 'camera';
        } elseif (preg_match('/battery|endurance/', $q)) {
            $list = $list->filter(fn ($mobile) => $mobile['battery'] >= 4500 || in_array('Battery', $mobile['tags']));
            $category = 'battery';
        } elseif (preg_match('/student|budget|cheap|affordable/', $q)) {
            $list = $list->filter(fn ($mobile) => $mobile['price'] < 60000 || in_array('Student', $mobile['tags']) || in_array('Budget', $mobile['tags']));
            $category = 'budget';
        } elseif (preg_match('/business|work/', $q)) {
            $list = $list->filter(fn ($mobile) => in_array('Business', $mobile['tags']) || in_array('Premium', $mobile['tags']));
            $category = 'business';
        } elseif (preg_match('/iphone|apple/', $q)) {
            $list = $list->filter(fn ($mobile) => $mobile['brand'] === 'Apple');
        } elseif (preg_match('/samsung|galaxy/', $q)) {
            $list = $list->filter(fn ($mobile) => $mobile['brand'] === 'Samsung');
        }

        if ($budget) {
            $list = $list->filter(fn ($mobile) => $mobile['price'] <= $budget);
        }

        $matches = $list->sortByDesc(fn ($mobile) => $mobile['rating'] + ($mobile['popularity'] / 100))->take(3)->values()->all();
        $text = count($matches)
            ? 'Here are my top picks for ' . ($category === 'general' ? 'your query' : "the best {$category} phones") . ($budget ? ' under ' . $formatPrice($budget) : '') . ':'
            : "I couldn't find matches. Try broadening your budget or category.";

        return ['text' => $text, 'matches' => $matches];
    };

    $initialQuery = request('q');
    $initialMessages = $initialQuery
        ? [['role' => 'user', 'text' => $initialQuery], ['role' => 'assistant'] + $recommend($initialQuery)]
        : [['role' => 'assistant', 'text' => "Hi! I'm your mobile buying assistant. Tell me your budget and needs, or pick a suggested prompt below.", 'matches' => []]];
?>

<style>
    .ai-static-page { max-width: 48rem; }
    .ai-title-kicker { display: inline-flex; align-items: center; gap: 0.25rem; color: var(--muted); font-size: 0.75rem; }
    .ai-chat-card { min-height: 380px; border: 1px solid var(--border); border-radius: 0.75rem; background: #fff; box-shadow: var(--shadow-soft); padding: 1rem; }
    .ai-message-row { display: flex; gap: 0.75rem; }
    .ai-message-row.user { justify-content: flex-end; }
    .ai-avatar { display: grid; width: 2rem; height: 2rem; place-items: center; flex: 0 0 2rem; border-radius: 999px; background: var(--primary); color: #fff; }
    .ai-avatar.user { background: var(--muted-bg); color: var(--foreground); }
    .ai-message-body { max-width: 80%; }
    .ai-bubble { border-radius: 1rem; background: var(--muted-bg); color: var(--foreground); font-size: 0.875rem; padding: 0.65rem 1rem; }
    .ai-message-row.user .ai-bubble { background: var(--primary); color: #fff; }
    .ai-suggestion-card { display: flex; align-items: center; gap: 0.75rem; border: 1px solid var(--border); border-radius: 0.75rem; background: #fff; box-shadow: var(--shadow-soft); padding: 0.75rem; }
    .ai-suggestion-card img { width: 3rem; height: 3.5rem; border-radius: 0.45rem; object-fit: cover; }
    .ai-tag { display: inline-flex; align-items: center; border: 1px solid var(--border); border-radius: 0.45rem; color: var(--foreground); font-size: 0.625rem; font-weight: 700; line-height: 1; padding: 0.2rem 0.45rem; }
    .ai-prompt-chip { border: 1px solid var(--border); border-radius: 999px; background: #fff; color: var(--foreground); font-size: 0.75rem; padding: 0.42rem 0.75rem; transition: 160ms ease; }
    .ai-prompt-chip:hover { background: var(--muted-bg); }
    .ai-input { height: 2.75rem; border-color: var(--border); border-radius: 0.45rem; background: transparent; box-shadow: 0 6px 16px -15px rgba(25, 20, 45, 0.3); font-size: 1rem; }
    .ai-send-button { width: 3rem; height: 2.75rem; border: 0; border-radius: 0.45rem; background: var(--primary); color: #fff; box-shadow: 0 14px 24px -15px rgba(109, 74, 255, 0.9); }
    @media (max-width: 575.98px) {
        .ai-message-body { max-width: calc(100% - 2.75rem); }
        .ai-suggestion-card { align-items: flex-start; }
    }
</style>

<section class="container-page ai-static-page py-12">
    <div class="text-center mb-4 mb-md-5">
        <div class="ai-title-kicker"><i class="bi bi-stars"></i> AI Assistant</div>
        <h1 class="h3 fw-semibold mt-1 mb-0">Get instant mobile recommendations</h1>
    </div>

    <div class="ai-chat-card">
        <div id="aiMessages" class="d-grid gap-4">
            <?php $__currentLoopData = $initialMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="ai-message-row <?php echo e($message['role'] === 'user' ? 'user' : ''); ?>">
                    <?php if($message['role'] === 'assistant'): ?>
                        <div class="ai-avatar"><i class="bi bi-stars"></i></div>
                    <?php endif; ?>

                    <div class="ai-message-body">
                        <div class="ai-bubble"><?php echo e($message['text']); ?></div>
                        <?php if(!empty($message['matches'])): ?>
                            <div class="d-grid gap-2 mt-3">
                                <?php $__currentLoopData = $message['matches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mobile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <article class="ai-suggestion-card">
                                        <img src="<?php echo e($mobile['image']); ?>" alt="<?php echo e($mobile['brand']); ?> <?php echo e($mobile['model']); ?>">
                                        <div class="flex-fill min-w-0">
                                            <a href="<?php echo e(route('mobiles.show', ['slug' => $mobile['slug']])); ?>" class="fw-medium d-block text-truncate hover:text-primary"><?php echo e($mobile['brand']); ?> <?php echo e($mobile['model']); ?></a>
                                            <div class="text-xs text-muted"><?php echo e($mobile['processor']); ?></div>
                                            <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
                                                <span class="text-sm fw-semibold text-primary"><?php echo e($formatPrice($mobile['price'])); ?></span>
                                                <?php $__currentLoopData = array_slice($mobile['tags'], 0, 2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tag): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <span class="ai-tag"><?php echo e($tag); ?></span>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary compare-add-button" data-id="<?php echo e($mobile['id']); ?>">Compare</button>
                                    </article>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <?php if($message['role'] === 'user'): ?>
                        <div class="ai-avatar user"><i class="bi bi-person"></i></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="mt-3 d-flex flex-wrap gap-2">
        <?php $__currentLoopData = $suggested; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prompt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button" class="ai-prompt-chip" data-prompt="<?php echo e($prompt); ?>"><?php echo e($prompt); ?></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <form id="aiForm" class="mt-4 d-flex gap-2">
        <input id="aiInput" type="text" class="form-control ai-input" placeholder="Ask anything... e.g. best camera phone under 80,000" autocomplete="off">
        <button type="submit" class="ai-send-button d-inline-flex align-items-center justify-content-center" aria-label="Send">
            <i class="bi bi-send-fill"></i>
        </button>
    </form>
</section>

<script>
    (() => {
        const mobiles = <?php echo json_encode($mobiles, 15, 512) ?>;
        const mobileShowBase = <?php echo json_encode(url('/mobiles'), 15, 512) ?>;
        const messages = document.querySelector('#aiMessages');
        const form = document.querySelector('#aiForm');
        const input = document.querySelector('#aiInput');

        function formatPrice(value) {
            return new Intl.NumberFormat('en-PK', { style: 'currency', currency: 'PKR', maximumFractionDigits: 0 }).format(value);
        }

        function recommend(query) {
            const q = query.toLowerCase();
            const priceMatch = q.match(/(\d{2,7})/);
            const budget = priceMatch ? parseInt(priceMatch[1], 10) : null;
            let list = [...mobiles];
            let category = 'general';

            if (/gaming|game/.test(q)) {
                list = list.filter((mobile) => mobile.tags.includes('Gaming') || mobile.refreshRate >= 120);
                category = 'gaming';
            } else if (/camera|photo/.test(q)) {
                list = list.filter((mobile) => mobile.tags.includes('Camera') || parseInt(mobile.rearCamera, 10) >= 50);
                category = 'camera';
            } else if (/battery|endurance/.test(q)) {
                list = list.filter((mobile) => mobile.battery >= 4500 || mobile.tags.includes('Battery'));
                category = 'battery';
            } else if (/student|budget|cheap|affordable/.test(q)) {
                list = list.filter((mobile) => mobile.price < 60000 || mobile.tags.includes('Student') || mobile.tags.includes('Budget'));
                category = 'budget';
            } else if (/business|work/.test(q)) {
                list = list.filter((mobile) => mobile.tags.includes('Business') || mobile.tags.includes('Premium'));
                category = 'business';
            } else if (/iphone|apple/.test(q)) {
                list = list.filter((mobile) => mobile.brand === 'Apple');
            } else if (/samsung|galaxy/.test(q)) {
                list = list.filter((mobile) => mobile.brand === 'Samsung');
            }

            if (budget) list = list.filter((mobile) => mobile.price <= budget);
            list = list.sort((a, b) => (b.rating - a.rating) + ((b.popularity - a.popularity) / 100)).slice(0, 3);

            return {
                text: list.length
                    ? `Here are my top picks for ${category === 'general' ? 'your query' : `the best ${category} phones`}${budget ? ` under ${formatPrice(budget)}` : ''}:`
                    : "I couldn't find matches. Try broadening your budget or category.",
                matches: list
            };
        }

        function escapeHtml(value) {
            return String(value).replace(/[&<>"']/g, (char) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[char]));
        }

        function suggestionCard(mobile) {
            const tags = mobile.tags.slice(0, 2).map((tag) => `<span class="ai-tag">${escapeHtml(tag)}</span>`).join('');
            return `
                <article class="ai-suggestion-card">
                    <img src="${escapeHtml(mobile.image)}" alt="${escapeHtml(`${mobile.brand} ${mobile.model}`)}">
                    <div class="flex-fill min-w-0">
                        <a href="${mobileShowBase}/${encodeURIComponent(mobile.slug)}" class="fw-medium d-block text-truncate hover:text-primary">${escapeHtml(`${mobile.brand} ${mobile.model}`)}</a>
                        <div class="text-xs text-muted">${escapeHtml(mobile.processor)}</div>
                        <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
                            <span class="text-sm fw-semibold text-primary">${formatPrice(mobile.price)}</span>${tags}
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary compare-add-button" data-id="${escapeHtml(mobile.id)}">Compare</button>
                </article>
            `;
        }

        function appendMessage(role, text, matches = []) {
            const isUser = role === 'user';
            const suggestions = matches.length ? `<div class="d-grid gap-2 mt-3">${matches.map(suggestionCard).join('')}</div>` : '';
            messages.insertAdjacentHTML('beforeend', `
                <div class="ai-message-row ${isUser ? 'user' : ''}">
                    ${isUser ? '' : '<div class="ai-avatar"><i class="bi bi-stars"></i></div>'}
                    <div class="ai-message-body"><div class="ai-bubble">${escapeHtml(text)}</div>${suggestions}</div>
                    ${isUser ? '<div class="ai-avatar user"><i class="bi bi-person"></i></div>' : ''}
                </div>
            `);
        }

        function send(text) {
            const trimmed = text.trim();
            if (!trimmed) return;
            const result = recommend(trimmed);
            appendMessage('user', trimmed);
            appendMessage('assistant', result.text, result.matches);
            input.value = '';
            history.replaceState(null, '', `${location.pathname}?q=${encodeURIComponent(trimmed)}`);
            messages.parentElement.scrollIntoView({ block: 'end', behavior: 'smooth' });
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            send(input.value);
        });

        document.querySelectorAll('.ai-prompt-chip').forEach((button) => {
            button.addEventListener('click', () => send(button.dataset.prompt || ''));
        });

        document.addEventListener('click', (event) => {
            const button = event.target.closest('.compare-add-button');
            if (!button) return;
            const current = JSON.parse(localStorage.getItem('compare_ids') || '[]');
            if (!current.includes(button.dataset.id)) {
                localStorage.setItem('compare_ids', JSON.stringify([...current, button.dataset.id].slice(0, 4)));
            }
            button.textContent = 'Added';
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\explora\resources\views/pages/ai.blade.php ENDPATH**/ ?>