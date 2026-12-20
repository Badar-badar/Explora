<?php

namespace App\Repositories;

use App\Models\Article;
use App\Models\Brand;
use App\Models\Mobile;

class SitemapRepository
{
    public function publicUrls(): array
    {
        $urls = [
            ['loc' => route('home')],
            ['loc' => route('mobiles')],
            ['loc' => route('brands')],
            ['loc' => route('reviews')],
        ];

        foreach (Mobile::where('is_published', true)->with('brand')->latest('updated_at')->get() as $mobile) {
            $urls[] = ['loc' => route('mobiles.show', $mobile->slug), 'lastmod' => $mobile->updated_at];
        }

        foreach (Brand::where('is_active', true)->orderBy('name')->get() as $brand) {
            $urls[] = ['loc' => route('brands.detail', $brand->slug), 'lastmod' => $brand->updated_at];
        }

        foreach (Article::where('status', 'Active')->whereNotNull('published_at')->where('published_at', '<=', now())->latest('updated_at')->get() as $article) {
            $urls[] = ['loc' => route('reviews.show', $article->slug), 'lastmod' => $article->updated_at];
        }

        $settings = app(SiteSettingRepository::class)->publicValues();
        if ($settings['show_upcoming']) {
            $urls[] = ['loc' => route('upcoming')];
        }

        foreach (array_keys($settings['price_ranges']) as $range) {
            $urls[] = ['loc' => route('price', $range)];
        }

        return $urls;
    }
}
