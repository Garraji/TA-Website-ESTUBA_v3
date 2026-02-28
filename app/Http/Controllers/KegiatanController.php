<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Extracurricular;
use App\Models\Gallery;
use Illuminate\Http\Request;

class KegiatanController extends Controller
{
    public function berita(Request $request)
    {
        $articles = Article::published()->orderByDesc('published_at')->get();
        $categories = ['Semua'] + $articles->pluck('category')->unique()->values()->toArray();

        $categoryColors = [
            'Akademik'    => 'bg-blue-100 text-blue-700',
            'Event'       => 'bg-purple-100 text-purple-700',
            'Kesehatan'   => 'bg-green-100 text-green-700',
            'Kegiatan'    => 'bg-yellow-100 text-yellow-700',
            'Olahraga'    => 'bg-orange-100 text-orange-700',
            'Organisasi'  => 'bg-indigo-100 text-indigo-700',
        ];

        // Transform to arrays for Alpine.js json_encode compatibility
        $articlesArray = $articles->map(fn($a) => [
            'title'    => $a->title,
            'slug'     => $a->slug,
            'category' => $a->category,
            'date'     => $a->formatted_date,
            'author'   => $a->author,
            'image'    => $a->image_url,
            'excerpt'  => $a->excerpt,
        ])->toArray();

        $recentArticles = $articles->take(4);

        return view('pages.kegiatan.berita', compact(
            'articlesArray', 'categories', 'categoryColors', 'recentArticles'
        ));
    }

    public function beritaDetail(string $slug)
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        $related = Article::published()
            ->where('category', $article->category)
            ->where('id', '!=', $article->id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        if ($related->isEmpty()) {
            $related = Article::published()
                ->where('id', '!=', $article->id)
                ->orderByDesc('published_at')
                ->take(3)
                ->get();
        }

        $categoryColors = [
            'Akademik'    => 'bg-blue-100 text-blue-700',
            'Event'       => 'bg-purple-100 text-purple-700',
            'Kesehatan'   => 'bg-green-100 text-green-700',
            'Kegiatan'    => 'bg-yellow-100 text-yellow-700',
            'Olahraga'    => 'bg-orange-100 text-orange-700',
            'Organisasi'  => 'bg-indigo-100 text-indigo-700',
        ];

        return view('pages.kegiatan.berita-detail', compact('article', 'related', 'categoryColors'));
    }

    public function galeri()
    {
        $galleriesCollection = Gallery::published()->orderByDesc('date')->with('photos')->get();
        $categories          = ['Semua'] + $galleriesCollection->pluck('category')->unique()->values()->toArray();

        // Pass as array for Alpine.js lightbox
        $galleriesArray = $galleriesCollection->map(fn($g) => [
            'title'    => $g->title,
            'slug'     => $g->slug,
            'category' => $g->category,
            'date'     => $g->formatted_date,
            'cover'    => $g->cover_url,
            'photos'   => $g->photos->map(fn($p) => [
                'src'     => $p->src_url,
                'caption' => $p->caption,
            ])->toArray(),
        ])->toArray();

        return view('pages.kegiatan.galeri', compact('galleriesArray', 'categories'));
    }

    public function galeriDetail(string $slug)
    {
        $gallery = Gallery::published()->where('slug', $slug)->with('photos')->firstOrFail();
        return view('pages.kegiatan.galeri-detail', compact('gallery'));
    }

    public function ekstrakurikuler()
    {
        $extracurriculars = Extracurricular::active()->get();

        // Pass as array (blade + Alpine modal uses json_encode per card)
        $extracurricularsArray = $extracurriculars->map(fn($e) => [
            'name'        => $e->name,
            'icon'        => $e->icon,
            'description' => $e->description,
            'day'         => $e->day,
            'time'        => $e->time_slot,
            'instructor'  => $e->instructor,
        ])->toArray();

        return view('pages.kegiatan.ekstrakurikuler', compact('extracurricularsArray'));
    }
}
