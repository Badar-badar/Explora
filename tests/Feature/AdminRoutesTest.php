<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin pages render successfully', function (string $path) {
    $this->get($path)->assertStatus(200);
})->with([
    '/admin',
    '/admin/mobiles',
    '/admin/mobiles/apple-iphone-15-pro-max/edit',
    '/admin/mobiles/create',
    '/admin/brands',
    '/admin/brands/apple/edit',
    '/admin/specifications',
    '/admin/specifications/display-refresh-rate/edit',
    '/admin/blogs',
    '/admin/blogs/create',
    '/admin/blogs/best-gaming-phones-2025',
    '/admin/blogs/best-gaming-phones-2025/edit',
    '/admin/prompts',
    '/admin/prompts/best-phone-under-50000/edit',
    '/admin/users',
    '/admin/comments',
    '/admin/settings',
]);

test('admin dashboard shows live catalog summaries and recent records', function () {
    $this->get(route('admin'))
        ->assertOk()
        ->assertSee('Published phones')
        ->assertSee('iPhone 15 Pro Max')
        ->assertSee('Phones by brand')
        ->assertDontSee('3,412')
        ->assertDontSee('Camera and battery are amazing at this price point');
});
