<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once APP_ROOT . '/app/Core/Database.php';
require_once APP_ROOT . '/app/Core/Security.php';
require_once APP_ROOT . '/app/Core/Auth.php';
require_once APP_ROOT . '/app/Core/Validator.php';

Security::sendHeaders();
Security::startSession();
$pdo = Database::connection();
$currentAdmin = Auth::requireAdmin();

$statuses = ['New', 'Contacted', 'Follow-up', 'Confirmed', 'Closed', 'Cancelled'];

// CSV Export
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="uchiyat-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Reference', 'Name', 'Phone', 'Email', 'Service', 'Package', 'Check-in', 'Check-out', 'Adults', 'Children', 'Status', 'Message', 'Created At']);
    $rows = $pdo->query('SELECT reference_code, name, phone, email, service_type, package_name, check_in, check_out, adults, children, status, message, created_at FROM enquiries ORDER BY id DESC')->fetchAll();
    foreach ($rows as $r) {
        fputcsv($out, array_values($r));
    }
    fclose($out);
    exit;
}

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
        $flash = 'Invalid CSRF token.';
    } else {
        $enqId = (int) ($_POST['enquiry_id'] ?? 0);
        if (isset($_POST['update_status'])) {
            $newStatus = (string) ($_POST['status'] ?? 'New');
            if (in_array($newStatus, $statuses, true)) {
                $stmt = $pdo->prepare('UPDATE enquiries SET status = ? WHERE id = ?');
                $stmt->execute([$newStatus, $enqId]);
                Auth::logActivity($pdo, $currentAdmin['id'], 'enquiry_status', 'enquiries', $enqId, 'Status -> ' . $newStatus);
                $flash = 'Enquiry status updated.';
            }
        } elseif (isset($_POST['add_note'])) {
            $note = Validator::sanitizeMultiline($_POST['note'] ?? '', 1000);
            if ($note !== '') {
                $stmt = $pdo->prepare('INSERT INTO enquiry_notes (enquiry_id, admin_id, note) VALUES (?, ?, ?)');
                $stmt->execute([$enqId, $currentAdmin['id'], $note]);
                Auth::logActivity($pdo, $currentAdmin['id'], 'enquiry_note', 'enquiries', $enqId, 'Added internal note');
                $flash = 'Internal note added.';
            }
        }
    }
}

$adminTitle = 'Enquiries';
require __DIR__ . '/includes/layout_top.php';

$viewId = isset($_GET['view']) ? (int) $_GET['view'] : 0;
$statusFilter = (string) ($_GET['status'] ?? '');
$search = trim((string) ($_GET['q'] ?? ''));

$where = [];
$params = [];
if ($statusFilter !== '' && in_array($statusFilter, $statuses, true)) {
    $where[] = 'status = ?';
    $params[] = $statusFilter;
}
if ($search !== '') {
    $where[] = '(reference_code LIKE ? OR name LIKE ? OR phone LIKE ? OR service_type LIKE ?)';
    $like = '%' . $search . '%';
    array_push($params, $like, $like, $like, $like);
}
$sql = 'SELECT * FROM enquiries';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY id DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$enquiries = $stmt->fetchAll();

$detail = null;
$notes = [];
if ($viewId > 0) {
    $st = $pdo->prepare('SELECT * FROM enquiries WHERE id = ? LIMIT 1');
    $st->execute([$viewId]);
    $detail = $st->fetch();
    if ($detail) {
        $ns = $pdo->prepare('SELECT n.*, a.name AS admin_name FROM enquiry_notes n LEFT JOIN admins a ON n.admin_id = a.id WHERE n.enquiry_id = ? ORDER BY n.id DESC');
        $ns->execute([$viewId]);
        $notes = $ns->fetchAll();
    }
}
?>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<?php if ($detail):
  $waDigits = preg_replace('/\D+/', '', $detail['phone']);
  $waMsg = rawurlencode("Namaste {$detail['name']}, regarding your UCHIYAT enquiry ({$detail['reference_code']}) for {$detail['service_type']}.");
