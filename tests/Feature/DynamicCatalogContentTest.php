<?php

use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Mobile;
use App\Models\Specification;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
    $brand = Brand::firstOrCreate(['slug' => 'test-brand'], ['name' => 'Test Brand']);
    $category = Category::firstOrCreate(['slug' => 'camera'], ['name' => 'Camera']);
    $spec = Specification::create(['group' => 'Display', 'key' => 'Panel type', 'slug' => 'display-panel-type', 'type' => 'Text']);

    $this->post(route('admin.mobiles.store'), [
        'brand_id' => $brand->id, 'model' => 'Phone Two', 'price' => 80000, 'status' => 'Latest',
        'network' => '5G', 'image' => 'https://example.com/main.jpg', 'gallery_urls' => "https://example.com/main.jpg\nhttps://example.com/back.jpg",
        'category_ids' => [$category->id], 'specifications' => [$spec->id => 'AMOLED'], 'pros' => "Bright screen\nFast",
        'is_published' => 1,
    ])->assertRedirect(route('admin.mobiles'));

    $mobile = Mobile::where('slug', 'test-brand-phone-two')->firstOrFail();
    expect($mobile->images)->toHaveCount(2)
        ->and($mobile->tags->pluck('id')->all())->toContain($category->id)
        ->and($mobile->specifications->first()->pivot->value)->toBe('AMOLED')
        ->and($mobile->pros)->toBe(['Bright screen', 'Fast']);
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
