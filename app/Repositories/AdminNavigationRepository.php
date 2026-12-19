<?php

namespace App\Repositories;

use App\Models\AiPrompt;
use App\Models\Article;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Mobile;
use App\Models\Specification;
use App\Models\User;

class AdminNavigationRepository
{
    public function groups(?User $user = null): array
    {
        $groups = [
            ['label' => 'Overview', 'items' => [
                ['to' => route('admin'), 'label' => 'Dashboard', 'icon' => 'layout-dashboard', 'exact' => true],
            ]],
            ['label' => 'Catalog', 'items' => [
                ['to' => route('admin.mobiles'), 'label' => 'Mobiles', 'icon' => 'smartphone', 'badge' => Mobile::count()],
                ['to' => route('admin.brands'), 'label' => 'Brands', 'icon' => 'tag', 'badge' => Brand::count()],
                ['to' => route('admin.categories'), 'label' => 'Categories', 'icon' => 'shapes', 'badge' => Category::count()],
                ['to' => route('admin.specifications'), 'label' => 'Specifications', 'icon' => 'list-tree', 'badge' => Specification::count()],
            ]],
            ['label' => 'Content', 'items' => [
                ['to' => route('admin.blogs'), 'label' => 'Blogs', 'icon' => 'newspaper', 'badge' => Article::count()],
                ['to' => route('admin.comments'), 'label' => 'Comments', 'icon' => 'message-square', 'badge' => Comment::where('status', 'Pending')->count()],
                ['to' => route('admin.prompts'), 'label' => 'AI Prompts', 'icon' => 'sparkles', 'badge' => AiPrompt::where('is_active', true)->count()],
            ]],
            ['label' => 'System', 'items' => [
                ['to' => route('admin.users'), 'label' => 'Users', 'icon' => 'users', 'badge' => User::count()],
                ['to' => route('admin.settings'), 'label' => 'Settings', 'icon' => 'settings'],
            ]],
        ];

        if ($user?->role === 'Editor') {
            return [[
                'label' => 'Content',
                'items' => $groups[2]['items'],
            ]];
        }

        return $groups;
    }
}
