<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;
use App\Services\SeoService;

class SitemapController extends Controller
{
    public function index()
    {
        $articles  = Article::published()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at']);

        $galleries = Gallery::published()
            ->orderByDesc('updated_at')
            ->get(['slug', 'updated_at']);

        return response()
            ->view('sitemap', compact('articles', 'galleries'))
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }

    public function robots()
    {
        if (!SeoService::shouldAllowIndexing()) {
            $content = "User-agent: *\nDisallow: /\n";

            return response($content)
                ->header('Content-Type', 'text/plain; charset=utf-8');
        }

        $content = "User-agent: *\nAllow: /\n\nSitemap: " . route('sitemap') . "\n";

        return response($content)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