?>
  <div class="adm-card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:1rem;">
      <h2 style="margin:0;">Enquiry <?= App::e($detail['reference_code']) ?></h2>
      <div style="display:flex;gap:.5rem;">
        <a class="btn btn-primary btn-sm" href="https://wa.me/<?= App::e($waDigits) ?>?text=<?= App::e($waMsg) ?>" target="_blank" rel="noopener">Reply on WhatsApp</a>
        <a class="btn btn-outline btn-sm" href="<?= App::e(App::url('/admin/enquiries.php')) ?>">Back to List</a>
      </div>
    </div>
    <div class="form-row" style="margin-top:1rem;">
      <div><strong>Guest:</strong> <?= App::e($detail['name']) ?></div>
      <div><strong>Phone:</strong> <?= App::e($detail['phone']) ?></div>
      <div><strong>Email:</strong> <?= App::e($detail['email'] ?: '—') ?></div>
      <div><strong>Service:</strong> <?= App::e($detail['service_type']) ?></div>
      <div><strong>Check-in:</strong> <?= App::e($detail['check_in'] ?: 'Flexible') ?></div>
      <div><strong>Check-out:</strong> <?= App::e($detail['check_out'] ?: 'Flexible') ?></div>
      <div><strong>Guests:</strong> <?= (int) $detail['adults'] ?> adults, <?= (int) $detail['children'] ?> children</div>
      <div><strong>Submitted:</strong> <?= App::e($detail['created_at']) ?></div>
    </div>
    <p><strong>Message:</strong><br><?= nl2br(App::e($detail['message'])) ?></p>

    <form method="post" style="display:flex;gap:.75rem;align-items:end;flex-wrap:wrap;margin:1rem 0;">
      <?= Security::csrfField() ?>
      <input type="hidden" name="enquiry_id" value="<?= (int) $detail['id'] ?>">
      <div>
        <label for="status">Update Status</label>
        <select id="status" name="status">
          <?php foreach ($statuses as $stOpt): ?>
            <option value="<?= App::e($stOpt) ?>"<?= $detail['status'] === $stOpt ? ' selected' : '' ?>><?= App::e($stOpt) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" name="update_status" value="1" class="btn btn-primary">Save Status</button>
    </form>

    <hr style="border:none;border-top:1px solid var(--adm-border);margin:1.25rem 0;">
    <h3>Internal Host Notes</h3>
    <form method="post" style="margin-bottom:1rem;">
      <?= Security::csrfField() ?>
      <input type="hidden" name="enquiry_id" value="<?= (int) $detail['id'] ?>">
      <textarea name="note" rows="2" required placeholder="Add internal call/WhatsApp follow-up note..."></textarea>
      <button type="submit" name="add_note" value="1" class="btn btn-secondary btn-sm" style="margin-top:.5rem;">Add Note</button>
    </form>
    <?php foreach ($notes as $n): ?>
      <div style="background:#FAF8F4;padding:.65rem .85rem;border-radius:6px;margin-bottom:.5rem;">
        <small><strong><?= App::e($n['admin_name'] ?? 'Admin') ?></strong> · <?= App::e($n['created_at']) ?></small><br>
        <?= nl2br(App::e($n['note'])) ?>
      </div>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<div class="adm-card">
  <form method="get" style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:end;margin-bottom:1rem;">
    <div>
      <label for="q">Search</label>
      <input type="text" id="q" name="q" value="<?= App::e($search) ?>" placeholder="Ref, name, phone...">
    </div>
    <div>
      <label for="fstatus">Status</label>
      <select id="fstatus" name="status">
        <option value="">All Statuses</option>
        <?php foreach ($statuses as $stOpt): ?>
          <option value="<?= App::e($stOpt) ?>"<?= $statusFilter === $stOpt ? ' selected' : '' ?>><?= App::e($stOpt) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="btn btn-primary">Filter</button>
    <a class="btn btn-outline" href="<?= App::e(App::url('/admin/enquiries.php?export=csv')) ?>">Export CSV</a>
  </form>

  <table>
    <thead><tr><th>Ref</th><th>Guest</th><th>Service</th><th>Dates</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
      <?php foreach ($enquiries as $e): ?>
        <tr>
          <td><?= App::e($e['reference_code']) ?></td>
          <td><strong><?= App::e($e['name']) ?></strong><br><small><?= App::e($e['phone']) ?></small></td>
          <td><?= App::e($e['service_type']) ?></td>
          <td><small><?= App::e($e['check_in'] ?: 'Flexible') ?> &rarr; <?= App::e($e['check_out'] ?: 'Flexible') ?></small></td>
          <td><span class="badge"><?= App::e($e['status']) ?></span></td>
          <td><a class="btn btn-outline btn-sm" href="<?= App::e(App::url('/admin/enquiries.php?view=' . (int) $e['id'])) ?>">View / Notes</a></td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
