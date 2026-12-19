<?php

use App\Support\MockData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

View::composer('partials.header', function ($view) {
    $view->with('searchPhones', collect(MockData::mobileCatalog())
        ->map(fn ($phone) => [
            'name' => "{$phone['brand']} {$phone['model']}",
            'brand' => $phone['brand'],
            'model' => $phone['model'],
            'meta' => $phone['processor'],
            'image' => $phone['image'],
            'url' => route('mobiles.show', ['slug' => $phone['slug']]),
        ])
        ->values());
});

Route::get('/', function () {
    return view('pages.home', ['title' => 'Explora']);
})->name('home');

Route::get('/mobiles', function (Request $request) {
    $phones = collect(MockData::mobileCatalog());
    $query = $request->query();
    $selectedSearch = trim((string) $request->query('search', ''));

    $selectedBrands = array_values(array_filter((array) $request->query('brand', [])));
    $selectedRam = array_map('intval', array_filter((array) $request->query('ram', [])));
    $selectedStorage = array_map('intval', array_filter((array) $request->query('storage', [])));
    $selectedNetwork = array_values(array_filter((array) $request->query('network', [])));
    $selectedStatus = array_values(array_filter((array) $request->query('status', [])));
    $selectedCategory = array_values(array_filter((array) $request->query('category', [])));
    $selectedRefresh = array_map('intval', array_filter((array) $request->query('refresh', [])));
    $selectedRating = array_map('floatval', array_filter((array) $request->query('rating', []), fn ($rating) => $rating !== ''));
    $maxPrice = min(500000, max(0, (int) $request->query('price', 500000)));
    $sort = $request->query('sort', 'latest');

    $filtered = $phones
        ->when($selectedSearch !== '', function ($items) use ($selectedSearch) {
            $search = str($selectedSearch)->lower()->toString();

            return $items->filter(function ($phone) use ($search) {
                $haystack = implode(' ', array_merge([
                    $phone['brand'],
                    $phone['model'],
                    $phone['processor'],
                    $phone['network'],
                ], $phone['tags']));

                return str($haystack)->lower()->contains($search);
            });
        })
        ->when($selectedBrands, fn ($items) => $items->whereIn('brand', $selectedBrands))
        ->when($selectedRam, fn ($items) => $items->whereIn('ram', $selectedRam))
        ->when($selectedStorage, fn ($items) => $items->whereIn('storage', $selectedStorage))
        ->when($selectedNetwork, fn ($items) => $items->whereIn('network', $selectedNetwork))
        ->when($selectedStatus, fn ($items) => $items->whereIn('status', $selectedStatus))
        ->when($selectedRefresh, fn ($items) => $items->whereIn('refreshRate', $selectedRefresh))
        ->when($selectedCategory, fn ($items) => $items->filter(fn ($phone) => count(array_intersect($selectedCategory, $phone['tags'])) > 0))
        ->when($selectedRating, fn ($items) => $items->filter(fn ($phone) => $phone['rating'] >= max($selectedRating)))
        ->filter(fn ($phone) => $phone['price'] <= $maxPrice)
        ->values();

    $filtered = match ($sort) {
        'price_asc' => $filtered->sortBy('price')->values(),
        'price_desc' => $filtered->sortByDesc('price')->values(),
        'popularity' => $filtered->sortByDesc('popularity')->values(),
        'rating' => $filtered->sortByDesc('rating')->values(),
        default => $filtered,
    };

    $perPage = 9;
    $lastPage = max(1, (int) ceil($filtered->count() / $perPage));
    $page = min(LengthAwarePaginator::resolveCurrentPage(), $lastPage);
    $paginated = new LengthAwarePaginator(
        $filtered->forPage($page, $perPage)->values(),
        $filtered->count(),
        $perPage,
        $page,
        [
            'path' => $request->url(),
            'query' => $query,
        ]
    );

    return view('pages.mobiles', [
        'title' => 'All Mobiles',
        'phones' => $paginated,
        'allPhones' => $phones,
        'filters' => [
            'search' => $selectedSearch,
            'brand' => $selectedBrands,
            'ram' => $selectedRam,
            'storage' => $selectedStorage,
            'network' => $selectedNetwork,
            'status' => $selectedStatus,
            'category' => $selectedCategory,
            'refresh' => $selectedRefresh,
            'rating' => $selectedRating,
            'price' => $maxPrice,
            'sort' => $sort,
        ],
    ]);
})->name('mobiles');

Route::get('/mobiles/{slug}', function (string $slug) {
    $phone = MockData::findMobile($slug);
    abort_unless($phone, 404);

    return view('pages.mobile-detail', [
        'title' => "{$phone['brand']} {$phone['model']}",
        'phone' => $phone,
        'similar' => collect(MockData::mobileCatalog())->where('slug', '!=', $slug)->take(4)->values()->all(),
    ]);
})->name('mobiles.show');

Route::view('/brands', 'pages.brands', ['title' => 'All Brands'])->name('brands');

