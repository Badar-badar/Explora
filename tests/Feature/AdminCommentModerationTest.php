<?php

use App\Models\Comment;
use App\Models\Mobile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));

    $apple = Mobile::where('slug', 'apple-iphone-15-pro-max')->firstOrFail();
    $samsung = Mobile::where('slug', 'samsung-galaxy-s24-ultra')->firstOrFail();

    Comment::create(['mobile_id' => $apple->id, 'name' => 'Amira Reviewer', 'email' => 'amira@example.test', 'body' => 'A clear and useful camera review.', 'rating' => 5, 'status' => 'Pending']);
    Comment::create(['mobile_id' => $samsung->id, 'name' => 'Bilal Reviewer', 'email' => 'bilal@example.test', 'body' => 'Excellent display for media.', 'rating' => 4, 'status' => 'Active']);
    Comment::create(['mobile_id' => $samsung->id, 'name' => 'Guest Reader', 'email' => 'guest@example.test', 'body' => 'Needs moderator attention.', 'rating' => 3, 'status' => 'Blocked']);
});

test('admin can filter reviews by status and search by reviewer or phone', function () {
    $this->get(route('admin.comments', ['status' => 'Pending']))
        ->assertOk()->assertSee('Amira Reviewer')->assertDontSee('Bilal Reviewer');

    $this->get(route('admin.comments', ['q' => 'Bilal']))
        ->assertOk()->assertSee('Bilal Reviewer')->assertDontSee('Amira Reviewer');

    $this->get(route('admin.comments', ['q' => 'Samsung']))
        ->assertOk()->assertSee('Bilal Reviewer')->assertSee('Guest Reader')->assertDontSee('Amira Reviewer');
});

test('review status counts include all statuses and invalid filters are rejected', function () {
    $this->get(route('admin.comments'))
        ->assertOk()->assertSee('Pending reviews')->assertSee('Active reviews')->assertSee('Blocked reviews');

    $this->from(route('admin.comments'))
        ->get(route('admin.comments', ['status' => 'Archived']))
        ->assertSessionHasErrors('status');
});

test('admin can bulk approve selected reviews and retain queue filters', function () {
    $pending = Comment::where('email', 'amira@example.test')->firstOrFail();
    $blocked = Comment::where('email', 'guest@example.test')->firstOrFail();
    $active = Comment::where('email', 'bilal@example.test')->firstOrFail();

    $this->post(route('admin.comments.bulk'), [
        'comment_ids' => [$pending->id, $blocked->id],
        'action' => 'approve',
        'status' => 'Pending',
        'q' => 'reviewer',
    ])->assertRedirect(route('admin.comments', ['status' => 'Pending', 'q' => 'reviewer']))
        ->assertSessionHas('status', '2 reviews approved.');

    expect($pending->fresh()->status)->toBe('Active')
        ->and($blocked->fresh()->status)->toBe('Active')
        ->and($active->fresh()->status)->toBe('Active');
});

test('admin can bulk reject or delete selected reviews', function () {
    $pending = Comment::where('email', 'amira@example.test')->firstOrFail();
    $active = Comment::where('email', 'bilal@example.test')->firstOrFail();
    $blocked = Comment::where('email', 'guest@example.test')->firstOrFail();

    $this->post(route('admin.comments.bulk'), ['comment_ids' => [$pending->id, $active->id], 'action' => 'reject'])
        ->assertSessionHas('status', '2 reviews rejected.');
    expect($pending->fresh()->status)->toBe('Blocked')
        ->and($active->fresh()->status)->toBe('Blocked');

    $this->post(route('admin.comments.bulk'), ['comment_ids' => [$pending->id, $blocked->id], 'action' => 'delete'])
        ->assertSessionHas('status', '2 reviews deleted.');
    $this->assertDatabaseMissing('comments', ['id' => $pending->id]);
    $this->assertDatabaseMissing('comments', ['id' => $blocked->id]);
    $this->assertDatabaseHas('comments', ['id' => $active->id]);
});

test('bulk moderation rejects empty or invalid selections and is unavailable to editors', function () {
    $comment = Comment::firstOrFail();

    $this->from(route('admin.comments'))->post(route('admin.comments.bulk'), [
        'comment_ids' => [], 'action' => 'approve',
    ])->assertSessionHasErrors('comment_ids');

    $this->from(route('admin.comments'))->post(route('admin.comments.bulk'), [
        'comment_ids' => [$comment->id, $comment->id], 'action' => 'purge',
    ])->assertSessionHasErrors(['comment_ids.1', 'action']);

    $this->actingAs(User::factory()->create(['role' => 'Editor', 'status' => 'Active']))
        ->post(route('admin.comments.bulk'), ['comment_ids' => [$comment->id], 'action' => 'approve'])
        ->assertForbidden();
});

test('filtered bulk selections change only the selected matching review', function () {
    $pending = Comment::where('email', 'amira@example.test')->firstOrFail();
    $active = Comment::where('email', 'bilal@example.test')->firstOrFail();
    $blocked = Comment::where('email', 'guest@example.test')->firstOrFail();

    $this->get(route('admin.comments', ['status' => 'Pending', 'q' => 'Amira']))
        ->assertOk()->assertSee('Amira Reviewer')->assertDontSee('Bilal Reviewer')->assertDontSee('Guest Reader');

    $this->post(route('admin.comments.bulk'), [
        'comment_ids' => [$pending->id],
        'action' => 'approve',
        'status' => 'Pending',
        'q' => 'Amira',
    ])->assertRedirect(route('admin.comments', ['status' => 'Pending', 'q' => 'Amira']));

    expect($pending->fresh()->status)->toBe('Active')
        ->and($active->fresh()->status)->toBe('Active')
        ->and($blocked->fresh()->status)->toBe('Blocked');
});

test('bulk review selection rejects more than one hundred IDs', function () {
    $comments = Comment::query()->limit(101)->get();
    $apple = Mobile::where('slug', 'apple-iphone-15-pro-max')->firstOrFail();

    while ($comments->count() < 101) {
        $comments->push(Comment::create([
            'mobile_id' => $apple->id,
            'name' => 'Bulk limit reviewer '.$comments->count(),
            'email' => 'bulk-limit-'.$comments->count().'@example.test',
            'body' => 'Review created for bulk limit validation.',
            'rating' => 3,
            'status' => 'Pending',
        ]));
    }

    $this->from(route('admin.comments'))->post(route('admin.comments.bulk'), [
        'comment_ids' => $comments->pluck('id')->all(),
        'action' => 'approve',
    ])->assertSessionHasErrors('comment_ids');

    expect(Comment::whereIn('id', $comments->pluck('id'))->where('status', 'Pending')->count())->toBe(99)
        ->and(Comment::whereIn('id', $comments->pluck('id'))->where('status', 'Active')->count())->toBe(1)
        ->and(Comment::whereIn('id', $comments->pluck('id'))->where('status', 'Blocked')->count())->toBe(1);
});


