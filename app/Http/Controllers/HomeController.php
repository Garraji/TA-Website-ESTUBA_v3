<?php

namespace App\Http\Controllers;

use App\Models\Achievement;
use App\Models\Announcement;
use App\Models\Article;
use App\Models\Extracurricular;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Stat;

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

        return view('pages.home', compact(
            'heroSlides', 'announcement', 'stats',
            'achievements', 'news', 'galleries', 'extracurriculars'
        ));
    }
}
