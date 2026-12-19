<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->seed();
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
    '/admin/blogs/explora-launches-new-ai-feature',
    '/admin/blogs/explora-launches-new-ai-feature/edit',
    '/admin/prompts',
    '/admin/prompts/best-phone-under-50000/edit',
    '/admin/users',
    '/admin/users/u1/edit',
    '/admin/comments',
    '/admin/settings',
]);
