<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Http\Requests\Admin\UpdateArticleRequest;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function __construct(private readonly ArticleRepository $articles) {}

    public function index(): View { return view('admin.blogs.index', ['title' => 'Manage Blogs', 'articles' => $this->articles->allForAdmin()]); }
    public function create(): View { return view('admin.blogs.create', ['title' => 'New Blog Post']); }
    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $article = $this->articles->create($request->validated(), auth()->id());
        return to_route('admin.blogs.edit', $article)->with('status', 'Article created.');
    }
    public function show(string $slug): View
    {
        $article = $this->articles->findForAdmin($slug);
        return view('admin.blogs.show', ['title' => $article->title, 'blog' => $article]);
    }
    public function edit(string $slug): View
    {
        $article = $this->articles->findForAdmin($slug);
        return view('admin.blogs.edit', ['title' => 'Edit ' . $article->title, 'blog' => $article]);
    }
    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $this->articles->update($article, $request->validated());
        return to_route('admin.blogs')->with('status', 'Article updated.');
    }
    public function toggle(Article $article): RedirectResponse
    {
        $this->articles->togglePublication($article);
        return to_route('admin.blogs')->with('status', 'Publication status updated.');
    }
    public function destroy(Article $article): RedirectResponse
    {
        $this->articles->delete($article);
        return to_route('admin.blogs')->with('status', 'Article deleted.');
    }
}
