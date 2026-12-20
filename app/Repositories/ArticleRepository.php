<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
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
        $coverUpload = $data['cover_image_upload'] ?? null;
        unset($data['cover_image_upload']);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['user_id'] = $userId;
        $data['published_at'] = $data['status'] === 'Active' ? now() : null;
        if ($coverUpload instanceof UploadedFile) $data['cover_image'] = $coverUpload->store('articles', 'public');
        return Article::create($data);
    }

    public function update(Article $article, array $data): Article
    {
        $coverUpload = $data['cover_image_upload'] ?? null;
        unset($data['cover_image_upload']);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['published_at'] = $data['status'] === 'Active' ? ($article->published_at ?? now()) : null;
        $oldCover = $article->cover_image;
        if ($coverUpload instanceof UploadedFile) $data['cover_image'] = $coverUpload->store('articles', 'public');
        $article->update($data);
        if ($coverUpload instanceof UploadedFile && $oldCover && !str_starts_with($oldCover, 'http://') && !str_starts_with($oldCover, 'https://')) {
            Storage::disk('public')->delete($oldCover);
        }
        return $article->refresh();
    }

    public function togglePublication(Article $article): Article
    {
        $published = $article->status !== 'Active';
        $article->update(['status' => $published ? 'Active' : 'Draft', 'published_at' => $published ? now() : null]);
        return $article->refresh();
    }

    public function delete(Article $article): void
    {
        $cover = $article->cover_image;
        $article->delete();
        if ($cover && !str_starts_with($cover, 'http://') && !str_starts_with($cover, 'https://')) {
            Storage::disk('public')->delete($cover);
        }
    }
}
