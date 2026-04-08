<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Extracurricular;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\SiteSetting;
use App\Models\Stat;
use App\Services\SeoService;

class HomeController extends Controller
{
    public function index()
    {
        $heroSlides   = HeroSlide::active()->get();
        $announcement = Announcement::getActive();
        $stats        = Stat::ordered()->get();
        $achievements = Achievement::orderByDesc('year')->orderByDesc('month')->take(4)->get();
        $news         = Article::published()->orderByDesc('published_at')->take(6)->get();
        $galleries    = Gallery::published()->orderByDesc('date')->take(8)->get();
        $extracurriculars = Extracurricular::active()->take(6)->get();
        $facilities   = Facility::active()->take(6)->get();
        $principal    = SiteSetting::group('principal');
        $seo          = SeoService::forPage('home', route('home'));

        return view('pages.home', compact(
            'heroSlides', 'announcement', 'stats',
            'achievements', 'news', 'galleries', 'extracurriculars', 'facilities', 'principal', 'seo'
        ));
    }
}
