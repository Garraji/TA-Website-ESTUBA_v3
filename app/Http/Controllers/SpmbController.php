<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\SeoService;

class SpmbController extends Controller
{
    public function index()
    {
        $spmb = SiteSetting::group('spmb');
        $seo  = SeoService::forPage('spmb', route('spmb'));

        return view('pages.spmb', compact('spmb', 'seo'));
    }
}
