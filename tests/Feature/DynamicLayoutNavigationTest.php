<?php

use App\Models\Brand;
use App\Models\User;
use App\Repositories\SiteSettingRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
});

test('public header and footer use active database brands and categories', function () {
    $response = $this->get(route('home'))->assertOk();

    $response->assertSee('Apple')
        ->assertSee(route('brands.detail', 'apple'), false)
        ->assertSee('Battery')
        ->assertSee(route('mobiles', ['category' => ['battery']]), false);
});

test('admin sidebar badges and account header reflect current data and user', function () {
    Brand::create(['name' => 'Layout Test Brand', 'slug' => 'layout-test-brand', 'is_active' => true]);
    app(SiteSettingRepository::class)->save([
        'site_name' => 'Pocket Guide',
        'contact_email' => 'hello@pocketguide.test',
        'enable_ai' => true,
        'show_upcoming' => true,
    ]);
    $admin = User::factory()->create(['name' => 'Morgan Admin', 'email' => 'morgan@example.test', 'role' => 'Admin', 'status' => 'Active']);

    $this->actingAs($admin)->get(route('admin.mobiles'))
        ->assertOk()
        ->assertSee('Pocket Guide')
        ->assertSee('Morgan Admin')
        ->assertSee('morgan@example.test')
        ->assertSee('>17</span>', false);
});
