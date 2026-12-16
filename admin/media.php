<?php
declare(strict_types=1);
$adminTitle = 'Media Library';
require __DIR__ . '/includes/layout_top.php';
require_once APP_ROOT . '/app/Core/MediaService.php';

$flash = '';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $error = 'Invalid CSRF token.';
    } elseif (isset($_POST['upload_media']) && !empty($_FILES['images']['name'][0])) {
        $count = count($_FILES['images']['name']);
        $okCount = 0;
        for ($i = 0; $i < $count; $i++) {
            $file = [
                'name' => $_FILES['images']['name'][$i],
                'type' => $_FILES['images']['type'][$i],
                'tmp_name' => $_FILES['images']['tmp_name'][$i],
                'error' => $_FILES['images']['error'][$i],
                'size' => $_FILES['images']['size'][$i],
            ];
            $res = MediaService::uploadImage($pdo, $file, [
                'alt_text' => $_POST['alt_text'] ?? '',
                'caption' => $_POST['caption'] ?? '',
                'category' => $_POST['category'] ?? 'general',
                'is_owner_verified' => !empty($_POST['is_owner_verified']),
            ]);
            if ($res['ok']) {
                $okCount++;
            } else {
                $error .= $res['error'] . ' ';
            }
        }
        if ($okCount > 0) {
            Auth::logActivity($pdo, $currentAdmin['id'], 'media_upload', 'media', null, "Uploaded {$okCount} image(s)");
            $flash = "Uploaded {$okCount} image(s) safely.";
        }
    } elseif (isset($_POST['update_media'])) {
        $id = (int) ($_POST['media_id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE media SET alt_text=?, caption=?, category=?, is_owner_verified=? WHERE id=?');
        $stmt->execute([
            Validator::sanitizeText($_POST['alt_text'] ?? '', 255),
            Validator::sanitizeText($_POST['caption'] ?? '', 500),
            Validator::sanitizeText($_POST['category'] ?? 'general', 80),
            !empty($_POST['is_owner_verified']) ? 1 : 0,
            $id,
        ]);
        $flash = 'Media metadata updated.';
    } elseif (isset($_POST['delete_media'])) {
        $id = (int) ($_POST['media_id'] ?? 0);
        if (MediaService::deleteMedia($pdo, $id)) {
            Auth::logActivity($pdo, $currentAdmin['id'], 'media_delete', 'media', $id, 'Deleted media');
            $flash = 'Media deleted.';
        }
    }
}

$media = $pdo->query('SELECT * FROM media ORDER BY id DESC')->fetchAll();
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>
<?php if ($error !== ''): ?><div class="alert alert-err"><?= App::e($error) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;">Upload Images (JPEG, PNG, WebP · Max 5MB each)</h2>
  <form method="post" enctype="multipart/form-data">
    <?= Security::csrfField() ?>
    <div class="form-row">
      <div><label>Select Image(s)</label><input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp" required></div>
      <div><label>Category</label><input type="text" name="category" value="property" placeholder="property, cafe, destination..."></div>
      <div><label>Default Alt Text</label><input type="text" name="alt_text" placeholder="Descriptive alt text"></div>
      <div><label>Caption</label><input type="text" name="caption" placeholder="Optional caption"></div>
    </div>
    <label style="margin-bottom:.85rem;"><input type="checkbox" name="is_owner_verified" value="1" checked> Owner-supplied / verified property photograph</label>
    <button type="submit" name="upload_media" value="1" class="btn btn-primary">Upload Safely</button>
  </form>
</div>

<div class="adm-grid">
  <?php foreach ($media as $m): $src = $m['thumbnail_path'] ?: $m['file_path']; ?>
    <div class="adm-card">
      <img src="<?= App::e(App::uploadUrl($src)) ?>" alt="<?= App::e($m['alt_text']) ?>" style="width:100%;height:160px;object-fit:cover;border-radius:6px;margin-bottom:.6rem;">
      <small><strong><?= App::e($m['original_name']) ?></strong> (<?= (int) $m['width'] ?>x<?= (int) $m['height'] ?>, <?= round((int) $m['file_size'] / 1024) ?> KB)</small>
      <form method="post" style="margin-top:.6rem;">
        <?= Security::csrfField() ?>
        <input type="hidden" name="media_id" value="<?= (int) $m['id'] ?>">
        <input type="text" name="alt_text" value="<?= App::e($m['alt_text']) ?>" placeholder="Alt text" style="margin-bottom:.35rem;">
        <input type="text" name="caption" value="<?= App::e($m['caption']) ?>" placeholder="Caption" style="margin-bottom:.35rem;">
        <input type="text" name="category" value="<?= App::e($m['category']) ?>" placeholder="Category" style="margin-bottom:.35rem;">
        <label style="margin-bottom:.4rem;"><input type="checkbox" name="is_owner_verified" value="1"<?= $m['is_owner_verified'] ? ' checked' : '' ?>> Owner Photo</label>
        <div style="display:flex;gap:.4rem;">
          <button type="submit" name="update_media" value="1" class="btn btn-outline btn-sm">Save</button>
          <button type="submit" name="delete_media" value="1" class="btn btn-danger btn-sm" onclick="return confirm('Delete this image?');">Delete</button>
        </div>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