Route::get('/brands/{slug}', function (string $slug) {
    $title = str($slug)->replace('-', ' ')->title()->toString();

    return view('pages.brand-detail', ['title' => $title, 'slug' => $slug]);
})->name('brands.detail');

Route::view('/upcoming', 'pages.upcoming-react', ['title' => 'Upcoming Mobiles'])->name('upcoming');

Route::get('/compare', function () {
    return view('pages.compare', [
        'title' => 'Compare Phones',
        'catalog' => MockData::mobileCatalog(),
    ]);
})->name('compare');

Route::view('/reviews', 'pages.reviews', ['title' => 'Reviews & Guides'])->name('reviews');

Route::get('/reviews/{slug}', function (string $slug) {
    return view('pages.review-detail', [
        'title' => 'Review Details',
        'slug' => $slug,
    ]);
})->name('reviews.show');

Route::view('/ai', 'pages.ai', ['title' => 'AI Assistant'])->name('ai');

Route::get('/price/{range}', function (string $range) {
    $labels = MockData::priceLabels();

    return view('pages.price', [
        'title' => $labels[$range] ?? 'Phones by Price',
        'range' => $range,
        'catalog' => MockData::mobileCatalog(),
    ]);
})->name('price');

Route::prefix('admin')->group(function () {
    Route::get('/', function () {
        return view('admin.admin', ['title' => 'Admin Dashboard']);
    })->name('admin');

    Route::get('/mobiles', function () {
        return view('admin.mobiles.index', [
            'title' => 'Manage Mobiles',
            'mobiles' => MockData::mobileCatalog(),
        ]);
    })->name('admin.mobiles');

    Route::get('/mobiles/create', function () {
        return view('admin.mobiles.create', ['title' => 'Add Mobile']);
    })->name('admin.mobiles.create');

    Route::get('/mobiles/{slug}/edit', function (string $slug) {
        $phone = MockData::findMobile($slug);
        abort_unless($phone, 404);

        return view('admin.mobiles.edit', [
            'title' => "Edit {$phone['brand']} {$phone['model']}",
            'mobile' => $phone,
        ]);
    })->name('admin.mobiles.edit');

    Route::delete('/mobiles/{slug}', function (string $slug) {
        session()->flash('status', "Mobile $slug deleted (mock).");

        return redirect()->route('admin.mobiles');
    })->name('admin.mobiles.destroy');

    Route::view('/brands', 'admin.brands.index', ['title' => 'Manage Brands'])->name('admin.brands');

    Route::get('/brands/{slug}/edit', function (string $slug) {
        $brand = MockData::findBrand($slug);
        abort_unless($brand, 404);

        return view('admin.brands.edit', ['title' => "Edit {$brand}", 'brand' => $brand, 'slug' => $slug]);
    })->name('admin.brands.edit');

    Route::view('/specifications', 'admin.specifications.index', ['title' => 'Manage Specifications'])->name('admin.specifications');

    Route::get('/specifications/{slug}/edit', function (string $slug) {
        $specification = MockData::findSpecification($slug);
        abort_unless($specification, 404);

        return view('admin.specifications.edit', [
            'title' => "Edit {$specification['key']}",
            'specification' => $specification,
        ]);
    })->name('admin.specifications.edit');

    Route::view('/blogs', 'admin.blogs.index', ['title' => 'Manage Blogs'])->name('admin.blogs');

    Route::get('/blogs/create', function () {
        return view('admin.blogs.create', ['title' => 'New Blog Post']);
    })->name('admin.blogs.create');

    Route::get('/blogs/{slug}', function (string $slug) {
        $blog = MockData::findBlog($slug);
        abort_unless($blog, 404);

        return view('admin.blogs.show', ['title' => $blog['title'], 'blog' => $blog]);
    })->name('admin.blogs.show');

    Route::get('/blogs/{slug}/edit', function (string $slug) {
        $blog = MockData::findBlog($slug);
        abort_unless($blog, 404);

        return view('admin.blogs.edit', ['title' => "Edit {$blog['title']}", 'blog' => $blog]);
    })->name('admin.blogs.edit');

    Route::view('/comments', 'admin.comments.index', ['title' => 'Manage Comments'])->name('admin.comments');
    Route::view('/prompts', 'admin.prompts.index', ['title' => 'AI Prompts'])->name('admin.prompts');

    Route::get('/prompts/{slug}/edit', function (string $slug) {
        $prompt = MockData::findPrompt($slug);
        abort_unless($prompt, 404);

        return view('admin.prompts.edit', ['title' => 'Edit Prompt', 'prompt' => $prompt]);
    })->name('admin.prompts.edit');

    Route::view('/users', 'admin.users.index', ['title' => 'Manage Users'])->name('admin.users');

    Route::get('/users/{id}/edit', function (string $id) {
        $user = MockData::findUser($id);
        abort_unless($user, 404);

        return view('admin.users.edit', ['title' => "Edit {$user['name']}", 'user' => $user]);
    })->name('admin.users.edit');

    Route::view('/settings', 'admin.settings.index', ['title' => 'Admin Settings'])->name('admin.settings');
});
