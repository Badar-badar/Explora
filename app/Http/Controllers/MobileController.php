<?php

namespace App\Http\Controllers;

use App\Http\Requests\CatalogFilterRequest;
use App\Http\Requests\StoreCommentRequest;
use App\Repositories\BrandRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\MobileRepository;
use App\Repositories\CommentRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\View\View;

class MobileController extends Controller
{
    public function __construct(
        private readonly MobileRepository $mobiles,
        private readonly BrandRepository $brands,
        private readonly CategoryRepository $categories,
        private readonly CommentRepository $comments,
    ) {}

    public function index(CatalogFilterRequest $request): View
    {
        $filters = $request->validated();
        $filters['search'] = $filters['search'] ?? $filters['q'] ?? '';
        $filters += ['price' => 500000, 'sort' => 'latest'];
        $all = $this->mobiles->catalog($filters);
        $perPage = 9;
        $page = min(LengthAwarePaginator::resolveCurrentPage(), max(1, (int) ceil($all->count() / $perPage)));
        $items = new LengthAwarePaginator($all->forPage($page, $perPage)->values(), $all->count(), $perPage, $page, ['path' => $request->url(), 'query' => $request->query()]);

        return view('pages.mobiles', [
            'title' => 'All Mobiles',
            'metaDescription' => 'Browse smartphone specifications, prices, ratings, and features. Filter published phones by brand, budget, memory, and more.',
            'canonicalUrl' => route('mobiles'),
            'metaRobots' => $request->query->count() ? 'noindex,follow' : 'index,follow',
            'phones' => $items, 'allPhones' => $all,
            'brands' => $this->brands->activeNames(), 'categories' => $this->categories->activeForPublic(),
            'filters' => array_merge(['search' => '', 'brand' => [], 'ram' => [], 'storage' => [], 'network' => [], 'status' => [], 'category' => [], 'refresh' => [], 'rating' => [], 'price' => 500000, 'sort' => 'latest'], $filters),
        ]);
    }

    public function show(string $slug): View
    {
        $phone = $this->mobiles->findPublished($slug);
        abort_unless($phone, 404);
        $similar = $this->mobiles->catalog(['brand' => [$phone['brand']], 'sort' => 'latest'])->where('slug', '!=', $slug)->take(4)->all();

        $description = $phone['description'] ?: ($phone['aiSummary'] ?: sprintf('%s %s specifications, price, features, and user reviews.', $phone['brand'], $phone['model']));
        return view('pages.mobile-detail', [
            'title' => $phone['brand'] . ' ' . $phone['model'],
            'metaDescription' => \Illuminate\Support\Str::limit(strip_tags($description), 155),
            'metaImage' => $phone['image'],
            'canonicalUrl' => route('mobiles.show', $slug),
            'phone' => $phone, 'similar' => $similar,
        ]);
    }

    public function storeComment(StoreCommentRequest $request, string $slug): \Illuminate\Http\RedirectResponse
    {
        $mobile = $this->mobiles->findPublishedModel($slug);
        abort_unless($mobile, 404);
        $this->comments->createPending($mobile, $request->validated());
        return redirect()->to(route('mobiles.show', $slug) . '#reviews')->with('status', 'Thanks. Your review will appear after moderation.');
    }
}
