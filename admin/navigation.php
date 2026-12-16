<?php
declare(strict_types=1);
$adminTitle = 'Navigation Editor';
require __DIR__ . '/includes/layout_top.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $flash = 'Invalid CSRF token.';
    } elseif (isset($_POST['save_nav'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $parentId = !empty($_POST['parent_id']) ? (int) $_POST['parent_id'] : null;
        $label = Validator::sanitizeText($_POST['label'] ?? '', 100);
        $url = Validator::sanitizeText($_POST['url'] ?? '/', 255);
        $isExt = !empty($_POST['is_external']) ? 1 : 0;
        $newTab = !empty($_POST['open_new_tab']) ? 1 : 0;
        $order = (int) ($_POST['sort_order'] ?? 0);
        $visible = !empty($_POST['is_visible']) ? 1 : 0;

        if ($id > 0) {
            $stmt = $pdo->prepare('UPDATE navigation_items SET parent_id=?, label=?, url=?, is_external=?, open_new_tab=?, sort_order=?, is_visible=? WHERE id=?');
            $stmt->execute([$parentId !== $id ? $parentId : null, $label, $url, $isExt, $newTab, $order, $visible, $id]);
            $flash = 'Menu item updated.';
        } else {
            $stmt = $pdo->prepare('INSERT INTO navigation_items (parent_id, label, url, is_external, open_new_tab, sort_order, is_visible) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$parentId, $label, $url, $isExt, $newTab, $order, $visible]);
            $flash = 'Menu item added.';
        }
        Auth::logActivity($pdo, $currentAdmin['id'], 'nav_save', 'navigation_items', $id, $label);
    } elseif (isset($_POST['delete_nav'])) {
        $id = (int) ($_POST['id'] ?? 0);
        $pdo->prepare('DELETE FROM navigation_items WHERE id = ?')->execute([$id]);
        $flash = 'Menu item deleted.';
    }
}

$items = $pdo->query('SELECT * FROM navigation_items ORDER BY sort_order ASC, id ASC')->fetchAll();
$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
foreach ($items as $it) {
    if ((int) $it['id'] === $editId) { $editItem = $it; break; }
}
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;"><?= $editItem ? 'Edit Menu Item' : 'Add Menu Item' ?></h2>
  <form method="post">
    <?= Security::csrfField() ?>
    <input type="hidden" name="id" value="<?= (int) ($editItem['id'] ?? 0) ?>">
    <div class="form-row">
      <div><label>Label</label><input type="text" name="label" required value="<?= App::e($editItem['label'] ?? '') ?>"></div>
      <div><label>URL (e.g. /homestay or https://...)</label><input type="text" name="url" required value="<?= App::e($editItem['url'] ?? '') ?>"></div>
      <div>
        <label>Parent Item (for dropdown)</label>
        <select name="parent_id"><option value="">— Top Level —</option>
          <?php foreach ($items as $it): if (!empty($it['parent_id'])) continue; ?>
            <option value="<?= (int) $it['id'] ?>"<?= (int) ($editItem['parent_id'] ?? 0) === (int) $it['id'] ? ' selected' : '' ?>><?= App::e($it['label']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div><label>Order</label><input type="number" name="sort_order" value="<?= (int) ($editItem['sort_order'] ?? 0) ?>"></div>
    </div>
    <div style="display:flex;gap:1.25rem;flex-wrap:wrap;margin-bottom:1rem;">
      <label><input type="checkbox" name="is_visible" value="1"<?= ($editItem['is_visible'] ?? 1) ? ' checked' : '' ?>> Visible</label>
      <label><input type="checkbox" name="is_external" value="1"<?= !empty($editItem['is_external']) ? ' checked' : '' ?>> External Link</label>
      <label><input type="checkbox" name="open_new_tab" value="1"<?= !empty($editItem['open_new_tab']) ? ' checked' : '' ?>> Open in New Tab</label>
    </div>
    <button type="submit" name="save_nav" value="1" class="btn btn-primary">Save Menu Item</button>
    <?php if ($editItem): ?><a class="btn btn-outline" href="<?= App::e(App::url('/admin/navigation.php')) ?>">Cancel</a><?php endif; ?>
  </form>
</div>

<div class="adm-card">
  <table>
    <thead><tr><th>Order</th><th>Label</th><th>URL</th><th>Parent</th><th>Visible</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($items as $it): ?>
        <tr>
          <td><?= (int) $it['sort_order'] ?></td>
          <td><?= !empty($it['parent_id']) ? '&rdsh; ' : '' ?><?= App::e($it['label']) ?></td>
          <td><code><?= App::e($it['url']) ?></code></td>
          <td><?= App::e((string) ($it['parent_id'] ?? 'Top')) ?></td>
          <td><?= $it['is_visible'] ? 'Yes' : 'Hidden' ?></td>
          <td style="display:flex;gap:.4rem;">
            <a class="btn btn-outline btn-sm" href="<?= App::e(App::url('/admin/navigation.php?edit=' . (int) $it['id'])) ?>">Edit</a>
            <form method="post" onsubmit="return confirm('Delete this menu item?');">
              <?= Security::csrfField() ?>
              <input type="hidden" name="id" value="<?= (int) $it['id'] ?>">
              <button type="submit" name="delete_nav" value="1" class="btn btn-danger btn-sm">Delete</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
