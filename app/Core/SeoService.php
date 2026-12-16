<?php
declare(strict_types=1);

final class SeoService
{
    public static function buildMeta(array $page, array $settings, string $currentPath): array
    {
        $brand = $settings['brand_name'] ?? 'UCHIYAT';
        $title = trim((string) ($page['meta_title'] ?? '')) ?: trim((string) ($page['title'] ?? $brand));
        $description = trim((string) ($page['meta_description'] ?? '')) ?: trim((string) ($page['subtitle'] ?? 'Kumaoni homestay, mountain café, and experiences in Deghat, Almora.'));
        $canonical = trim((string) ($page['canonical_url'] ?? '')) ?: App::absoluteUrl($currentPath);
        $ogTitle = trim((string) ($page['og_title'] ?? '')) ?: $title;
        $ogDescription = trim((string) ($page['og_description'] ?? '')) ?: $description;
        $isIndexable = (int) ($page['is_indexable'] ?? 1) === 1;

        return [
            'title' => $title,
            'description' => $description,
            'canonical' => $canonical,
            'og_title' => $ogTitle,
            'og_description' => $ogDescription,
            'og_image' => $page['og_image_url'] ?? '',
            'robots' => $isIndexable ? 'index,follow' : 'noindex,nofollow',
        ];
    }

    public static function buildJsonLd(array $page, array $settings, string $currentPath, array $breadcrumbs = []): array
    {
        $brand = $settings['brand_name'] ?? 'UCHIYAT';
        $baseUrl = App::absoluteUrl('/');
        $pageUrl = App::absoluteUrl($currentPath);
        $phone = $settings['phone_display'] ?? '+91 7906681573';

        $schemas = [];

        // Organization + LodgingBusiness (factual only, no invented ratings or unverified street numbers)
        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'LodgingBusiness',
            'name' => $brand,
            'url' => $baseUrl,
            'telephone' => $phone,
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Deghat',
                'addressRegion' => 'Almora, Uttarakhand',
                'addressCountry' => 'IN',
            ],
        ];

        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => $brand,
            'url' => $baseUrl,
        ];

        $schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => ($page['template'] ?? '') === 'travel-guides' ? 'Article' : 'WebPage',
            'name' => $page['title'] ?? $brand,
            'url' => $pageUrl,
            'description' => $page['meta_description'] ?? '',
        ];

        if (!empty($breadcrumbs)) {
            $items = [];
            foreach ($breadcrumbs as $idx => $crumb) {
                $items[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $crumb['label'],
                    'item' => App::absoluteUrl($crumb['url']),
                ];
            }
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $items,
            ];
        }

        return $schemas;
    }
}
