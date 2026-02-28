<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Achievement;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\Extracurricular;
use App\Models\Gallery;
use App\Models\HeroSlide;
use App\Models\Teacher;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'articles'     => Article::count(),
            'galleries'    => Gallery::count(),
            'teachers'     => Teacher::where('is_active', true)->count(),
            'achievements' => Achievement::count(),
            'extracurriculars' => Extracurricular::where('is_active', true)->count(),
            'hero_slides'  => HeroSlide::where('is_active', true)->count(),
            'unread_messages' => ContactMessage::unread()->count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();
        $recentArticles = Article::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages', 'recentArticles'));
    }
}
