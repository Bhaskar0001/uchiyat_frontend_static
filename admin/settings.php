<?php
declare(strict_types=1);
$adminTitle = 'Settings, SEO & Security';
require __DIR__ . '/includes/layout_top.php';

$flash = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
    if (isset($_POST['save_settings'])) {
        $keys = [
            'brand_name', 'tagline', 'location_short', 'address_full', 'phone_display', 'whatsapp_number',
            'email_public', 'map_directions_url', 'announcement_text', 'color_forest', 'color_cream',
            'color_earth', 'color_charcoal', 'footer_copyright', 'logo_path',
        ];
        $stmt = $pdo->prepare('INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)');
        foreach ($keys as $k) {
            if (array_key_exists($k, $_POST)) {
                $stmt->execute([$k, trim((string) $_POST[$k])]);
            }
        }
        foreach (['announcement_enabled', 'maintenance_mode', 'robots_allow_oai_searchbot', 'robots_allow_gptbot', 'sitemap_enabled'] as $chk) {
            $stmt->execute([$chk, !empty($_POST[$chk]) ? '1' : '0']);
        }
        Auth::logActivity($pdo, $currentAdmin['id'], 'settings_update', 'site_settings', null, 'Updated global settings');
        $flash = 'Site settings saved.';
    } elseif (isset($_POST['add_redirect'])) {
        $src = '/' . ltrim(trim((string) $_POST['source_path']), '/');
        $tgt = trim((string) $_POST['target_url']);
        $code = (int) ($_POST['status_code'] ?? 301) === 302 ? 302 : 301;
        $pdo->prepare('INSERT INTO redirects (source_path, target_url, status_code, is_active) VALUES (?, ?, ?, 1) ON DUPLICATE KEY UPDATE target_url=VALUES(target_url), status_code=VALUES(status_code)')
            ->execute([$src, $tgt, $code]);
        $flash = 'Redirect saved.';
    } elseif (isset($_POST['del_redirect'])) {
        $pdo->prepare('DELETE FROM redirects WHERE id = ?')->execute([(int) $_POST['id']]);
        $flash = 'Redirect deleted.';
    } elseif (isset($_POST['change_password'])) {
        $curr = (string) ($_POST['current_password'] ?? '');
        $newP = (string) ($_POST['new_password'] ?? '');
        $conf = (string) ($_POST['confirm_password'] ?? '');
        $adm = $pdo->prepare('SELECT password_hash FROM admins WHERE id = ?');
        $adm->execute([$currentAdmin['id']]);
        $hash = (string) $adm->fetchColumn();
        if (!password_verify($curr, $hash)) {
            $error = 'Current password is incorrect.';
        } elseif (strlen($newP) < 10) {
            $error = 'New password must be at least 10 characters.';
        } elseif ($newP !== $conf) {
            $error = 'New passwords do not match.';
        } else {
            $pdo->prepare('UPDATE admins SET password_hash = ? WHERE id = ?')->execute([password_hash($newP, PASSWORD_DEFAULT), $currentAdmin['id']]);
            Auth::logActivity($pdo, $currentAdmin['id'], 'password_change', 'admins', $currentAdmin['id'], 'Password changed');
            $flash = 'Admin password updated.';
        }
    }
}

