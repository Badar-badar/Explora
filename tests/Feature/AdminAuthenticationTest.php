<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('guest admin requests redirect to login and admin login opens the dashboard', function () {
    $this->get(route('admin.mobiles'))->assertRedirect(route('login'));
    $admin = User::factory()->create(['name' => 'Site Admin', 'role' => 'Admin', 'status' => 'Active']);

    $this->get(route('login'))->assertOk()->assertSee('Sign in');
    $this->post(route('login.store'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect(route('admin.mobiles'));
    $this->assertAuthenticatedAs($admin);
    $this->get(route('admin'))->assertOk();
});

test('editors can manage editorial pages but cannot access administrator pages', function () {
    $editor = User::factory()->create(['role' => 'Editor', 'status' => 'Active']);

    $this->get(route('admin.blogs'))->assertRedirect(route('login'));
    $this->post(route('login.store'), ['email' => $editor->email, 'password' => 'password'])
        ->assertRedirect(route('admin.blogs'));
    $this->assertAuthenticatedAs($editor);
    $this->get(route('admin.blogs'))->assertOk();
    $this->get(route('admin.comments'))->assertOk();
    $this->get(route('admin.users'))->assertForbidden();
    $this->get(route('admin.settings'))->assertForbidden();
    $this->get(route('admin.mobiles'))->assertForbidden();
});

test('inactive and ordinary user accounts cannot sign in to admin', function () {
    $blocked = User::factory()->create(['role' => 'Admin', 'status' => 'Blocked']);
    $ordinary = User::factory()->create(['role' => 'User', 'status' => 'Active']);

    $this->from(route('login'))->post(route('login.store'), ['email' => $blocked->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->from(route('login'))->post(route('login.store'), ['email' => $ordinary->email, 'password' => 'password'])
        ->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('logout clears the authenticated session', function () {
    $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
    $this->actingAs($admin)->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();
});

test('a signed-in admin loses access as soon as the account becomes inactive', function () {
    $admin = User::factory()->create(['role' => 'Admin', 'status' => 'Active']);
    $this->actingAs($admin);

    $admin->update(['status' => 'Blocked']);
    $this->get(route('admin'))->assertRedirect(route('login'));
    $this->assertGuest();
});
