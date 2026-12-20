<?php

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Mobile;
use App\Models\Specification;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

function makeDynamicMobile(array $overrides = []): Mobile
{
    $brand = Brand::firstOrCreate(['slug' => 'test-brand'], ['name' => 'Test Brand']);
    return Mobile::create(array_merge([
        'brand_id' => $brand->id, 'model' => 'Test Phone', 'slug' => 'test-phone', 'price' => 50000,
        'status' => 'Latest', 'rating' => 4.5, 'network' => '5G', 'ram_gb' => 8, 'storage_gb' => 128,
        'battery_mah' => 5000, 'refresh_rate_hz' => 120, 'display_size' => 6.5, 'display_type' => 'OLED',
        'resolution' => '2400 x 1080', 'rear_camera' => '50MP', 'front_camera' => '16MP', 'processor' => 'Test CPU',
        'image' => 'https://example.com/phone.jpg', 'is_published' => true, 'pros' => ['Good battery'], 'cons' => ['No charger'],
    ], $overrides));
}

test('mobile admin persists gallery and specification values', function () {
    Storage::fake('public');
    $brand = Brand::firstOrCreate(['slug' => 'test-brand'], ['name' => 'Test Brand']);
    $category = Category::firstOrCreate(['slug' => 'camera'], ['name' => 'Camera']);
    $spec = Specification::create(['group' => 'Display', 'key' => 'Panel type', 'slug' => 'display-panel-type', 'type' => 'Text']);

    $this->post(route('admin.mobiles.store'), [
        'brand_id' => $brand->id, 'model' => 'Phone Two', 'price' => 80000, 'status' => 'Latest',
        'network' => '5G', 'image_upload' => UploadedFile::fake()->create('main.png', 20, 'image/png'),
        'gallery_uploads' => [UploadedFile::fake()->create('back.jpg', 20, 'image/jpeg')],
        'category_ids' => [$category->id], 'specifications' => [$spec->id => 'AMOLED'], 'pros' => "Bright screen\nFast",
        'is_published' => 1,
    ])->assertRedirect(route('admin.mobiles'));

    $mobile = Mobile::where('slug', 'test-brand-phone-two')->firstOrFail();
    Storage::disk('public')->assertExists($mobile->image);
    Storage::disk('public')->assertExists($mobile->images->first()->path);
    expect($mobile->image)->toStartWith('mobiles/')
        ->and($mobile->images)->toHaveCount(1)
        ->and($mobile->tags->pluck('id')->all())->toContain($category->id)
        ->and($mobile->specifications->first()->pivot->value)->toBe('AMOLED')
        ->and($mobile->pros)->toBe(['Bright screen', 'Fast']);
});

test('mobile edits preserve existing images unless files are uploaded and remove replaced primary files', function () {
    Storage::fake('public');
    $mobile = makeDynamicMobile(['image' => 'mobiles/old-main.jpg']);
    Storage::disk('public')->put('mobiles/old-main.jpg', 'old image');
    Storage::disk('public')->put('mobiles/gallery/kept.jpg', 'existing gallery image');
    $mobile->images()->create(['path' => 'mobiles/gallery/kept.jpg', 'sort_order' => 0]);

    $this->put(route('admin.mobiles.update', $mobile), [
        'brand_id' => $mobile->brand_id, 'model' => $mobile->model, 'slug' => $mobile->slug, 'price' => 50000, 'status' => 'Latest',
    ])->assertRedirect(route('admin.mobiles'));
    expect($mobile->fresh()->image)->toBe('mobiles/old-main.jpg')
        ->and($mobile->fresh()->images)->toHaveCount(1);

    $this->put(route('admin.mobiles.update', $mobile), [
        'brand_id' => $mobile->brand_id, 'model' => $mobile->model, 'slug' => $mobile->slug, 'price' => 50000, 'status' => 'Latest',
        'image_upload' => UploadedFile::fake()->create('replacement.webp', 20, 'image/webp'),
        'gallery_uploads' => [UploadedFile::fake()->create('new-angle.png', 20, 'image/png')],
    ])->assertRedirect(route('admin.mobiles'));

    $updated = $mobile->fresh();
    expect($updated->image)->not->toBe('mobiles/old-main.jpg')
        ->and($updated->images)->toHaveCount(2);
    Storage::disk('public')->assertMissing('mobiles/old-main.jpg');
    Storage::disk('public')->assertExists('mobiles/gallery/kept.jpg');
});

test('public review submission is pending until an admin approves it', function () {
    $mobile = makeDynamicMobile();
    $payload = ['name' => 'Reader One', 'email' => 'reader@example.com', 'rating' => 5, 'body' => 'Excellent battery and display.'];

    $this->post(route('mobiles.reviews.store', $mobile->slug), $payload)
        ->assertRedirect(route('mobiles.show', $mobile->slug) . '#reviews');
    $comment = Comment::firstOrFail();
    expect($comment->status)->toBe('Pending');
    $this->get(route('mobiles.show', $mobile->slug))->assertDontSee('Excellent battery and display.');

    $this->get(route('admin.comments', ['status' => 'Pending', 'q' => 'Reader One']))
        ->assertOk()->assertSee('Reader One')->assertSee('Excellent battery and display.')->assertSee('Pending');

    $this->patch(route('admin.comments.approve', $comment))->assertRedirect(route('admin.comments'));
    $this->get(route('mobiles.show', $mobile->slug))->assertSee('Excellent battery and display.')->assertSee('Reader One');
});

