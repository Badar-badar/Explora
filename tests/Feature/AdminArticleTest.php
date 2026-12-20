<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can create an article as a draft and publish it later', function () {
    Storage::fake('public');
    $this->post(route('admin.blogs.store'), [
        'title' => 'New Camera Guide', 'category' => 'Camera', 'excerpt' => 'A practical camera buying guide.',
        'content' => 'Detailed guide body.',
        'cover_image_upload' => UploadedFile::fake()->create('camera.jpg', 20, 'image/jpeg'), 'status' => 'Draft',
    ])->assertRedirect();

    $article = Article::where('slug', 'new-camera-guide')->firstOrFail();
    Storage::disk('public')->assertExists($article->cover_image);
    expect($article->cover_image_url)->toContain('/storage/articles/');
    expect($article->status)->toBe('Draft')->and($article->published_at)->toBeNull();
    $this->get(route('reviews'))->assertDontSee('New Camera Guide');

    $this->patch(route('admin.blogs.publication', $article->slug))->assertRedirect(route('admin.blogs'));
    $article->refresh();
    expect($article->status)->toBe('Active')->and($article->published_at)->not->toBeNull();
    $this->get(route('reviews'))->assertSee('New Camera Guide');

    $this->patch(route('admin.blogs.publication', $article->slug))->assertRedirect(route('admin.blogs'));
    expect($article->refresh()->status)->toBe('Draft')->and($article->published_at)->toBeNull();
    $this->get(route('reviews'))->assertDontSee('New Camera Guide');
});

test('admin can edit and delete an article', function () {
    Storage::fake('public');
    Storage::disk('public')->put('articles/old-cover.jpg', 'old image');
    $article = Article::create(['title' => 'Old Guide', 'slug' => 'old-guide', 'category' => 'News', 'content' => 'Old body', 'cover_image' => 'articles/old-cover.jpg', 'status' => 'Draft']);

    $this->put(route('admin.blogs.update', $article->slug), [
        'title' => 'Updated Guide', 'category' => 'Reviews', 'excerpt' => 'New excerpt',
        'content' => 'Updated article body.', 'status' => 'Active',
    ])->assertRedirect(route('admin.blogs'));

    $article->refresh();
    expect($article->slug)->toBe('updated-guide')->and($article->status)->toBe('Active')
        ->and($article->cover_image)->toBe('articles/old-cover.jpg');

    $this->put(route('admin.blogs.update', $article->slug), [
        'title' => 'Updated Guide', 'category' => 'Reviews', 'excerpt' => 'New excerpt',
        'content' => 'Updated article body.', 'status' => 'Active',
        'cover_image_upload' => UploadedFile::fake()->create('new-cover.webp', 20, 'image/webp'),
    ])->assertRedirect(route('admin.blogs'));
    $article->refresh();
    expect($article->cover_image)->not->toBe('articles/old-cover.jpg');
    Storage::disk('public')->assertMissing('articles/old-cover.jpg');
    Storage::disk('public')->assertExists($article->cover_image);
    $this->delete(route('admin.blogs.destroy', $article->slug))->assertRedirect(route('admin.blogs'));
    $this->assertDatabaseMissing('articles', ['id' => $article->id]);
    Storage::disk('public')->assertMissing($article->cover_image);
});
