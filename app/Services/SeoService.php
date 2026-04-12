<?php

namespace App\Services;

use App\Models\Article;
use App\Models\Gallery;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

class SeoService
{
    /** Cached globals for the current request */
    private static ?array $globals = null;

    private static function globals(): array
    {
        if (self::$globals === null) {
            self::$globals = SiteSetting::group('seo');
        }
        return self::$globals;
    }

    private static function siteName(): string
    {
        return self::globals()['seo_site_name'] ?? 'SDN 1 Banjaran';
    }

    private static function separator(): string
    {
        return self::globals()['seo_title_separator'] ?? ' - ';
    }

    private static function defaultDescription(): string
    {
        return self::globals()['seo_default_description'] ?? '';
    }

    private static function defaultOgImage(): string
    {
        return self::toAbsoluteUrl(self::globals()['seo_default_og_image'] ?? '');
    }

    private static function toAbsoluteUrl(?string $value): string
    {
        $value = trim((string) $value);
        if ($value === '') {
            return '';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return url($value);
    }

    /**
     * Build the full page title: "{page title}{separator}{site name}"
     */
    public static function fullTitle(string $pageTitle): string
    {
        return $pageTitle . self::separator() . self::siteName();
    }

    /**
     * Get SEO data for a static page key (e.g. "home", "profil_tentang").
     */
    public static function forPage(string $pageKey, string $canonicalUrl): array
    {
        $raw     = SiteSetting::get('seo_page_' . $pageKey, '{}');
        $page    = json_decode($raw, true) ?? [];

        $title       = !empty($page['title'])       ? $page['title']       : self::siteName();
        $description = !empty($page['description']) ? Str::limit(trim($page['description']), 160) : self::defaultDescription();
        $ogImage     = !empty($page['og_image']) ? self::toAbsoluteUrl($page['og_image']) : self::defaultOgImage();

        return [
            'title'       => $title,
            'full_title'  => self::fullTitle($title),
            'description' => $description,
            'og_image'    => $ogImage,
            'og_type'     => 'website',
            'canonical'   => $canonicalUrl,
            'site_name'   => self::siteName(),
        ];
    }

    /**
     * Get SEO data for an article detail page.
     */
    public static function forArticle(Article $article, string $canonicalUrl): array
    {
        $title = $article->title;

        $description = $article->excerpt
            ? $article->excerpt
            : Str::limit(strip_tags($article->content ?? ''), 160);

        $description = Str::limit(trim($description), 160);

        if (empty($description)) {
            $description = self::defaultDescription();
        }

        $ogImage = $article->image
            ? (str_starts_with($article->image, 'http') ? $article->image : asset('storage/' . $article->image))
            : self::defaultOgImage();

        $publishedAt = $article->published_at ?? $article->updated_at;
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'description' => $description,
            'mainEntityOfPage' => $canonicalUrl,
            'url' => $canonicalUrl,
            'datePublished' => optional($publishedAt)?->toAtomString(),
            'dateModified' => optional($article->updated_at)?->toAtomString(),
            'author' => [
                '@type' => 'Person',
                'name' => $article->author ?: self::siteName(),
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => self::siteName(),
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => asset('images/logo_sd.png'),
                ],
            ],
        ];

        if (!empty($ogImage)) {
            $schema['image'] = [$ogImage];
        }

        return [
            'title'       => $title,
            'full_title'  => self::fullTitle($title),
            'description' => $description,
            'og_image'    => $ogImage,
            'og_type'     => 'article',
            'canonical'   => $canonicalUrl,
            'site_name'   => self::siteName(),
            'schema'      => $schema,
        ];
    }

    /**
     * Get SEO data for a gallery detail page.
     */
    public static function forGallery(Gallery $gallery, string $canonicalUrl): array
    {
        $title = $gallery->title;

        $description = !empty($gallery->description)
            ? Str::limit($gallery->description, 160)
            : self::defaultDescription();

        $ogImage = $gallery->cover_image
            ? (str_starts_with($gallery->cover_image, 'http') ? $gallery->cover_image : asset('storage/' . $gallery->cover_image))
            : self::defaultOgImage();

        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'CollectionPage',
            'name' => $title,
            'description' => $description,
            'url' => $canonicalUrl,
        ];

        if (!empty($ogImage)) {
            $schema['image'] = [$ogImage];
        }

        return [
            'title'       => $title,
            'full_title'  => self::fullTitle($title),
            'description' => $description,
            'og_image'    => $ogImage,
            'og_type'     => 'website',
            'canonical'   => $canonicalUrl,
            'site_name'   => self::siteName(),
            'schema'      => $schema,
        ];
    }
}
