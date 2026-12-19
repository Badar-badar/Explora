<?php

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can create an article as a draft and publish it later', function () {
    $this->post(route('admin.blogs.store'), [
        'title' => 'New Camera Guide', 'category' => 'Camera', 'excerpt' => 'A practical camera buying guide.',
        'content' => 'Detailed guide body.', 'cover_image' => 'https://example.com/camera.jpg', 'status' => 'Draft',
    ])->assertRedirect();

    $article = Article::where('slug', 'new-camera-guide')->firstOrFail();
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
    $article = Article::create(['title' => 'Old Guide', 'slug' => 'old-guide', 'category' => 'News', 'content' => 'Old body', 'status' => 'Draft']);

    $this->put(route('admin.blogs.update', $article->slug), [
        'title' => 'Updated Guide', 'category' => 'Reviews', 'excerpt' => 'New excerpt',
        'content' => 'Updated article body.', 'status' => 'Active',
    ])->assertRedirect(route('admin.blogs'));

    $article->refresh();
    expect($article->slug)->toBe('updated-guide')->and($article->status)->toBe('Active');
    $this->delete(route('admin.blogs.destroy', $article->slug))->assertRedirect(route('admin.blogs'));
    $this->assertDatabaseMissing('articles', ['id' => $article->id]);
});