test('public review pages show published articles and hide drafts', function () {
    Article::create(['title' => 'Published Guide', 'slug' => 'published-guide', 'category' => 'Buying', 'excerpt' => 'A public guide.', 'content' => 'Article body.', 'status' => 'Active', 'published_at' => now()]);
    Article::create(['title' => 'Private Draft', 'slug' => 'private-draft', 'category' => 'Buying', 'status' => 'Draft']);

    $this->get(route('reviews'))->assertOk()->assertSee('Published Guide')->assertDontSee('Private Draft');
    $this->get(route('reviews.show', 'published-guide'))->assertOk()->assertSee('Article body.');
    $this->get(route('reviews.show', 'private-draft'))->assertNotFound();
});

test('AI recommendations use published database phones and validate the query', function () {
    makeDynamicMobile(['model' => 'Camera Phone', 'slug' => 'camera-phone', 'price' => 45000, 'rear_camera' => '108MP']);
    makeDynamicMobile(['model' => 'Unpublished Phone', 'slug' => 'unpublished-phone', 'is_published' => false]);

    $this->postJson(route('ai.recommend'), ['query' => 'camera under 50000'])
        ->assertOk()
        ->assertJsonPath('matches.0.model', 'Camera Phone')
        ->assertJsonMissing(['model' => 'Unpublished Phone']);

    $this->from(route('ai'))->post(route('ai.recommend'), ['query' => ''])
        ->assertSessionHasErrors('query');
});

test('public brand listing counts and previews published phones only', function () {
    $brand = Brand::create(['name' => 'Visible Brand', 'slug' => 'visible-brand', 'is_active' => true]);
    Mobile::create([
        'brand_id' => $brand->id, 'model' => 'Published Model', 'slug' => 'published-model', 'price' => 50000,
        'status' => 'Latest', 'rating' => 4, 'network' => '5G', 'ram_gb' => 8, 'storage_gb' => 128,
        'battery_mah' => 5000, 'refresh_rate_hz' => 120, 'display_size' => 6.5, 'display_type' => 'OLED',
        'image' => 'https://example.com/published.jpg', 'is_published' => true,
    ]);
    Mobile::create([
        'brand_id' => $brand->id, 'model' => 'Private Model', 'slug' => 'private-model', 'price' => 50000,
        'status' => 'Latest', 'rating' => 4, 'network' => '5G', 'ram_gb' => 8, 'storage_gb' => 128,
        'battery_mah' => 5000, 'refresh_rate_hz' => 120, 'display_size' => 6.5, 'display_type' => 'OLED',
        'image' => 'https://example.com/private.jpg', 'is_published' => false,
    ]);

    $this->get(route('brands'))->assertOk()->assertSee('Visible Brand')->assertSee('1 devices')->assertSee('Published Model')->assertDontSee('Private Model');
});

test('homepage does not fall back to mock phones or categories when the catalog is empty', function () {
    $this->get(route('home'))->assertOk()
        ->assertSee('Add a phone to the catalog to feature it here.')
        ->assertDontSee('iPhone 15 Pro Max')->assertDontSee('Galaxy S24 Ultra')->assertDontSee('Gaming');
});

test('public pages expose canonical metadata and filter variants are noindexed', function () {
    $mobile = makeDynamicMobile(['description' => 'A dynamically described test handset.']);
    $this->get(route('mobiles.show', $mobile->slug))->assertOk()
        ->assertSee('<meta name="description" content="A dynamically described test handset."', false)
        ->assertSee('<link rel="canonical" href="'.route('mobiles.show', $mobile->slug).'">', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"Product"', false);

    $this->get(route('mobiles', ['brand' => ['Test Brand']]))->assertOk()
        ->assertSee('<meta name="robots" content="noindex,follow">', false)
        ->assertSee('<link rel="canonical" href="'.route('mobiles').'">', false);
    $this->get(route('compare'))->assertSee('<meta name="robots" content="noindex,follow">', false);
    $this->get(route('ai'))->assertSee('<meta name="robots" content="noindex,follow">', false);
    auth()->logout();
    $this->get(route('login'))->assertSee('<meta name="robots" content="noindex,nofollow">', false);
});

test('article structured data and sitemap include only public content', function () {
    $mobile = makeDynamicMobile();
    $article = Article::create([
        'title' => 'Published SEO Guide', 'slug' => 'published-seo-guide', 'category' => 'Buying',
        'excerpt' => 'A concise guide description.', 'content' => 'Article body.', 'status' => 'Active', 'published_at' => now(),
    ]);
    $hiddenMobile = makeDynamicMobile(['model' => 'Hidden Phone', 'slug' => 'hidden-phone', 'is_published' => false]);
    Article::create(['title' => 'Unpublished Guide', 'slug' => 'unpublished-guide', 'category' => 'Buying', 'status' => 'Draft']);

    $this->get(route('reviews.show', $article->slug))->assertOk()
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('"@type":"BlogPosting"', false)
        ->assertSee('A concise guide description.');

    $this->get(route('sitemap'))->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8')
        ->assertSee(route('mobiles.show', $mobile->slug), false)
        ->assertSee(route('reviews.show', $article->slug), false)
        ->assertDontSee(route('mobiles.show', $hiddenMobile->slug), false)
        ->assertDontSee(route('reviews.show', 'unpublished-guide'), false)
        ->assertDontSee(route('login'), false)
        ->assertDontSee(route('admin'), false);
    $this->get(route('robots'))->assertOk()->assertSee(route('sitemap'));
});

test('database seeder does not create a predictable account or require an editor account', function () {
    $this->seed(\Database\Seeders\DatabaseSeeder::class);

    expect(User::where('email', 'test@example.com')->exists())->toBeFalse()
        ->and(Article::where('slug', 'best-gaming-phones-2025')->exists())->toBeFalse()
        ->and(Mobile::count())->toBe(0)
        ->and(Brand::count())->toBe(0);
});
