<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed(\Database\Seeders\DemoContentSeeder::class);
    $this->actingAs(User::factory()->create(['role' => 'Admin', 'status' => 'Active']));
});

test('admin user list searches database records', function () {
    User::factory()->create(['name' => 'Mina Example', 'email' => 'mina@example.test', 'role' => 'Editor', 'status' => 'Pending']);
    User::factory()->create(['name' => 'Other Member', 'email' => 'other@example.test']);

    $this->get(route('admin.users', ['q' => 'mina']))
        ->assertOk()
        ->assertSee('Mina Example')
        ->assertDontSee('Other Member');
});

test('admin can update a user role and status', function () {
    $user = User::factory()->create(['role' => 'User', 'status' => 'Pending']);

    $this->get(route('admin.users.edit', $user))->assertOk()->assertSee('Edit User Access');
    $this->put(route('admin.users.update', $user), ['role' => 'Editor', 'status' => 'Active'])
        ->assertRedirect(route('admin.users'));

    expect($user->fresh()->role)->toBe('Editor')->and($user->fresh()->status)->toBe('Active');
});

test('admin user access update rejects unsupported roles and statuses', function () {
    $user = User::factory()->create(['role' => 'User', 'status' => 'Active']);

    $this->from(route('admin.users.edit', $user))
        ->put(route('admin.users.update', $user), ['role' => 'Owner', 'status' => 'Suspended'])
        ->assertSessionHasErrors(['role', 'status']);

    expect($user->fresh()->role)->toBe('User')->and($user->fresh()->status)->toBe('Active');
});