$rows = $pdo->query('SELECT setting_key, setting_value FROM site_settings')->fetchAll();
$s = [];
foreach ($rows as $r) { $s[$r['setting_key']] = (string) $r['setting_value']; }
$redirects = $pdo->query('SELECT * FROM redirects ORDER BY id DESC')->fetchAll();
$logs = $pdo->query('SELECT * FROM activity_logs ORDER BY id DESC LIMIT 20')->fetchAll();
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-err"><?= App::e($error) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;">Global Site Settings, Branding &amp; SEO Controls</h2>
  <form method="post">
    <?= Security::csrfField() ?>
    <div class="form-row">
      <div><label>Brand Name</label><input type="text" name="brand_name" value="<?= App::e($s['brand_name'] ?? 'UCHIYAT') ?>"></div>
      <div><label>Tagline</label><input type="text" name="tagline" value="<?= App::e($s['tagline'] ?? '') ?>"></div>
      <div><label>Short Location</label><input type="text" name="location_short" value="<?= App::e($s['location_short'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div><label>Phone Display</label><input type="text" name="phone_display" value="<?= App::e($s['phone_display'] ?? '') ?>"></div>
      <div><label>WhatsApp Digits (no +)</label><input type="text" name="whatsapp_number" value="<?= App::e($s['whatsapp_number'] ?? '') ?>"></div>
      <div><label>Public Email</label><input type="text" name="email_public" value="<?= App::e($s['email_public'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div><label>Full Address</label><input type="text" name="address_full" value="<?= App::e($s['address_full'] ?? '') ?>"></div>
      <div><label>Map Directions URL</label><input type="text" name="map_directions_url" value="<?= App::e($s['map_directions_url'] ?? '') ?>"></div>
      <div><label>Announcement Bar Text</label><input type="text" name="announcement_text" value="<?= App::e($s['announcement_text'] ?? '') ?>"></div>
    </div>
    <div class="form-row">
      <div><label>Forest Color</label><input type="text" name="color_forest" value="<?= App::e($s['color_forest'] ?? '#1F3A2E') ?>"></div>
      <div><label>Cream Color</label><input type="text" name="color_cream" value="<?= App::e($s['color_cream'] ?? '#F7F3EB') ?>"></div>
      <div><label>Earth Color</label><input type="text" name="color_earth" value="<?= App::e($s['color_earth'] ?? '#7A5438') ?>"></div>
      <div><label>Charcoal Color</label><input type="text" name="color_charcoal" value="<?= App::e($s['color_charcoal'] ?? '#222624') ?>"></div>
    </div>
    <div style="margin-bottom:.85rem;"><label>Footer Copyright</label><input type="text" name="footer_copyright" value="<?= App::e($s['footer_copyright'] ?? '') ?>"></div>
    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;margin-bottom:1rem;">
      <label><input type="checkbox" name="announcement_enabled" value="1"<?= ($s['announcement_enabled'] ?? '1') === '1' ? ' checked' : '' ?>> Show Announcement Bar</label>
      <label><input type="checkbox" name="sitemap_enabled" value="1"<?= ($s['sitemap_enabled'] ?? '1') === '1' ? ' checked' : '' ?>> Enable XML Sitemap</label>
      <label><input type="checkbox" name="robots_allow_oai_searchbot" value="1"<?= ($s['robots_allow_oai_searchbot'] ?? '1') === '1' ? ' checked' : '' ?>> Allow OAI-SearchBot (ChatGPT Search)</label>
      <label><input type="checkbox" name="robots_allow_gptbot" value="1"<?= ($s['robots_allow_gptbot'] ?? '0') === '1' ? ' checked' : '' ?>> Allow GPTBot</label>
      <label><input type="checkbox" name="maintenance_mode" value="1"<?= ($s['maintenance_mode'] ?? '0') === '1' ? ' checked' : '' ?>> Maintenance Mode</label>
    </div>
    <button type="submit" name="save_settings" value="1" class="btn btn-primary">Save Settings</button>
  </form>
</div>

<div class="form-row">
  <div class="adm-card">
    <h2 style="margin-top:0;">301 / 302 Redirects</h2>
    <form method="post" style="margin-bottom:1rem;">
      <?= Security::csrfField() ?>
      <div class="form-row">
        <div><label>From Path (e.g. /old-page)</label><input type="text" name="source_path" required></div>
        <div><label>Target URL (e.g. /homestay)</label><input type="text" name="target_url" required></div>
        <div><label>Code</label><select name="status_code"><option value="301">301</option><option value="302">302</option></select></div>
      </div>
      <button type="submit" name="add_redirect" value="1" class="btn btn-secondary btn-sm">Add Redirect</button>
    </form>
    <table><thead><tr><th>From</th><th>To</th><th>Code</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($redirects as $rd): ?>
        <tr><td><code><?= App::e($rd['source_path']) ?></code></td><td><code><?= App::e($rd['target_url']) ?></code></td><td><?= (int) $rd['status_code'] ?></td>
        <td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $rd['id'] ?>"><button type="submit" name="del_redirect" value="1" class="btn btn-danger btn-sm">Delete</button></form></td></tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;">Change Super Admin Password</h2>
    <form method="post">
      <?= Security::csrfField() ?>
      <div style="margin-bottom:.6rem;"><label>Current Password</label><input type="password" name="current_password" required></div>
      <div style="margin-bottom:.6rem;"><label>New Password (min 10 chars)</label><input type="password" name="new_password" minlength="10" required></div>
      <div style="margin-bottom:.85rem;"><label>Confirm New Password</label><input type="password" name="confirm_password" minlength="10" required></div>
      <button type="submit" name="change_password" value="1" class="btn btn-primary">Update Password</button>
    </form>
  </div>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;">Activity Log (Latest 20)</h2>
  <table><thead><tr><th>Action</th><th>Entity</th><th>Details</th><th>IP</th><th>Time</th></tr></thead><tbody>
    <?php foreach ($logs as $lg): ?>
      <tr><td><?= App::e($lg['action']) ?></td><td><?= App::e($lg['entity_type']) ?></td><td><?= App::e($lg['details']) ?></td><td><?= App::e($lg['ip_address']) ?></td><td><?= App::e($lg['created_at']) ?></td></tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
