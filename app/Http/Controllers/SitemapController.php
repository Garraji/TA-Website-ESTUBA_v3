<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Gallery;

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
}
