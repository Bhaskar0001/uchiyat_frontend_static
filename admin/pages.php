<?php
declare(strict_types=1);
$adminTitle = 'Pages & Homepage Sections';
require __DIR__ . '/includes/layout_top.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $flash = 'Invalid CSRF token.';
    } elseif (isset($_POST['save_page'])) {
        $id = (int) ($_POST['page_id'] ?? 0);
        $title = Validator::sanitizeText($_POST['title'] ?? '', 200);
        $subtitle = Validator::sanitizeText($_POST['subtitle'] ?? '', 300);
        $slug = Validator::slugify((string) ($_POST['slug'] ?? ''));
        $content = trim((string) ($_POST['content'] ?? ''));
        $metaTitle = Validator::sanitizeText($_POST['meta_title'] ?? '', 200);
        $metaDesc = Validator::sanitizeText($_POST['meta_description'] ?? '', 320);
        $canonical = Validator::sanitizeText($_POST['canonical_url'] ?? '', 255);
        $heroMediaId = !empty($_POST['hero_media_id']) ? (int) $_POST['hero_media_id'] : null;
        $heroMobileId = !empty($_POST['hero_mobile_media_id']) ? (int) $_POST['hero_mobile_media_id'] : null;
        $ogMediaId = !empty($_POST['og_media_id']) ? (int) $_POST['og_media_id'] : null;
        $isIndexable = !empty($_POST['is_indexable']) ? 1 : 0;
        $status = ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published';

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE pages SET title=?, subtitle=?, content=?, meta_title=?, meta_description=?, canonical_url=?, hero_media_id=?, hero_mobile_media_id=?, og_media_id=?, is_indexable=?, status=? WHERE id=?');
            $stmt->execute([$title, $subtitle, $content, $metaTitle, $metaDesc, $canonical ?: null, $heroMediaId, $heroMobileId, $ogMediaId, $isIndexable, $status, $id]);
            Auth::logActivity($pdo, $currentAdmin['id'], 'page_update', 'pages', $id, 'Updated page ' . $title);
            $flash = 'Page updated.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO pages (slug, title, subtitle, template, content, meta_title, meta_description, canonical_url, hero_media_id, hero_mobile_media_id, og_media_id, is_indexable, status) VALUES (?, ?, ?, "legal", ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$slug, $title, $subtitle, $content, $metaTitle, $metaDesc, $canonical ?: null, $heroMediaId, $heroMobileId, $ogMediaId, $isIndexable, $status]);
            Auth::logActivity($pdo, $currentAdmin['id'], 'page_create', 'pages', (int) $pdo->lastInsertId(), 'Created page ' . $slug);
            $flash = 'New page created.';
        }
    } elseif (isset($_POST['save_section'])) {
        $secId = (int) ($_POST['section_id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE page_sections SET title=?, subtitle=?, body=?, cta_label=?, cta_url=?, secondary_cta_label=?, secondary_cta_url=?, background_media_id=?, mobile_background_media_id=?, overlay_opacity=?, spacing=?, theme=?, sort_order=?, is_visible=? WHERE id=?');
        $stmt->execute([
            Validator::sanitizeText($_POST['sec_title'] ?? '', 255),
            Validator::sanitizeText($_POST['sec_subtitle'] ?? '', 300),
            Validator::sanitizeMultiline($_POST['sec_body'] ?? '', 3000),
            Validator::sanitizeText($_POST['cta_label'] ?? '', 120) ?: null,
            Validator::sanitizeText($_POST['cta_url'] ?? '', 255) ?: null,
            Validator::sanitizeText($_POST['secondary_cta_label'] ?? '', 120) ?: null,
            Validator::sanitizeText($_POST['secondary_cta_url'] ?? '', 255) ?: null,
            !empty($_POST['background_media_id']) ? (int) $_POST['background_media_id'] : null,
            !empty($_POST['mobile_background_media_id']) ? (int) $_POST['mobile_background_media_id'] : null,
            max(0, min(0.9, (float) ($_POST['overlay_opacity'] ?? 0.45))),
            in_array($_POST['spacing'] ?? 'normal', ['compact','normal','spacious'], true) ? $_POST['spacing'] : 'normal',
            in_array($_POST['theme'] ?? 'cream', ['cream','forest','earth','charcoal','white'], true) ? $_POST['theme'] : 'cream',
            (int) ($_POST['sort_order'] ?? 0),
            !empty($_POST['is_visible']) ? 1 : 0,
            $secId,
        ]);
        Auth::logActivity($pdo, $currentAdmin['id'], 'section_update', 'page_sections', $secId, 'Updated homepage section');
        $flash = 'Homepage section saved.';
    }
}

