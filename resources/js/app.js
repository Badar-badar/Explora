const formatPrice = (value) => `PKR ${Number(value).toLocaleString()}`;
const updateRange = (range) => {
    const min = Number.isFinite(Number(range.min)) ? Number(range.min) : 0;
    const max = Number.isFinite(Number(range.max)) ? Number(range.max) : 100;
    const value = Number.isFinite(Number(range.value)) ? Number(range.value) : min;
    const span = max - min;
    const progress = span === 0 ? 0 : Math.min(100, Math.max(0, ((value - min) / span) * 100));
    range.style.setProperty('--range-progress', `${progress}%`);

    const label = range.closest('[data-filter-form]')?.querySelector('[data-price-label]');
    if (label) {
        label.textContent = formatPrice(value);
    }
};

document.querySelectorAll('[data-filter-price]').forEach((range) => {
    updateRange(range);
    range.addEventListener('input', () => updateRange(range));
});

document.querySelectorAll('[data-auto-submit]').forEach((field) => {
    field.addEventListener('change', () => field.form?.requestSubmit());
});

document.querySelectorAll('[data-auto-submit-on-release]').forEach((field) => {
    field.addEventListener('change', () => field.form?.requestSubmit());
});

const compareLimit = 4;
const compareKey = 'explora.comparePhones';

const readCompareItems = () => {
    try {
        const items = JSON.parse(localStorage.getItem(compareKey) || '[]');
        return Array.isArray(items) ? items.filter((item) => item?.slug).slice(0, compareLimit) : [];
    } catch {
        return [];
    }
};

const writeCompareItems = (items) => {
    try {
        localStorage.setItem(compareKey, JSON.stringify(items.slice(0, compareLimit)));
    } catch {
        return;
    }
};

const compareUrl = (items) => {
    const params = new URLSearchParams();
    items.slice(0, compareLimit).forEach((item) => params.append('phones[]', item.slug));
    const query = params.toString();
    return query ? `/compare?${query}` : '/compare';
};

const ensureCompareTray = () => {
    let tray = document.querySelector('[data-compare-tray]');

    if (tray) {
        return tray;
    }

    tray = document.createElement('div');
    tray.className = 'compare-tray';
    tray.dataset.compareTray = '';
    tray.innerHTML = `
        <div class="compare-tray-inner">
            <strong data-compare-tray-title>Compare (0/4)</strong>
            <div class="compare-tray-items" data-compare-tray-items></div>
            <button type="button" class="compare-tray-clear" data-compare-clear>Clear</button>
            <a href="/compare" class="btn btn-explora compare-tray-action" data-compare-tray-action>Compare</a>
        </div>
    `;
    document.body.appendChild(tray);

    tray.querySelector('[data-compare-clear]')?.addEventListener('click', () => {
        writeCompareItems([]);
        renderCompareState();
    });

    return tray;
};

const syncCompareCheckboxes = (items) => {
    const slugs = new Set(items.map((item) => item.slug));

    document.querySelectorAll('[data-compare-toggle]').forEach((field) => {
        field.checked = slugs.has(field.dataset.slug);
    });
};

const renderCompareState = () => {
    const items = readCompareItems();
    const link = compareUrl(items);

    document.querySelectorAll('[data-compare-count]').forEach((badge) => {
        badge.textContent = String(items.length);
    });

    document.querySelectorAll('[data-compare-link]').forEach((anchor) => {
        anchor.href = link;
    });

    syncCompareCheckboxes(items);

    const tray = ensureCompareTray();
    const trayItems = tray.querySelector('[data-compare-tray-items]');
    const title = tray.querySelector('[data-compare-tray-title]');
    const action = tray.querySelector('[data-compare-tray-action]');

    tray.classList.toggle('is-visible', items.length > 0);

    if (title) {
        title.textContent = `Compare (${items.length}/4)`;
    }

    if (action) {
        action.href = link;
        action.classList.toggle('disabled', items.length === 0);
    }

    if (trayItems) {
        trayItems.innerHTML = items.map((item) => `
            <span class="compare-tray-chip">
                <img src="${escapeHtml(item.image)}" alt="">
                <span>
                    <strong>${escapeHtml(item.name)}</strong>
                    <small>${escapeHtml(item.brand)}</small>
                </span>
                <button type="button" aria-label="Remove ${escapeHtml(item.name)}" data-compare-remove="${escapeHtml(item.slug)}">
                    <i class="bi bi-x"></i>
                </button>
            </span>
        `).join('');

        trayItems.querySelectorAll('[data-compare-remove]').forEach((button) => {
            button.addEventListener('click', () => {
                writeCompareItems(readCompareItems().filter((item) => item.slug !== button.dataset.compareRemove));
                renderCompareState();
            });
        });
    }
};

