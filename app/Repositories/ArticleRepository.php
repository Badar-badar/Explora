<?php

namespace App\Repositories;

use App\Models\Article;

class ArticleRepository
{
    public function latestPublished(int $limit = 6)
    {
        return Article::with('author')->where('status', 'Active')->whereNotNull('published_at')->where('published_at', '<=', now())->latest('published_at')->limit($limit)->get();
    }

    public function findPublished(string $slug): Article
    {
        return Article::with('author')->where('status', 'Active')->whereNotNull('published_at')->where('published_at', '<=', now())->where('slug', $slug)->firstOrFail();
    }
}
