<?php

use App\Models\SiteSetting;

it('uses noindex by default in testing environment', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('name="robots" content="noindex, nofollow"', false);
    $response->assertSee('name="googlebot" content="noindex, nofollow"', false);
});

it('uses index meta robots when indexing is enabled in seo settings', function () {
    SiteSetting::set('seo_allow_indexing', '1', 'seo');

    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('name="robots" content="index, follow"', false);
    $response->assertSee('name="googlebot" content="index, follow"', false);
});

it('serves robots.txt with disallow when indexing is disabled', function () {
    SiteSetting::set('seo_allow_indexing', '0', 'seo');

    $response = $this->get('/robots.txt');

    $response->assertOk();
    $response->assertSee('User-agent: *', false);
    $response->assertSee('Disallow: /', false);
});

it('serves robots.txt with allow and sitemap when indexing is enabled', function () {
    SiteSetting::set('seo_allow_indexing', '1', 'seo');

    $response = $this->get('/robots.txt');

    $response->assertOk();
    $response->assertSee('User-agent: *', false);
    $response->assertSee('Allow: /', false);
    $response->assertSee('Sitemap: ' . route('sitemap'), false);
});
