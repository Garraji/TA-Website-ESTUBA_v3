<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\SeoService;

class SpmbController extends Controller
{
    public function index()
    {
        $spmb     = SiteSetting::group('spmb');
        $schedule = json_decode($spmb['spmb_schedule'] ?? '[]', true) ?? [];
        $seo      = SeoService::forPage('spmb', route('spmb'));

        return view('pages.spmb', compact('spmb', 'schedule', 'seo'));
    }
}