$mediaList = $pdo->query('SELECT id, original_name, file_path FROM media ORDER BY id DESC')->fetchAll();
$pages = $pdo->query('SELECT * FROM pages ORDER BY id ASC')->fetchAll();
$editPageId = isset($_GET['edit_page']) ? (int) $_GET['edit_page'] : 0;
$editPage = null;
foreach ($pages as $p) {
    if ((int) $p['id'] === $editPageId) {
        $editPage = $p;
        break;
    }
}

$homePage = $pdo->query("SELECT id FROM pages WHERE slug = 'home' LIMIT 1")->fetch();
$sections = $homePage ? $pdo->query('SELECT * FROM page_sections WHERE page_id = ' . (int) $homePage['id'] . ' ORDER BY sort_order ASC, id ASC')->fetchAll() : [];
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;"><?= $editPage ? 'Edit Page: ' . App::e($editPage['title']) : 'Create New Custom Page' ?></h2>
  <form method="post">
    <?= Security::csrfField() ?>
    <input type="hidden" name="page_id" value="<?= (int) ($editPage['id'] ?? 0) ?>">
    <div class="form-row">
      <div><label>Title</label><input type="text" name="title" required value="<?= App::e($editPage['title'] ?? '') ?>"></div>
      <div><label>Slug <?= $editPage ? '(fixed for core pages)' : '' ?></label><input type="text" name="slug" <?= $editPage ? 'readonly' : 'required' ?> value="<?= App::e($editPage['slug'] ?? '') ?>"></div>
      <div><label>Status</label><select name="status"><option value="published"<?= ($editPage['status'] ?? '') === 'published' ? ' selected' : '' ?>>Published</option><option value="draft"<?= ($editPage['status'] ?? '') === 'draft' ? ' selected' : '' ?>>Draft</option></select></div>
    </div>
    <div class="form-row">
      <div><label>Subtitle</label><input type="text" name="subtitle" value="<?= App::e($editPage['subtitle'] ?? '') ?>"></div>
      <div><label>Meta Title (SEO)</label><input type="text" name="meta_title" value="<?= App::e($editPage['meta_title'] ?? '') ?>"></div>
      <div><label>Canonical URL (optional)</label><input type="text" name="canonical_url" value="<?= App::e($editPage['canonical_url'] ?? '') ?>"></div>
    </div>
    <div style="margin-bottom:.85rem;"><label>Meta Description (SEO)</label><input type="text" name="meta_description" value="<?= App::e($editPage['meta_description'] ?? '') ?>"></div>
    <div class="form-row">
      <div>
        <label>Hero Desktop Image</label>
        <select name="hero_media_id"><option value="">— None —</option>
          <?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"<?= (int) ($editPage['hero_media_id'] ?? 0) === (int) $m['id'] ? ' selected' : '' ?>><?= App::e($m['original_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Hero Mobile Image</label>
        <select name="hero_mobile_media_id"><option value="">— Same as Desktop —</option>
          <?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"<?= (int) ($editPage['hero_mobile_media_id'] ?? 0) === (int) $m['id'] ? ' selected' : '' ?>><?= App::e($m['original_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div>
        <label>Open Graph Image</label>
        <select name="og_media_id"><option value="">— None —</option>
          <?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"<?= (int) ($editPage['og_media_id'] ?? 0) === (int) $m['id'] ? ' selected' : '' ?>><?= App::e($m['original_name']) ?></option><?php endforeach; ?>
        </select>
      </div>
    </div>
    <div style="margin-bottom:.85rem;"><label>Page Content / Intro</label><textarea name="content" rows="4"><?= App::e($editPage['content'] ?? '') ?></textarea></div>
    <label style="margin-bottom:.85rem;"><input type="checkbox" name="is_indexable" value="1"<?= ($editPage['is_indexable'] ?? 1) ? ' checked' : '' ?>> Allow search engines to index this page</label>
    <div style="display:flex;gap:.6rem;">
      <button type="submit" name="save_page" value="1" class="btn btn-primary">Save Page</button>
      <?php if ($editPage): ?>
        <a class="btn btn-outline" href="<?= App::e(App::url(($editPage['slug'] === 'home' ? '/' : '/' . $editPage['slug']) . '?preview=1')) ?>" target="_blank" rel="noopener">Preview</a>
        <a class="btn btn-outline" href="<?= App::e(App::url('/admin/pages.php')) ?>">New Page</a>
      <?php endif; ?>
    </div>
  </form>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;">All Pages</h2>
  <table>
    <thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($pages as $p): ?>
        <tr>
          <td><?= App::e($p['title']) ?></td>
          <td><code>/<?= App::e($p['slug'] === 'home' ? '' : $p['slug']) ?></code></td>
          <td><span class="badge"><?= App::e($p['status']) ?></span></td>
          <td><a class="btn btn-outline btn-sm" href="<?= App::e(App::url('/admin/pages.php?edit_page=' . (int) $p['id'])) ?>">Edit</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;">Homepage Section Manager (Reorder, Visibility, Background, Theme)</h2>
  <?php foreach ($sections as $sec): ?>
    <details style="border:1px solid var(--adm-border);border-radius:8px;padding:.75rem 1rem;margin-bottom:.75rem;">
      <summary style="cursor:pointer;font-weight:600;">
        [Order: <?= (int) $sec['sort_order'] ?>] <?= App::e($sec['section_key']) ?> — <?= App::e($sec['title']) ?> <?= !$sec['is_visible'] ? '(Hidden)' : '' ?>
      </summary>
      <form method="post" style="margin-top:1rem;">
        <?= Security::csrfField() ?>
        <input type="hidden" name="section_id" value="<?= (int) $sec['id'] ?>">
        <div class="form-row">
          <div><label>Heading</label><input type="text" name="sec_title" value="<?= App::e($sec['title']) ?>"></div>
          <div><label>Eyebrow / Subtitle</label><input type="text" name="sec_subtitle" value="<?= App::e($sec['subtitle']) ?>"></div>
          <div><label>Sort Order</label><input type="number" name="sort_order" value="<?= (int) $sec['sort_order'] ?>"></div>
        </div>
        <div style="margin-bottom:.75rem;"><label>Body</label><textarea name="sec_body" rows="2"><?= App::e($sec['body']) ?></textarea></div>
        <div class="form-row">
          <div><label>Primary CTA Label</label><input type="text" name="cta_label" value="<?= App::e($sec['cta_label']) ?>"></div>
          <div><label>Primary CTA URL</label><input type="text" name="cta_url" value="<?= App::e($sec['cta_url']) ?>"></div>
          <div><label>Secondary CTA Label</label><input type="text" name="secondary_cta_label" value="<?= App::e($sec['secondary_cta_label']) ?>"></div>
          <div><label>Secondary CTA URL</label><input type="text" name="secondary_cta_url" value="<?= App::e($sec['secondary_cta_url']) ?>"></div>
        </div>
        <div class="form-row">
          <div>
            <label>Desktop Background</label>
            <select name="background_media_id"><option value="">— None —</option>
              <?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"<?= (int) ($sec['background_media_id'] ?? 0) === (int) $m['id'] ? ' selected' : '' ?>><?= App::e($m['original_name']) ?></option><?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Overlay Opacity (0 - 0.9)</label>
            <input type="number" step="0.05" min="0" max="0.9" name="overlay_opacity" value="<?= App::e((string) $sec['overlay_opacity']) ?>">
          </div>
          <div>
            <label>Theme</label>
            <select name="theme">
              <?php foreach (['cream','white','forest','earth','charcoal'] as $th): ?>
                <option value="<?= $th ?>"<?= $sec['theme'] === $th ? ' selected' : '' ?>><?= ucfirst($th) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label>Spacing</label>
            <select name="spacing">
              <?php foreach (['compact','normal','spacious'] as $sp): ?>
                <option value="<?= $sp ?>"<?= $sec['spacing'] === $sp ? ' selected' : '' ?>><?= ucfirst($sp) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <label style="margin-bottom:.75rem;"><input type="checkbox" name="is_visible" value="1"<?= $sec['is_visible'] ? ' checked' : '' ?>> Show section on homepage</label>
        <button type="submit" name="save_section" value="1" class="btn btn-primary btn-sm">Save Section</button>
      </form>
    </details>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
