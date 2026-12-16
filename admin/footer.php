<?php
declare(strict_types=1);
$adminTitle = 'Footer & Social Links';
require __DIR__ . '/includes/layout_top.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
    if (isset($_POST['add_link'])) {
        $pdo->prepare('INSERT INTO footer_links (column_id, label, url, is_external, sort_order, is_visible) VALUES (?, ?, ?, ?, ?, 1)')
            ->execute([(int) $_POST['column_id'], Validator::sanitizeText($_POST['label'] ?? '', 120), Validator::sanitizeText($_POST['url'] ?? '/', 255), !empty($_POST['is_external']) ? 1 : 0, (int) ($_POST['sort_order'] ?? 0)]);
        $flash = 'Footer link added.';
    } elseif (isset($_POST['del_link'])) {
        $pdo->prepare('DELETE FROM footer_links WHERE id = ?')->execute([(int) $_POST['id']]);
        $flash = 'Footer link removed.';
    } elseif (isset($_POST['save_social'])) {
        $id = (int) ($_POST['social_id'] ?? 0);
        $pdo->prepare('UPDATE social_links SET url = ?, is_visible = ? WHERE id = ?')
            ->execute([Validator::sanitizeText($_POST['url'] ?? '', 255), !empty($_POST['is_visible']) ? 1 : 0, $id]);
        $flash = 'Social profile updated.';
    }
}

$cols = $pdo->query('SELECT * FROM footer_columns ORDER BY sort_order ASC')->fetchAll();
$links = $pdo->query('SELECT fl.*, fc.title AS col_title FROM footer_links fl JOIN footer_columns fc ON fl.column_id = fc.id ORDER BY fc.sort_order ASC, fl.sort_order ASC')->fetchAll();
$socials = $pdo->query('SELECT * FROM social_links ORDER BY sort_order ASC')->fetchAll();
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;">Social Media Profiles</h2>
  <?php foreach ($socials as $s): ?>
    <form method="post" style="display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;margin-bottom:.65rem;">
      <?= Security::csrfField() ?>
      <input type="hidden" name="social_id" value="<?= (int) $s['id'] ?>">
      <strong style="min-width:110px;"><?= App::e($s['label']) ?></strong>
      <input type="url" name="url" value="<?= App::e($s['url']) ?>" style="max-width:360px;">
      <label style="margin:0;"><input type="checkbox" name="is_visible" value="1"<?= $s['is_visible'] ? ' checked' : '' ?>> Visible</label>
      <button type="submit" name="save_social" value="1" class="btn btn-primary btn-sm">Save</button>
    </form>
  <?php endforeach; ?>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;">Add Footer Link</h2>
  <form method="post">
    <?= Security::csrfField() ?>
    <div class="form-row">
      <div><label>Column</label><select name="column_id"><?php foreach ($cols as $c): ?><option value="<?= (int) $c['id'] ?>"><?= App::e($c['title']) ?></option><?php endforeach; ?></select></div>
      <div><label>Label</label><input type="text" name="label" required></div>
      <div><label>URL</label><input type="text" name="url" required></div>
      <div><label>Order</label><input type="number" name="sort_order" value="0"></div>
    </div>
    <label style="margin-bottom:.75rem;"><input type="checkbox" name="is_external" value="1"> External Link</label>
    <button type="submit" name="add_link" value="1" class="btn btn-primary">Add Link</button>
  </form>
</div>

<div class="adm-card">
  <table><thead><tr><th>Column</th><th>Label</th><th>URL</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($links as $l): ?>
      <tr><td><?= App::e($l['col_title']) ?></td><td><?= App::e($l['label']) ?></td><td><code><?= App::e($l['url']) ?></code></td>
      <td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $l['id'] ?>"><button type="submit" name="del_link" value="1" class="btn btn-danger btn-sm">Delete</button></form></td></tr>
    <?php endforeach; ?>
  </tbody></table>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
