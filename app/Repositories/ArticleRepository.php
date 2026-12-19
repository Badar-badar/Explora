<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Support\Str;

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

    public function allForAdmin()
    {
        return Article::with('author')->latest()->get();
    }

    public function findForAdmin(string $slug): Article
    {
        return Article::with('author')->where('slug', $slug)->firstOrFail();
    }

    public function create(array $data, ?int $userId = null): Article
    {
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['user_id'] = $userId;
        $data['published_at'] = $data['status'] === 'Active' ? now() : null;
        return Article::create($data);
    }

    public function update(Article $article, array $data): Article
    {
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'Active' ? ($article->published_at ?? now()) : null;
        $article->update($data);
        return $article->refresh();
    }

    public function togglePublication(Article $article): Article
    {
        $published = $article->status !== 'Active';
        $article->update(['status' => $published ? 'Active' : 'Draft', 'published_at' => $published ? now() : null]);
        return $article->refresh();
    }

    public function delete(Article $article): void { $article->delete(); }
}
