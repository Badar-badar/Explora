@extends('layouts.app')

@section('content')
@php
    $suggested = $suggested ?? collect();
    $formatPrice = fn ($n) => 'PKR ' . number_format($n);
    $initialQuery = request('q');
    $initialMessages = $initialQuery
        ? [['role' => 'user', 'text' => $initialQuery], ['role' => 'assistant'] + app(\App\Repositories\AiRecommendationRepository::class)->recommend($initialQuery)]
        : [['role' => 'assistant', 'text' => "Hi! I'm your mobile buying assistant. Tell me your budget and needs, or pick a suggested prompt below.", 'matches' => []]];
@endphp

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
            @foreach ($initialMessages as $message)
                <div class="ai-message-row {{ $message['role'] === 'user' ? 'user' : '' }}">
                    @if ($message['role'] === 'assistant')
                        <div class="ai-avatar"><i class="bi bi-stars"></i></div>
                    @endif

                    <div class="ai-message-body">
                        <div class="ai-bubble">{{ $message['text'] }}</div>
                        @if (!empty($message['matches']))
                            <div class="d-grid gap-2 mt-3">
                                @foreach ($message['matches'] as $mobile)
                                    <article class="ai-suggestion-card">
                                        <img src="{{ $mobile['image'] }}" alt="{{ $mobile['brand'] }} {{ $mobile['model'] }}">
                                        <div class="flex-fill min-w-0">
                                            <a href="{{ route('mobiles.show', ['slug' => $mobile['slug']]) }}" class="fw-medium d-block text-truncate hover:text-primary">{{ $mobile['brand'] }} {{ $mobile['model'] }}</a>
                                            <div class="text-xs text-muted">{{ $mobile['processor'] }}</div>
                                            <div class="mt-1 d-flex align-items-center gap-2 flex-wrap">
                                                <span class="text-sm fw-semibold text-primary">{{ $formatPrice($mobile['price']) }}</span>
                                                @foreach (array_slice($mobile['tags'], 0, 2) as $tag)
                                                    <span class="ai-tag">{{ $tag }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-primary compare-add-button" data-id="{{ $mobile['id'] }}">Compare</button>
                                    </article>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    @if ($message['role'] === 'user')
                        <div class="ai-avatar user"><i class="bi bi-person"></i></div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="mt-3 d-flex flex-wrap gap-2">
        @foreach ($suggested as $prompt)
            <button type="button" class="ai-prompt-chip" data-prompt="{{ $prompt->text }}" data-prompt-use-url="{{ route('ai.prompts.use', $prompt->slug) }}">{{ $prompt->text }}</button>
        @endforeach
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
        const mobileShowBase = @json(url('/mobiles'));
        const messages = document.querySelector('#aiMessages');
        const form = document.querySelector('#aiForm');
        const input = document.querySelector('#aiInput');

        function formatPrice(value) {
            return new Intl.NumberFormat('en-PK', { style: 'currency', currency: 'PKR', maximumFractionDigits: 0 }).format(value);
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

        async function send(text, usageUrl = null) {
            const trimmed = text.trim();
            if (!trimmed) return;
            if (usageUrl) {
                fetch(usageUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    credentials: 'same-origin',
                });
            }
            appendMessage('user', trimmed);
            input.value = '';
            history.replaceState(null, '', `${location.pathname}?q=${encodeURIComponent(trimmed)}`);
            const response = await fetch(@json(route('ai.recommend')), {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json',
                },
                credentials: 'same-origin',
                body: JSON.stringify({ query: trimmed }),
            });
            if (!response.ok || !response.headers.get('content-type')?.includes('application/json')) {
                appendMessage('assistant', 'I could not load recommendations just now. Please try again.');
                return;
            }
            const result = await response.json();
            appendMessage('assistant', result.text, result.matches);
            messages.parentElement.scrollIntoView({ block: 'end', behavior: 'smooth' });
        }

        form.addEventListener('submit', (event) => {
            event.preventDefault();
            send(input.value);
        });

        document.querySelectorAll('.ai-prompt-chip').forEach((button) => {
            button.addEventListener('click', () => send(button.dataset.prompt || '', button.dataset.promptUseUrl || null));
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
@endsection
