<?php

use App\Support\MockData;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\MobileController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\ArticleController;
use App\Http\Controllers\Admin\SpecificationController;
use App\Http\Controllers\Admin\AiPromptController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AiPromptController as PublicAiPromptController;
use App\Http\Controllers\MobileController as PublicMobileController;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\SiteSettingRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;

View::composer('partials.header', function ($view) {
    $view->with('searchPhones', app(\App\Repositories\MobileRepository::class)->catalog()->map(fn ($phone) => [
        'name' => "{$phone['brand']} {$phone['model']}", 'brand' => $phone['brand'], 'model' => $phone['model'],
        'meta' => $phone['processor'], 'image' => $phone['image'], 'url' => route('mobiles.show', ['slug' => $phone['slug']]),
    ])->values());
});

Route::get('/', function () {
    return view('pages.home', [
        'title' => 'Explora',
        'brands' => app(BrandRepository::class)->activeNames()->all(),
        'categories' => app(CategoryRepository::class)->activeForPublic()->map(fn ($category) => ['icon' => $category->icon ?: 'bi-grid', 'label' => $category->name, 'tint' => 'category-violet', 'slug' => $category->slug])->all(),
        'phones' => app(\App\Repositories\MobileRepository::class)->catalog()->all(),
        'blogs' => app(\App\Repositories\ArticleRepository::class)->latestPublished(3),
        'homePrompts' => app(\App\Repositories\AiPromptRepository::class)->activePrompts(),
    ]);
})->name('home');

Route::get('/mobiles', [PublicMobileController::class, 'index'])->name('mobiles');


Route::get('/mobiles/{slug}', [PublicMobileController::class, 'show'])->name('mobiles.show');
Route::post('/mobiles/{slug}/reviews', [PublicMobileController::class, 'storeComment'])->name('mobiles.reviews.store');


Route::get('/brands', function () {
    return view('pages.brands', ['title' => 'All Brands', 'brands' => app(BrandRepository::class)->activeForPublic()]);
})->name('brands');

Route::get('/brands/{slug}', function (string $slug) {
    $brand = app(BrandRepository::class)->findPublic($slug);

    return view('pages.brand-detail', ['title' => $brand->name, 'brand' => $brand]);
})->name('brands.detail');

Route::get('/upcoming', function () {
    abort_unless(app(SiteSettingRepository::class)->publicValues()['show_upcoming'], 404);
    return view('pages.upcoming-react', ['title' => 'Upcoming Mobiles', 'mobiles' => app(\App\Repositories\MobileRepository::class)->catalog(['status' => ['Upcoming']])]);
})->name('upcoming');

Route::get('/compare', function () {
    return view('pages.compare', [
        'title' => 'Compare Phones',
        'catalog' => app(\App\Repositories\MobileRepository::class)->catalog(),
    ]);
})->name('compare');

Route::get('/reviews', function () {
    return view('pages.reviews', ['title' => 'Reviews & Guides', 'blogs' => app(\App\Repositories\ArticleRepository::class)->latestPublished(30)]);
})->name('reviews');

Route::get('/reviews/{slug}', function (string $slug) {
    $article = app(\App\Repositories\ArticleRepository::class)->findPublished($slug);
    return view('pages.review-detail', ['title' => $article->title, 'article' => $article]);
})->name('reviews.show');

Route::get('/ai', function () {
    abort_unless(app(SiteSettingRepository::class)->publicValues()['enable_ai'], 404);
    return view('pages.ai', [
        'title' => 'AI Assistant',
        'suggested' => app(\App\Repositories\AiPromptRepository::class)->activePrompts(),
    ]);
})->name('ai');
Route::post('/ai/prompts/{aiPrompt:slug}/use', [PublicAiPromptController::class, 'use'])->name('ai.prompts.use');
Route::post('/ai/recommend', [PublicAiPromptController::class, 'recommend'])->name('ai.recommend');

