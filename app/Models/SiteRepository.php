<?php
declare(strict_types=1);

final class SiteRepository
{
    public function __construct(private PDO $pdo) {}

    public function getSettings(): array
    {
        $rows = $this->pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['setting_key']] = (string) ($r['setting_value'] ?? '');
        }
        return $out;
    }

    public function getNavigationTree(): array
    {
        $rows = $this->pdo->query(
            'SELECT * FROM navigation_items WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();

        $byParent = [];
        foreach ($rows as $row) {
            $pid = $row['parent_id'] ? (int) $row['parent_id'] : 0;
            $byParent[$pid][] = $row;
        }

        $top = $byParent[0] ?? [];
        foreach ($top as &$item) {
            $item['children'] = $byParent[(int) $item['id']] ?? [];
        }
        return $top;
    }

    public function getFooterColumnsWithLinks(): array
    {
        $cols = $this->pdo->query(
            'SELECT * FROM footer_columns WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
        $links = $this->pdo->query(
            'SELECT * FROM footer_links WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();

        $byCol = [];
        foreach ($links as $l) {
            $byCol[(int) $l['column_id']][] = $l;
        }
        foreach ($cols as &$c) {
            $c['links'] = $byCol[(int) $c['id']] ?? [];
        }
        return $cols;
    }

    public function getSocialLinks(): array
    {
        return $this->pdo->query(
            'SELECT * FROM social_links WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC'
        )->fetchAll();
    }

    public function getPageBySlug(string $slug, bool $includeDraft = false): ?array
    {
        $sql = 'SELECT p.*, 
                mh.file_path AS hero_file_path, mh.webp_path AS hero_webp_path, mh.alt_text AS hero_alt,
                mhm.file_path AS hero_mobile_file_path, mhm.webp_path AS hero_mobile_webp_path,
                mog.file_path AS og_file_path
                FROM pages p
                LEFT JOIN media mh ON p.hero_media_id = mh.id
                LEFT JOIN media mhm ON p.hero_mobile_media_id = mhm.id
                LEFT JOIN media mog ON p.og_media_id = mog.id
                WHERE p.slug = ?';
        if (!$includeDraft) {
            $sql .= " AND p.status = 'published'";
        }
        $sql .= ' LIMIT 1';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$slug]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['og_image_url'] = !empty($row['og_file_path']) ? App::absoluteUrl('/uploads/' . $row['og_file_path']) : '';
        return $row;
    }

    public function getPageSections(int $pageId): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT ps.*, 
                    mb.file_path AS bg_file_path, mb.webp_path AS bg_webp_path, mb.alt_text AS bg_alt,
                    mbm.file_path AS mobile_bg_file_path, mbm.webp_path AS mobile_bg_webp_path
             FROM page_sections ps
             LEFT JOIN media mb ON ps.background_media_id = mb.id
             LEFT JOIN media mbm ON ps.mobile_background_media_id = mbm.id
             WHERE ps.page_id = ? AND ps.is_visible = 1
             ORDER BY ps.sort_order ASC, ps.id ASC'
        );
        $stmt->execute([$pageId]);
        return $stmt->fetchAll();
    }

    public function getPublishedRooms(bool $featuredOnly = false): array
    {
        $sql = 'SELECT r.*, m.file_path, m.webp_path, m.alt_text, m.width, m.height
                FROM rooms r
                LEFT JOIN media m ON r.media_id = m.id
                WHERE r.status = "published"';
        if ($featuredOnly) {
            $sql .= ' AND r.is_featured = 1';
        }
        $sql .= ' ORDER BY r.sort_order ASC, r.id ASC';
        $rooms = $this->pdo->query($sql)->fetchAll();

        if (empty($rooms)) {
            return [];
        }

        $amenities = $this->pdo->query('SELECT * FROM room_amenities ORDER BY sort_order ASC, id ASC')->fetchAll();
        $byRoom = [];
        foreach ($amenities as $a) {
            $byRoom[(int) $a['room_id']][] = $a;
        }
        foreach ($rooms as &$room) {
            $room['amenities'] = $byRoom[(int) $room['id']] ?? [];
        }
        return $rooms;
    }

    public function getCafeMenu(bool $featuredOnly = false): array
    {
        $cats = $this->pdo->query('SELECT * FROM cafe_categories WHERE is_visible = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
        $sql = 'SELECT * FROM cafe_items WHERE status = "published"';
        if ($featuredOnly) {
            $sql .= ' AND is_featured = 1';
        }
        $sql .= ' ORDER BY sort_order ASC, id ASC';
        $items = $this->pdo->query($sql)->fetchAll();

        $byCat = [];
        foreach ($items as $item) {
            $byCat[(int) $item['category_id']][] = $item;
        }
        foreach ($cats as &$cat) {
            $cat['items'] = $byCat[(int) $cat['id']] ?? [];
        }
        return $cats;
    }

    public function getCampingOptions(): array
    {
        return $this->pdo->query(
            'SELECT c.*, m.file_path, m.webp_path, m.alt_text, m.width, m.height
             FROM camping_options c
             LEFT JOIN media m ON c.media_id = m.id
             WHERE c.status = "published"
             ORDER BY c.sort_order ASC, c.id ASC'
        )->fetchAll();
    }

    public function getExperiences(bool $featuredOnly = false): array
    {
        $sql = 'SELECT e.*, m.file_path, m.webp_path, m.alt_text, m.width, m.height
                FROM experiences e
                LEFT JOIN media m ON e.media_id = m.id
                WHERE e.status = "published"';
        if ($featuredOnly) {
            $sql .= ' AND e.is_featured = 1';
        }
        $sql .= ' ORDER BY e.sort_order ASC, e.id ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getPackages(bool $featuredOnly = false): array
    {
        $sql = 'SELECT p.*, m.file_path, m.webp_path, m.alt_text, m.width, m.height
                FROM packages p
                LEFT JOIN media m ON p.media_id = m.id
                WHERE p.status = "published"';
        if ($featuredOnly) {
            $sql .= ' AND p.is_featured = 1';
        }
        $sql .= ' ORDER BY p.sort_order ASC, p.id ASC';
        $packages = $this->pdo->query($sql)->fetchAll();
        if (empty($packages)) {
            return [];
        }
        $days = $this->pdo->query('SELECT * FROM package_days ORDER BY day_number ASC, id ASC')->fetchAll();
        $byPkg = [];
        foreach ($days as $d) {
            $byPkg[(int) $d['package_id']][] = $d;
        }
        foreach ($packages as &$pkg) {
            $pkg['days'] = $byPkg[(int) $pkg['id']] ?? [];
        }
        return $packages;
    }

    public function getDestinations(?string $guideType = null, bool $featuredOnly = false): array
    {
        $sql = 'SELECT d.*, m.file_path, m.webp_path, m.alt_text, m.width, m.height
                FROM destinations d
                LEFT JOIN media m ON d.media_id = m.id
                WHERE d.status = "published"';
        $params = [];
        if ($guideType !== null) {
            $sql .= ' AND d.guide_type = ?';
            $params[] = $guideType;
        }
        if ($featuredOnly) {
            $sql .= ' AND d.is_featured = 1';
        }
        $sql .= ' ORDER BY d.sort_order ASC, d.id ASC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getApprovedTestimonials(): array
    {
        return $this->pdo->query(
            'SELECT * FROM testimonials WHERE status = "approved" ORDER BY sort_order ASC, id DESC'
        )->fetchAll();
    }

    public function getGalleryAlbumsWithItems(): array
    {
        $albums = $this->pdo->query(
            'SELECT ga.*, m.file_path AS cover_path, m.alt_text AS cover_alt
             FROM gallery_albums ga
             LEFT JOIN media m ON ga.cover_media_id = m.id
             WHERE ga.status = "published"
             ORDER BY ga.sort_order ASC, ga.id ASC'
        )->fetchAll();

        $items = $this->pdo->query(
            'SELECT gi.*, m.file_path, m.thumbnail_path, m.webp_path, m.alt_text, m.caption AS media_caption, m.width, m.height, m.is_owner_verified
             FROM gallery_items gi
             INNER JOIN media m ON gi.media_id = m.id
             WHERE gi.is_visible = 1
             ORDER BY gi.sort_order ASC, gi.id ASC'
        )->fetchAll();

        $byAlbum = [];
        foreach ($items as $it) {
            $byAlbum[(int) $it['album_id']][] = $it;
        }
        foreach ($albums as &$al) {
            $al['items'] = $byAlbum[(int) $al['id']] ?? [];
        }
        return $albums;
    }

    public function getPublishedFaqs(bool $featuredOnly = false): array
    {
        $sql = 'SELECT * FROM faqs WHERE status = "published"';
        if ($featuredOnly) {
            $sql .= ' AND is_featured = 1';
        }
        $sql .= ' ORDER BY category ASC, sort_order ASC, id ASC';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function getPublishedPagesForSitemap(): array
    {
        return $this->pdo->query(
            'SELECT slug, updated_at FROM pages WHERE status = "published" AND is_indexable = 1 ORDER BY id ASC'
        )->fetchAll();
    }
}