document.querySelectorAll('[data-compare-current]').forEach((holder) => {
    try {
        const items = JSON.parse(holder.dataset.compareCurrent || '[]');
        const queryKeys = Array.from(new URLSearchParams(window.location.search).keys());
        const hasQuerySelection = queryKeys.some((key) => key === 'phones' || key === 'phones[]' || key.startsWith('phones['));
        const savedItems = readCompareItems();

        if (items.length) {
            writeCompareItems(items);
            return;
        }

        if (!hasQuerySelection && savedItems.length) {
            window.location.replace(compareUrl(savedItems));
            return;
        }

        writeCompareItems([]);
    } catch {
        writeCompareItems([]);
    }
});

document.querySelectorAll('[data-compare-toggle]').forEach((field) => {
    field.addEventListener('change', () => {
        const items = readCompareItems();
        const item = {
            slug: field.dataset.slug,
            name: field.dataset.name,
            brand: field.dataset.brand,
            image: field.dataset.image,
        };

        if (field.checked) {
            if (items.some((selected) => selected.slug === item.slug)) {
                renderCompareState();
                return;
            }

            if (items.length >= compareLimit) {
                field.checked = false;
                renderCompareState();
                return;
            }

            writeCompareItems([...items, item]);
            renderCompareState();
            return;
        }

        writeCompareItems(items.filter((selected) => selected.slug !== item.slug));
        renderCompareState();
    });
});

renderCompareState();

document.querySelectorAll('[data-notify-phone]').forEach((button) => {
    button.addEventListener('click', () => {
        const toastElement = document.getElementById('notifyToast');
        const message = document.querySelector('[data-notify-toast-message]');

        if (!toastElement || !window.bootstrap?.Toast) {
            return;
        }

        if (message) {
            message.textContent = `We'll notify you when ${button.dataset.notifyPhone} launches`;
        }

        window.bootstrap.Toast.getOrCreateInstance(toastElement).show();
    });
});

document.querySelectorAll('[data-header-search]').forEach((search) => {
    const input = search.querySelector('[data-header-search-input]');
    const results = search.querySelector('[data-header-search-results]');
    const askAiLinks = document.querySelectorAll('[data-ask-ai-link]');

    if (!input || !results) {
        return;
    }

    let phones = [];

    try {
        phones = JSON.parse(search.dataset.phones || '[]');
    } catch {
        phones = [];
    }

    const escapeHtml = (value) => String(value).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[char]));

    const renderResults = (items) => {
        if (!items.length) {
            results.innerHTML = '<div class="search-empty">No phones found</div>';
            return;
        }

        results.innerHTML = items.map((phone) => `
            <a href="${escapeHtml(phone.url)}" class="search-result" data-search-result>
                <img src="${escapeHtml(phone.image)}" alt="${escapeHtml(phone.name)}">
                <span class="min-w-0">
                    <span class="d-block text-sm fw-semibold text-truncate">${escapeHtml(phone.name)}</span>
                    <span class="d-block text-xs text-muted text-truncate">${escapeHtml(phone.meta)}</span>
                </span>
            </a>
        `).join('');
    };

    const getMatches = () => {
        const query = input.value.trim().toLowerCase();

        if (!query) {
            return phones.slice(0, 5);
        }

        return phones
            .filter((phone) => `${phone.name} ${phone.brand} ${phone.model} ${phone.meta}`.toLowerCase().includes(query))
            .slice(0, 6);
    };

    const syncAskAiLinks = () => {
        const query = input.value.trim();
        askAiLinks.forEach((link) => {
            const base = link.href.split('?')[0];
            link.href = query ? `${base}?q=${encodeURIComponent(query)}` : base;
        });
    };

    input.addEventListener('input', () => {
        renderResults(getMatches());
        syncAskAiLinks();
    });

    input.addEventListener('focus', () => {
        renderResults(getMatches());
        syncAskAiLinks();
    });

    input.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter') {
            return;
        }

        event.preventDefault();
        const [firstMatch] = getMatches();
        window.location.href = firstMatch?.url || `/mobiles?search=${encodeURIComponent(input.value.trim())}`;
    });

    askAiLinks.forEach((link) => {
        link.addEventListener('click', () => {
            syncAskAiLinks();
        });
    });
});
