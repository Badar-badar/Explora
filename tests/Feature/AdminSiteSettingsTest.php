<?php

use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can save settings and the public layout uses site identity values', function () {
    $this->put(route('admin.settings.update'), [
        'site_name' => 'Pocket Guide',
        'contact_email' => 'team@pocketguide.test',
        'enable_ai' => '1',
        'show_upcoming' => '1',
    ])->assertRedirect(route('admin.settings'));

    expect(SiteSetting::where('key', 'site_name')->first()->value)->toBe('Pocket Guide');
    expect(SiteSetting::where('key', 'enable_ai')->first()->value)->toBeTrue();

    $this->get(route('home'))->assertOk()->assertSee('Pocket Guide')->assertSee('mailto:team@pocketguide.test');
});

test('disabled public features are hidden and unavailable', function () {
    $this->put(route('admin.settings.update'), [
        'site_name' => 'Explora',
        'contact_email' => 'hello@explora.test',
        'enable_ai' => '0',
        'show_upcoming' => '0',
    ])->assertRedirect(route('admin.settings'));

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Ask Explora AI')
        ->assertDontSee('Upcoming mobiles')
        ->assertDontSee('AI Assistant');
    $this->get(route('ai'))->assertNotFound();
    $this->get(route('upcoming'))->assertNotFound();
});

test('site settings reject invalid identity values', function () {
    $this->from(route('admin.settings'))
        ->put(route('admin.settings.update'), [
            'site_name' => '',
            'contact_email' => 'not-an-email',
            'enable_ai' => 'yes',
            'show_upcoming' => '0',
        ])
        ->assertSessionHasErrors(['site_name', 'contact_email', 'enable_ai']);

    expect(SiteSetting::count())->toBe(0);
});

test('admin can edit homepage searches and testimonials which render from saved settings', function () {
    $this->put(route('admin.settings.update'), [
        'site_name' => 'Explora',
        'contact_email' => 'hello@explora.test',
        'enable_ai' => '1',
        'show_upcoming' => '1',
        'popular_searches' => ['Phones under 50k', 'Best camera phones'],
        'testimonials' => [
            ['name' => 'Sam Reader', 'role' => 'Photographer', 'quote' => 'Found a camera phone that fits my budget.', 'avatar' => 'https://example.com/sam.jpg'],
        ],
    ])->assertRedirect(route('admin.settings'));

    $this->get(route('home'))->assertOk()
        ->assertSee('Phones under 50k')->assertSee('Best camera phones')
        ->assertSee('Sam Reader')->assertSee('Found a camera phone that fits my budget.')
        ->assertDontSee('Ayesha K.');

    expect(SiteSetting::where('key', 'popular_searches')->first()->value)->toBe(['Phones under 50k', 'Best camera phones'])
        ->and(SiteSetting::where('key', 'testimonials')->first()->value[0]['name'])->toBe('Sam Reader');
});
