<?php

namespace App\Http\Controllers;

use App\Repositories\SitemapRepository;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(SitemapRepository $sitemap): Response
    {
        return response()->view('seo.sitemap', ['urls' => $sitemap->publicUrls()])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
