<?php

use App\Models\SiteSetting;
use App\Models\User;
use App\Repositories\SiteSettingRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function sitePriceRanges(array $overrides = []): array
{
    $defaults = [
        'under-30000' => ['label' => 'Mobiles Under 30,000', 'description' => 'Great picks for tight budgets.', 'min' => '', 'max' => 30000],
        'under-50000' => ['label' => 'Mobiles Under 50,000', 'description' => 'Solid mid-range devices.', 'min' => '', 'max' => 50000],
        'under-100000' => ['label' => 'Mobiles Under 100,000', 'description' => 'Premium features without top-tier pricing.', 'min' => '', 'max' => 100000],
        'premium' => ['label' => 'Premium Mobiles', 'description' => 'Flagship experience, no compromises.', 'min' => 100000, 'max' => ''],
        'best-value' => ['label' => 'Best Value Mobiles', 'description' => 'Balanced performance and price.', 'min' => 30000, 'max' => 80000],
    ];

    return array_replace_recursive($defaults, $overrides);
}

function siteHomepageCopy(array $overrides = []): array
{
    return array_replace(app(SiteSettingRepository::class)->publicValues()['homepage_copy'], $overrides);
}

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can save settings and the public layout uses site identity values', function () {
    $this->put(route('admin.settings.update'), [
        'site_name' => 'Pocket Guide',
        'contact_email' => 'team@pocketguide.test',
        'enable_ai' => '1',
        'show_upcoming' => '1',
        'price_ranges' => sitePriceRanges(),
        'homepage_copy' => siteHomepageCopy(),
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
        'price_ranges' => sitePriceRanges(),
        'homepage_copy' => siteHomepageCopy(),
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
            'price_ranges' => sitePriceRanges(),
            'homepage_copy' => siteHomepageCopy(),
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
        'price_ranges' => sitePriceRanges(['under-50000' => ['label' => 'Everyday Picks', 'description' => 'Useful phones for sensible budgets.', 'max' => 70000]]),
        'homepage_copy' => siteHomepageCopy(['hero_title' => 'Find your next phone', 'features_compare_title' => 'Compare what matters']),
        'social_links' => [['label' => 'Explora on Instagram', 'url' => 'https://example.com/explora', 'icon' => 'bi-instagram']],
    ])->assertRedirect(route('admin.settings'));

    $this->get(route('home'))->assertOk()
        ->assertSee('Phones under 50k')->assertSee('Best camera phones')
        ->assertSee('Sam Reader')->assertSee('Found a camera phone that fits my budget.')
        ->assertSee('Everyday Picks')->assertSee('Find your next phone')->assertSee('Compare what matters')
        ->assertSee('href="https://example.com/explora"', false)
        ->assertDontSee('Ayesha K.');

    $this->get(route('price', 'under-50000'))->assertOk()
        ->assertSee('Everyday Picks')->assertSee('Useful phones for sensible budgets.');

    expect(SiteSetting::where('key', 'popular_searches')->first()->value)->toBe(['Phones under 50k', 'Best camera phones'])
        ->and(SiteSetting::where('key', 'testimonials')->first()->value[0]['name'])->toBe('Sam Reader');
});

test('site settings reject invalid price range boundaries', function () {
    $ranges = sitePriceRanges(['under-50000' => ['min' => 80000, 'max' => 50000]]);

    $this->from(route('admin.settings'))->put(route('admin.settings.update'), [
        'site_name' => 'Explora',
        'contact_email' => 'hello@explora.test',
        'enable_ai' => '1',
        'show_upcoming' => '1',
        'price_ranges' => $ranges,
    ])->assertSessionHasErrors('price_ranges.under-50000.max');

    expect(SiteSetting::count())->toBe(0);
});