Route::get('/price/{range}', function (string $range) {
    $labels = MockData::priceLabels();

    return view('pages.price', [
        'title' => $labels[$range] ?? 'Phones by Price',
        'range' => $range,
        'catalog' => app(\App\Repositories\MobileRepository::class)->catalog(),
    ]);
})->name('price');

Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store'])->middleware('throttle:5,1')->name('login.store');
Route::post('/logout', [AuthController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::middleware('role:Admin')->group(function () {
        Route::get('/', function () {
            return view('admin.admin', ['title' => 'Admin Dashboard']);
        })->name('admin');

        Route::get('/mobiles', [MobileController::class, 'index'])->name('admin.mobiles');
        Route::get('/mobiles/create', [MobileController::class, 'create'])->name('admin.mobiles.create');
        Route::post('/mobiles', [MobileController::class, 'store'])->name('admin.mobiles.store');
        Route::get('/mobiles/{mobile:slug}/edit', [MobileController::class, 'edit'])->name('admin.mobiles.edit');
        Route::put('/mobiles/{mobile:slug}', [MobileController::class, 'update'])->name('admin.mobiles.update');
        Route::delete('/mobiles/{mobile:slug}', [MobileController::class, 'destroy'])->name('admin.mobiles.destroy');

        Route::get('/brands', [BrandController::class, 'index'])->name('admin.brands');
        Route::post('/brands', [BrandController::class, 'store'])->name('admin.brands.store');
        Route::get('/brands/{brand:slug}/edit', [BrandController::class, 'edit'])->name('admin.brands.edit');
        Route::put('/brands/{brand}', [BrandController::class, 'update'])->name('admin.brands.update');
        Route::delete('/brands/{brand}', [BrandController::class, 'destroy'])->name('admin.brands.destroy');

        Route::get('/categories', [CategoryController::class, 'index'])->name('admin.categories');
        Route::post('/categories', [CategoryController::class, 'store'])->name('admin.categories.store');
        Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('admin.categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('admin.categories.destroy');

        Route::get('/specifications', [SpecificationController::class, 'index'])->name('admin.specifications');
        Route::post('/specifications', [SpecificationController::class, 'store'])->name('admin.specifications.store');
        Route::get('/specifications/{slug}/edit', [SpecificationController::class, 'edit'])->name('admin.specifications.edit');
        Route::put('/specifications/{specification:slug}', [SpecificationController::class, 'update'])->name('admin.specifications.update');
        Route::delete('/specifications/{specification:slug}', [SpecificationController::class, 'destroy'])->name('admin.specifications.destroy');

        Route::get('/prompts', [AiPromptController::class, 'index'])->name('admin.prompts');
        Route::post('/prompts', [AiPromptController::class, 'store'])->name('admin.prompts.store');
        Route::get('/prompts/{slug}/edit', [AiPromptController::class, 'edit'])->name('admin.prompts.edit');
        Route::put('/prompts/{aiPrompt:slug}', [AiPromptController::class, 'update'])->name('admin.prompts.update');
        Route::delete('/prompts/{aiPrompt:slug}', [AiPromptController::class, 'destroy'])->name('admin.prompts.destroy');

        Route::post('/comments/bulk', [CommentController::class, 'bulk'])->name('admin.comments.bulk');

        Route::get('/users', [UserController::class, 'index'])->name('admin.users');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');

        Route::get('/settings', [SiteSettingController::class, 'edit'])->name('admin.settings');
        Route::put('/settings', [SiteSettingController::class, 'update'])->name('admin.settings.update');
    });

    Route::middleware('role:Admin,Editor')->group(function () {
        Route::get('/blogs', [ArticleController::class, 'index'])->name('admin.blogs');
        Route::get('/blogs/create', [ArticleController::class, 'create'])->name('admin.blogs.create');
        Route::post('/blogs', [ArticleController::class, 'store'])->name('admin.blogs.store');
        Route::get('/blogs/{slug}/edit', [ArticleController::class, 'edit'])->name('admin.blogs.edit');
        Route::get('/blogs/{slug}', [ArticleController::class, 'show'])->name('admin.blogs.show');
        Route::put('/blogs/{article:slug}', [ArticleController::class, 'update'])->name('admin.blogs.update');
        Route::patch('/blogs/{article:slug}/publication', [ArticleController::class, 'toggle'])->name('admin.blogs.publication');
        Route::delete('/blogs/{article:slug}', [ArticleController::class, 'destroy'])->name('admin.blogs.destroy');

        Route::get('/comments', [CommentController::class, 'index'])->name('admin.comments');
        Route::patch('/comments/{comment}/approve', [CommentController::class, 'approve'])->name('admin.comments.approve');
        Route::patch('/comments/{comment}/reject', [CommentController::class, 'reject'])->name('admin.comments.reject');
        Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('admin.comments.destroy');
    });
});
