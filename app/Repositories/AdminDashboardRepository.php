<?php

namespace App\Repositories;

use App\Models\AiPrompt;
use App\Models\Article;
use App\Models\Brand;
use App\Models\Comment;
use App\Models\Mobile;

class AdminDashboardRepository
{
    public function summary(): array
    {
        $brands = Brand::query()
            ->withCount(['mobiles' => fn ($query) => $query->where('is_published', true)])
            ->get()
            ->filter(fn ($brand) => $brand->mobiles_count > 0)
            ->sortByDesc('mobiles_count')
            ->take(8)
            ->values();

        return [
            'counts' => [
                'mobiles' => Mobile::count(),
                'published_mobiles' => Mobile::where('is_published', true)->count(),
                'active_brands' => Brand::where('is_active', true)->count(),
                'pending_reviews' => Comment::where('status', 'Pending')->count(),
                'published_articles' => Article::where('status', 'Active')->whereNotNull('published_at')->count(),
                'active_prompts' => AiPrompt::where('is_active', true)->count(),
            ],
            'brands' => $brands,
            'recentMobiles' => Mobile::with('brand')->latest()->limit(6)->get(),
            'recentReviews' => Comment::with(['mobile.brand', 'user'])->latest()->limit(6)->get(),
            'recentArticles' => Article::with('author')->latest()->limit(5)->get(),
        ];
    }
}
