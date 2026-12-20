<?php

use App\Models\Mobile;
use App\Models\Specification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin can create a specification and it is available to mobiles and public details', function () {
    $this->post(route('admin.specifications.store'), [
        'group' => 'Connectivity',
        'key' => 'Wi-Fi version',
        'type' => 'Text',
        'unit' => null,
        'sort_order' => 20,
    ])->assertRedirect(route('admin.specifications'));

    $specification = Specification::where('slug', 'connectivity-wi-fi-version')->firstOrFail();
    $this->get(route('admin.mobiles.create'))->assertOk()->assertSee('Wi-Fi version');

    $mobile = Mobile::where('slug', 'apple-iphone-15-pro-max')->firstOrFail();
    $mobile->specifications()->attach($specification->id, ['value' => 'Wi-Fi 7']);

    $this->get(route('mobiles.show', $mobile->slug))
        ->assertOk()
        ->assertSee('Wi-Fi version')
        ->assertSee('Wi-Fi 7');
});

test('admin can update and delete a specification', function () {
    $specification = Specification::where('slug', 'display-refresh-rate')->firstOrFail();

    $this->put(route('admin.specifications.update', $specification), [
        'group' => 'Display',
        'key' => 'Maximum refresh rate',
        'slug' => 'display-maximum-refresh-rate',
        'type' => 'Number',
        'unit' => 'Hz',
        'sort_order' => 1,
    ])->assertRedirect(route('admin.specifications'));

    $this->assertDatabaseHas('specifications', [
        'id' => $specification->id,
        'key' => 'Maximum refresh rate',
        'slug' => 'display-maximum-refresh-rate',
    ]);

    $specification->refresh();
    $this->delete(route('admin.specifications.destroy', $specification))
        ->assertRedirect(route('admin.specifications'));

    $this->assertDatabaseMissing('specifications', ['id' => $specification->id]);
});
