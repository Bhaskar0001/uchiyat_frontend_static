<?php
declare(strict_types=1);
$adminTitle = 'Testimonials Moderation';
require __DIR__ . '/includes/layout_top.php';

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
    if (isset($_POST['add_testimonial'])) {
        $pdo->prepare('INSERT INTO testimonials (guest_name, guest_location, stay_type, quote, source_name, source_url, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::sanitizeText($_POST['guest_name'] ?? '', 120),
                Validator::sanitizeText($_POST['guest_location'] ?? '', 120),
                Validator::sanitizeText($_POST['stay_type'] ?? 'Homestay', 100),
                Validator::sanitizeMultiline($_POST['quote'] ?? '', 1500),
                Validator::sanitizeText($_POST['source_name'] ?? 'Direct Guest', 100),
                Validator::sanitizeText($_POST['source_url'] ?? '', 255) ?: null,
                in_array($_POST['status'] ?? 'pending', ['pending','approved','rejected'], true) ? $_POST['status'] : 'pending',
            ]);
        $flash = 'Testimonial saved.';
    } elseif (isset($_POST['moderate'])) {
        $st = in_array($_POST['status'] ?? '', ['pending','approved','rejected'], true) ? $_POST['status'] : 'pending';
        $id = (int) ($_POST['id'] ?? 0);
        $pdo->prepare('UPDATE testimonials SET status = ? WHERE id = ?')->execute([$st, $id]);
        Auth::logActivity($pdo, $currentAdmin['id'], 'testimonial_moderate', 'testimonials', $id, 'Status -> ' . $st);
        $flash = 'Testimonial status updated.';
    } elseif (isset($_POST['delete_t'])) {
        $pdo->prepare('DELETE FROM testimonials WHERE id = ?')->execute([(int) $_POST['id']]);
        $flash = 'Testimonial deleted.';
    }
}

$rows = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC')->fetchAll();
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<div class="adm-card">
  <h2 style="margin-top:0;">Add Genuine Guest Testimonial</h2>
  <p style="color:var(--adm-muted);font-size:.9rem;">Only publish verified guest notes with accurate source attribution. Never invent reviews.</p>
  <form method="post">
    <?= Security::csrfField() ?>
    <div class="form-row">
      <div><label>Guest Name</label><input type="text" name="guest_name" required></div>
      <div><label>Location</label><input type="text" name="guest_location" placeholder="e.g. New Delhi"></div>
      <div><label>Source Name</label><input type="text" name="source_name" value="Direct Guest"></div>
      <div><label>Source URL (optional)</label><input type="url" name="source_url"></div>
    </div>
    <div style="margin-bottom:.75rem;"><label>Guest Quote</label><textarea name="quote" rows="2" required></textarea></div>
    <div class="form-row">
      <div><label>Status</label><select name="status"><option value="pending">Pending Review</option><option value="approved">Approved</option></select></div>
    </div>
    <button type="submit" name="add_testimonial" value="1" class="btn btn-primary">Save Testimonial</button>
  </form>
</div>

<div class="adm-card">
  <table>
    <thead><tr><th>Guest</th><th>Quote</th><th>Source</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td><strong><?= App::e($r['guest_name']) ?></strong><br><small><?= App::e($r['guest_location']) ?></small></td>
          <td><?= App::e($r['quote']) ?></td>
          <td><?= App::e($r['source_name']) ?></td>
          <td><span class="badge"><?= App::e($r['status']) ?></span></td>
          <td style="display:flex;gap:.35rem;flex-wrap:wrap;">
            <form method="post"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="status" value="approved"><button type="submit" name="moderate" value="1" class="btn btn-primary btn-sm">Approve</button></form>
            <form method="post"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><input type="hidden" name="status" value="rejected"><button type="submit" name="moderate" value="1" class="btn btn-outline btn-sm">Reject</button></form>
            <form method="post"><?= Security::csrfField() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button type="submit" name="delete_t" value="1" class="btn btn-danger btn-sm">Delete</button></form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
