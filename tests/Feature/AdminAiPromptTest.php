<?php

use App\Models\AiPrompt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can create prompts and active prompts appear on the AI page', function () {
    $this->post(route('admin.prompts.store'), [
        'text' => 'Best phone for photography',
        'category' => 'Camera',
        'is_active' => '1',
    ])->assertRedirect(route('admin.prompts'));

    $prompt = AiPrompt::where('slug', 'best-phone-for-photography')->firstOrFail();
    expect($prompt->uses)->toBe(0)->and($prompt->is_active)->toBeTrue();
    $this->get(route('ai'))->assertOk()->assertSee('Best phone for photography');

    $this->post(route('ai.prompts.use', $prompt))->assertNoContent();
    expect($prompt->fresh()->uses)->toBe(1);
});

test('admin can update prompt visibility and delete prompts', function () {
    $prompt = AiPrompt::where('slug', 'best-gaming-phone')->firstOrFail();

    $this->put(route('admin.prompts.update', $prompt), [
        'text' => 'Best phone for mobile gaming',
        'slug' => 'best-phone-mobile-gaming',
        'category' => 'Gaming',
        'is_active' => '0',
    ])->assertRedirect(route('admin.prompts'));

    $prompt->refresh();
    expect($prompt->text)->toBe('Best phone for mobile gaming')->and($prompt->is_active)->toBeFalse();
    $this->get(route('ai'))->assertOk()->assertDontSee('Best phone for mobile gaming');
    $this->post(route('ai.prompts.use', $prompt))->assertNotFound();

    $this->delete(route('admin.prompts.destroy', $prompt))->assertRedirect(route('admin.prompts'));
    $this->assertDatabaseMissing('ai_prompts', ['id' => $prompt->id]);
});
