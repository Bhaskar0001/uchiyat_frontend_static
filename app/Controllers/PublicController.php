<?php
declare(strict_types=1);

final class PublicController
{
    public function __construct(
        private PDO $pdo,
        private SiteRepository $repo
    ) {}

    public function dispatch(string $path): void
    {
        if ($path === '/sitemap.xml') {
            $this->renderSitemap();
            return;
        }
        if ($path === '/robots.txt') {
            $this->renderRobots();
            return;
        }
        if ($path === '/enquiry-submit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $ctrl = new EnquiryController($this->pdo, $this->repo);
            $ctrl->submit();
            return;
        }

        if (Router::handleRedirect($this->pdo, $path)) {
            return;
        }

        $settings = $this->repo->getSettings();
        $isAdmin = Auth::check();
        if (($settings['maintenance_mode'] ?? '0') === '1' && !$isAdmin) {
            http_response_code(503);
            $this->renderMaintenance($settings);
            return;
        }

        $slug = $path === '/' ? 'home' : ltrim($path, '/');
        $previewDraft = $isAdmin && isset($_GET['preview']) && $_GET['preview'] === '1';
        $page = $this->repo->getPageBySlug($slug, $previewDraft);

        if (!$page) {
            $this->render404($settings, $path);
            return;
        }

        $navTree = $this->repo->getNavigationTree();
        $footerColumns = $this->repo->getFooterColumnsWithLinks();
        $socialLinks = $this->repo->getSocialLinks();
        $breadcrumbs = $slug === 'home' ? [] : [
            ['label' => 'Home', 'url' => '/'],
            ['label' => $page['title'], 'url' => $path],
        ];
        $seoMeta = SeoService::buildMeta($page, $settings, $path);
        $jsonLd = SeoService::buildJsonLd($page, $settings, $path, $breadcrumbs);

        $data = [
            'page' => $page,
            'settings' => $settings,
            'navTree' => $navTree,
            'footerColumns' => $footerColumns,
            'socialLinks' => $socialLinks,
            'breadcrumbs' => $breadcrumbs,
            'seoMeta' => $seoMeta,
            'jsonLd' => $jsonLd,
            'currentPath' => $path,
        ];

        $template = $page['template'] ?? 'standard';
        switch ($template) {
            case 'home':
                $data['sections'] = $this->repo->getPageSections((int) $page['id']);
                $data['rooms'] = $this->repo->getPublishedRooms(true);
                $data['cafeMenu'] = $this->repo->getCafeMenu(true);
                $data['campingOptions'] = $this->repo->getCampingOptions();
                $data['experiences'] = $this->repo->getExperiences(true);
                $data['packages'] = $this->repo->getPackages(true);
                $data['destinations'] = $this->repo->getDestinations('destination', true);
                $data['testimonials'] = $this->repo->getApprovedTestimonials();
                $data['albums'] = $this->repo->getGalleryAlbumsWithItems();
                $data['faqs'] = $this->repo->getPublishedFaqs(true);
                $view = 'home.php';
                break;
            case 'homestay':
                $data['rooms'] = $this->repo->getPublishedRooms(false);
                $data['faqs'] = $this->repo->getPublishedFaqs(false);
                $view = 'homestay.php';
                break;
            case 'cafe':
                $data['cafeMenu'] = $this->repo->getCafeMenu(false);
                $view = 'cafe.php';
                break;
            case 'camping':
                $data['campingOptions'] = $this->repo->getCampingOptions();
                $view = 'camping.php';
                break;
            case 'experiences':
                $data['experiences'] = $this->repo->getExperiences(false);
                $view = 'experiences.php';
                break;
            case 'packages':
                $data['packages'] = $this->repo->getPackages(false);
                $view = 'packages.php';
                break;
            case 'destinations':
                $data['destinations'] = $this->repo->getDestinations('destination', false);
                $view = 'destinations.php';
                break;
            case 'travel-guides':
                $data['guides'] = $this->repo->getDestinations('travel_guide', false);
                $view = 'travel-guides.php';
                break;
            case 'gallery':
                $data['albums'] = $this->repo->getGalleryAlbumsWithItems();
                $view = 'gallery.php';
                break;
            case 'about':
                $data['testimonials'] = $this->repo->getApprovedTestimonials();
                $view = 'about.php';
                break;
            case 'contact':
                $data['packages'] = $this->repo->getPackages(false);
                $view = 'contact.php';
                break;
            case 'faqs':
                $data['faqs'] = $this->repo->getPublishedFaqs(false);
                $view = 'faqs.php';
                break;
            case 'legal':
            default:
                $view = 'legal.php';
                break;
        }

        $this->renderView($view, $data);
    }

