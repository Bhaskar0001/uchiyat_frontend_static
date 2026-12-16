<?php
declare(strict_types=1);
$adminTitle = 'Dashboard';
require __DIR__ . '/includes/layout_top.php';

$totalEnquiries = (int) $pdo->query('SELECT COUNT(*) FROM enquiries')->fetchColumn();
$newEnquiries = (int) $pdo->query("SELECT COUNT(*) FROM enquiries WHERE status = 'New'")->fetchColumn();
$pendingTestimonials = (int) $pdo->query("SELECT COUNT(*) FROM testimonials WHERE status = 'pending'")->fetchColumn();
$mediaCount = (int) $pdo->query('SELECT COUNT(*) FROM media')->fetchColumn();
$publishedPages = (int) $pdo->query("SELECT COUNT(*) FROM pages WHERE status = 'published'")->fetchColumn();

$recentEnquiries = $pdo->query('SELECT id, reference_code, name, phone, service_type, status, created_at FROM enquiries ORDER BY id DESC LIMIT 6')->fetchAll();
$recentLogs = $pdo->query('SELECT action, entity_type, details, created_at FROM activity_logs ORDER BY id DESC LIMIT 8')->fetchAll();
?>
<div class="adm-grid">
  <div class="adm-card">
    <div>New Enquiries</div>
    <div class="stat-val"><?= $newEnquiries ?></div>
    <a href="<?= App::e(App::url('/admin/enquiries.php?status=New')) ?>">View new &rarr;</a>
  </div>
  <div class="adm-card">
    <div>Total Enquiries</div>
    <div class="stat-val"><?= $totalEnquiries ?></div>
    <a href="<?= App::e(App::url('/admin/enquiries.php')) ?>">Manage all &rarr;</a>
  </div>
  <div class="adm-card">
    <div>Pending Testimonials</div>
    <div class="stat-val"><?= $pendingTestimonials ?></div>
    <a href="<?= App::e(App::url('/admin/testimonials.php')) ?>">Moderate &rarr;</a>
  </div>
  <div class="adm-card">
    <div>Published Pages / Media</div>
    <div class="stat-val"><?= $publishedPages ?> / <?= $mediaCount ?></div>
    <a href="<?= App::e(App::url('/admin/media.php')) ?>">Media Library &rarr;</a>
  </div>
</div>

<div class="adm-card">
  <h2 style="margin-top:0;">Quick Actions</h2>
  <div style="display:flex;gap:.65rem;flex-wrap:wrap;">
    <a class="btn btn-primary" href="<?= App::e(App::url('/admin/pages.php')) ?>">Edit Homepage &amp; Pages</a>
    <a class="btn btn-secondary" href="<?= App::e(App::url('/admin/media.php')) ?>">Upload Media</a>
    <a class="btn btn-outline" href="<?= App::e(App::url('/admin/content.php?tab=rooms')) ?>">Manage Rooms &amp; Packages</a>
    <a class="btn btn-outline" href="<?= App::e(App::url('/admin/enquiries.php?export=csv')) ?>">Export Enquiries CSV</a>
  </div>
</div>

<div class="form-row">
  <div class="adm-card">
    <h2 style="margin-top:0;">Recent Enquiries</h2>
    <?php if (empty($recentEnquiries)): ?>
      <p style="color:var(--adm-muted);">No enquiries submitted yet.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>Ref</th><th>Guest</th><th>Service</th><th>Status</th></tr></thead>
        <tbody>
          <?php foreach ($recentEnquiries as $e): ?>
            <tr>
              <td><a href="<?= App::e(App::url('/admin/enquiries.php?view=' . (int) $e['id'])) ?>"><?= App::e($e['reference_code']) ?></a></td>
              <td><?= App::e($e['name']) ?><br><small><?= App::e($e['phone']) ?></small></td>
              <td><?= App::e($e['service_type']) ?></td>
              <td><span class="badge"><?= App::e($e['status']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>

  <div class="adm-card">
    <h2 style="margin-top:0;">Recent Admin Activity</h2>
    <?php if (empty($recentLogs)): ?>
      <p style="color:var(--adm-muted);">No activity recorded yet.</p>
    <?php else: ?>
      <table>
        <thead><tr><th>Action</th><th>Details</th><th>Time</th></tr></thead>
        <tbody>
          <?php foreach ($recentLogs as $l): ?>
            <tr>
              <td><strong><?= App::e($l['action']) ?></strong></td>
              <td><?= App::e($l['details']) ?></td>
              <td><small><?= App::e($l['created_at']) ?></small></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