    private function renderView(string $viewFile, array $data): void
    {
        extract($data, EXTR_SKIP);
        require APP_ROOT . '/includes/header.php';
        require APP_ROOT . '/pages/' . $viewFile;
        require APP_ROOT . '/includes/footer.php';
    }

    private function render404(array $settings, string $path): void
    {
        http_response_code(404);
        $page = [
            'title' => 'Page Not Found (404)',
            'subtitle' => 'The page you requested could not be found.',
            'meta_title' => '404 Page Not Found | ' . ($settings['brand_name'] ?? 'UCHIYAT'),
            'meta_description' => 'The requested page does not exist.',
            'is_indexable' => 0,
            'template' => '404',
        ];
        $data = [
            'page' => $page,
            'settings' => $settings,
            'navTree' => $this->repo->getNavigationTree(),
            'footerColumns' => $this->repo->getFooterColumnsWithLinks(),
            'socialLinks' => $this->repo->getSocialLinks(),
            'breadcrumbs' => [['label' => 'Home', 'url' => '/'], ['label' => '404', 'url' => $path]],
            'seoMeta' => SeoService::buildMeta($page, $settings, $path),
            'jsonLd' => [],
            'currentPath' => $path,
        ];
        $this->renderView('404.php', $data);
    }

    private function renderMaintenance(array $settings): void
    {
        $brand = App::e($settings['brand_name'] ?? 'UCHIYAT');
        $phone = App::e($settings['phone_display'] ?? '+91 7906681573');
        $wa = App::e($settings['whatsapp_number'] ?? '917906681573');
        echo "<!doctype html><html lang='en'><head><meta charset='utf-8'><meta name='viewport' content='width=device-width,initial-scale=1'><title>{$brand} — Maintenance</title></head><body style='font-family:system-ui,sans-serif;background:#F7F3EB;color:#222624;padding:3rem 1rem;text-align:center;'><h1>{$brand}</h1><p>We are currently updating our website. Please reach us directly on phone or WhatsApp at <a href='https://wa.me/{$wa}'>{$phone}</a>.</p></body></html>";
    }

    private function renderSitemap(): void
    {
        $settings = $this->repo->getSettings();
        header('Content-Type: application/xml; charset=utf-8');
        if (($settings['sitemap_enabled'] ?? '1') !== '1') {
            echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"></urlset>';
            return;
        }
        $pages = $this->repo->getPublishedPagesForSitemap();
        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($pages as $p) {
            $loc = $p['slug'] === 'home' ? App::absoluteUrl('/') : App::absoluteUrl('/' . $p['slug']);
            $lastmod = date('Y-m-d', strtotime((string) $p['updated_at']));
            echo "  <url>\n";
            echo '    <loc>' . App::e($loc) . "</loc>\n";
            echo '    <lastmod>' . App::e($lastmod) . "</lastmod>\n";
            echo "  </url>\n";
        }
        echo "</urlset>\n";
    }

    private function renderRobots(): void
    {
        $settings = $this->repo->getSettings();
        header('Content-Type: text/plain; charset=utf-8');
        $allowOai = ($settings['robots_allow_oai_searchbot'] ?? '1') === '1';
        $allowGpt = ($settings['robots_allow_gptbot'] ?? '0') === '1';

        echo "User-agent: *\n";
        echo "Allow: /\n";
        echo "Disallow: /admin/\n";
        echo "Disallow: /app/\n";
        echo "Disallow: /config/\n";
        echo "Disallow: /database/\n";
        echo "Disallow: /storage/\n";
        echo "Disallow: /install.php\n\n";

        echo "User-agent: OAI-SearchBot\n";
        echo ($allowOai ? "Allow: /\n\n" : "Disallow: /\n\n");

        echo "User-agent: GPTBot\n";
        echo ($allowGpt ? "Allow: /\n\n" : "Disallow: /\n\n");

        echo 'Sitemap: ' . App::absoluteUrl('/sitemap.xml') . "\n";
    }
}
