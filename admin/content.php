<?php
declare(strict_types=1);
$adminTitle = 'Content Modules';
require __DIR__ . '/includes/layout_top.php';

$tab = (string) ($_GET['tab'] ?? 'rooms');
$tabs = [
    'rooms' => 'Rooms & Amenities',
    'cafe' => 'Café Menu',
    'camping' => 'Camping',
    'experiences' => 'Experiences',
    'packages' => 'Packages & Days',
    'destinations' => 'Destinations & Guides',
    'gallery' => 'Gallery Albums',
    'faqs' => 'FAQs',
];
if (!isset($tabs[$tab])) {
    $tab = 'rooms';
}

$flash = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && Security::verifyCsrf($_POST['_csrf_token'] ?? null)) {
    $act = (string) ($_POST['action'] ?? '');
    if ($act === 'save_room') {
        $id = (int) ($_POST['id'] ?? 0);
        $name = Validator::sanitizeText($_POST['name'] ?? '', 180);
        $slug = Validator::slugify($name);
        $vals = [
            $slug, $name,
            Validator::sanitizeText($_POST['short_description'] ?? '', 400),
            Validator::sanitizeMultiline($_POST['description'] ?? '', 3000),
            max(1, (int) ($_POST['capacity_adults'] ?? 2)),
            max(0, (int) ($_POST['capacity_children'] ?? 1)),
            Validator::sanitizeText($_POST['price_label'] ?? 'Request price', 120),
            !empty($_POST['media_id']) ? (int) $_POST['media_id'] : null,
            !empty($_POST['is_featured']) ? 1 : 0,
            ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            (int) ($_POST['sort_order'] ?? 0),
        ];
        if ($id > 0) {
            $vals[] = $id;
            $pdo->prepare('UPDATE rooms SET slug=?, name=?, short_description=?, description=?, capacity_adults=?, capacity_children=?, price_label=?, media_id=?, is_featured=?, status=?, sort_order=? WHERE id=?')->execute($vals);
        } else {
            $pdo->prepare('INSERT INTO rooms (slug, name, short_description, description, capacity_adults, capacity_children, price_label, media_id, is_featured, status, sort_order) VALUES (?,?,?,?,?,?,?,?,?,?,?)')->execute($vals);
        }
        $flash = 'Room saved.';
    } elseif ($act === 'add_amenity') {
        $pdo->prepare('INSERT INTO room_amenities (room_id, amenity_name, is_verified, sort_order) VALUES (?, ?, ?, ?)')
            ->execute([(int) $_POST['room_id'], Validator::sanitizeText($_POST['amenity_name'] ?? '', 140), !empty($_POST['is_verified']) ? 1 : 0, (int) ($_POST['sort_order'] ?? 0)]);
        $flash = 'Amenity added.';
    } elseif ($act === 'delete_row') {
        $tableMap = [
            'rooms' => 'rooms', 'room_amenities' => 'room_amenities', 'cafe_categories' => 'cafe_categories',
            'cafe_items' => 'cafe_items', 'camping_options' => 'camping_options', 'experiences' => 'experiences',
            'packages' => 'packages', 'package_days' => 'package_days', 'destinations' => 'destinations',
            'gallery_albums' => 'gallery_albums', 'gallery_items' => 'gallery_items', 'faqs' => 'faqs',
        ];
        $tbl = $tableMap[$_POST['table'] ?? ''] ?? '';
        if ($tbl !== '') {
            $pdo->prepare("DELETE FROM `{$tbl}` WHERE id = ?")->execute([(int) $_POST['id']]);
            $flash = 'Item deleted.';
        }
    } elseif ($act === 'save_cafe_cat') {
        $pdo->prepare('INSERT INTO cafe_categories (name, description, sort_order, is_visible) VALUES (?, ?, ?, 1)')
            ->execute([Validator::sanitizeText($_POST['name'] ?? '', 120), Validator::sanitizeText($_POST['description'] ?? '', 300), (int) ($_POST['sort_order'] ?? 0)]);
        $flash = 'Café category added.';
    } elseif ($act === 'save_cafe_item') {
        $pdo->prepare('INSERT INTO cafe_items (category_id, name, description, price_label, dietary_tag, is_featured, status, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                (int) $_POST['category_id'],
                Validator::sanitizeText($_POST['name'] ?? '', 160),
                Validator::sanitizeText($_POST['description'] ?? '', 350),
                Validator::sanitizeText($_POST['price_label'] ?? 'Ask at café', 80),
                Validator::sanitizeText($_POST['dietary_tag'] ?? 'Veg', 50),
                !empty($_POST['is_featured']) ? 1 : 0,
                ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
                (int) ($_POST['sort_order'] ?? 0),
            ]);
        $flash = 'Café item added.';
    } elseif ($act === 'save_camping') {
        $name = Validator::sanitizeText($_POST['name'] ?? '', 180);
        $pdo->prepare('INSERT INTO camping_options (slug, name, short_description, safety_permit_note, price_label, media_id, status) VALUES (?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::slugify($name), $name,
                Validator::sanitizeText($_POST['short_description'] ?? '', 400),
                Validator::sanitizeText($_POST['safety_permit_note'] ?? '', 350),
                Validator::sanitizeText($_POST['price_label'] ?? 'Request price', 120),
                !empty($_POST['media_id']) ? (int) $_POST['media_id'] : null,
                ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft',
            ]);
        $flash = 'Camping option saved.';
    } elseif ($act === 'save_experience') {
        $title = Validator::sanitizeText($_POST['title'] ?? '', 180);
        $pdo->prepare('INSERT INTO experiences (slug, title, duration_label, short_description, inclusions, price_label, media_id, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::slugify($title), $title,
                Validator::sanitizeText($_POST['duration_label'] ?? '', 100),
                Validator::sanitizeText($_POST['short_description'] ?? '', 400),
                Validator::sanitizeMultiline($_POST['inclusions'] ?? '', 1000),
                Validator::sanitizeText($_POST['price_label'] ?? 'Request price', 120),
                !empty($_POST['media_id']) ? (int) $_POST['media_id'] : null,
                !empty($_POST['is_featured']) ? 1 : 0,
                ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            ]);
        $flash = 'Experience saved.';
    } elseif ($act === 'save_package') {
        $title = Validator::sanitizeText($_POST['title'] ?? '', 200);
        $pdo->prepare('INSERT INTO packages (slug, title, duration_label, audience_tag, short_description, inclusions, exclusions, price_label, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::slugify($title), $title,
                Validator::sanitizeText($_POST['duration_label'] ?? '', 100),
                Validator::sanitizeText($_POST['audience_tag'] ?? 'Kumaon Travellers', 120),
                Validator::sanitizeText($_POST['short_description'] ?? '', 400),
                Validator::sanitizeMultiline($_POST['inclusions'] ?? '', 1500),
                Validator::sanitizeMultiline($_POST['exclusions'] ?? '', 1500),
                Validator::sanitizeText($_POST['price_label'] ?? 'Request price', 120),
                !empty($_POST['is_featured']) ? 1 : 0,
                ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            ]);
        $flash = 'Package saved.';
    } elseif ($act === 'save_package_day') {
        $pdo->prepare('INSERT INTO package_days (package_id, day_number, title, description) VALUES (?, ?, ?, ?)')
            ->execute([(int) $_POST['package_id'], max(1, (int) $_POST['day_number']), Validator::sanitizeText($_POST['title'] ?? '', 200), Validator::sanitizeMultiline($_POST['description'] ?? '', 1500)]);
        $flash = 'Itinerary day added.';
    } elseif ($act === 'save_destination') {
        $name = Validator::sanitizeText($_POST['name'] ?? '', 180);
        $pdo->prepare('INSERT INTO destinations (slug, name, region, guide_type, short_description, content, travel_note, media_id, is_featured, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::slugify($name), $name,
                Validator::sanitizeText($_POST['region'] ?? 'Almora, Kumaon', 120),
                ($_POST['guide_type'] ?? 'destination') === 'travel_guide' ? 'travel_guide' : 'destination',
                Validator::sanitizeText($_POST['short_description'] ?? '', 400),
                trim((string) ($_POST['content'] ?? '')),
                Validator::sanitizeText($_POST['travel_note'] ?? '', 350),
                !empty($_POST['media_id']) ? (int) $_POST['media_id'] : null,
                !empty($_POST['is_featured']) ? 1 : 0,
                ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
            ]);
        $flash = 'Destination / Travel Guide saved.';
    } elseif ($act === 'save_album') {
        $title = Validator::sanitizeText($_POST['title'] ?? '', 180);
        $pdo->prepare('INSERT INTO gallery_albums (slug, title, description, status) VALUES (?, ?, ?, "published")')
            ->execute([Validator::slugify($title), $title, Validator::sanitizeText($_POST['description'] ?? '', 350)]);
        $flash = 'Gallery album created.';
    } elseif ($act === 'save_gallery_item') {
        $pdo->prepare('INSERT INTO gallery_items (album_id, media_id, title, caption, is_visible) VALUES (?, ?, ?, ?, 1)')
            ->execute([(int) $_POST['album_id'], (int) $_POST['media_id'], Validator::sanitizeText($_POST['title'] ?? '', 180), Validator::sanitizeText($_POST['caption'] ?? '', 350)]);
        $flash = 'Photo added to album.';
    } elseif ($act === 'save_faq') {
        $pdo->prepare('INSERT INTO faqs (category, question, answer, is_featured, status, sort_order) VALUES (?, ?, ?, ?, ?, ?)')
            ->execute([
                Validator::sanitizeText($_POST['category'] ?? 'General', 80),
                Validator::sanitizeText($_POST['question'] ?? '', 300),
                Validator::sanitizeMultiline($_POST['answer'] ?? '', 2000),
                !empty($_POST['is_featured']) ? 1 : 0,
                ($_POST['status'] ?? 'published') === 'draft' ? 'draft' : 'published',
                (int) ($_POST['sort_order'] ?? 0),
            ]);
        $flash = 'FAQ added.';
    }
}

$mediaList = $pdo->query('SELECT id, original_name FROM media ORDER BY id DESC')->fetchAll();
?>
<div class="tabs">
  <?php foreach ($tabs as $k => $lbl): ?>
    <a href="<?= App::e(App::url('/admin/content.php?tab=' . $k)) ?>" class="<?= $tab === $k ? 'active' : '' ?>"><?= App::e($lbl) ?></a>
  <?php endforeach; ?>
</div>
<?php if ($flash !== ''): ?><div class="alert alert-ok"><?= App::e($flash) ?></div><?php endif; ?>

<?php if ($tab === 'rooms'):
  $rooms = $pdo->query('SELECT * FROM rooms ORDER BY sort_order ASC, id ASC')->fetchAll();
?>
  <div class="adm-card">
    <h2 style="margin-top:0;">Add Homestay Room</h2>
    <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_room">
      <div class="form-row">
        <div><label>Room Name</label><input type="text" name="name" required></div>
        <div><label>Price Label</label><input type="text" name="price_label" value="Request price"></div>
        <div><label>Status</label><select name="status"><option value="published">Published</option><option value="draft">Draft</option></select></div>
        <div><label>Image</label><select name="media_id"><option value="">— None —</option><?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"><?= App::e($m['original_name']) ?></option><?php endforeach; ?></select></div>
      </div>
      <div class="form-row">
        <div><label>Adults</label><input type="number" name="capacity_adults" value="2"></div>
        <div><label>Children</label><input type="number" name="capacity_children" value="1"></div>
        <div><label>Short Description</label><input type="text" name="short_description"></div>
      </div>
      <label style="margin-bottom:.75rem;"><input type="checkbox" name="is_featured" value="1" checked> Feature on homepage</label>
      <button type="submit" class="btn btn-primary">Save Room</button>
    </form>
  </div>
  <div class="adm-card">
    <h2 style="margin-top:0;">Existing Rooms &amp; Amenities</h2>
    <?php foreach ($rooms as $r):
      $ams = $pdo->query('SELECT * FROM room_amenities WHERE room_id=' . (int) $r['id'])->fetchAll();
    ?>
      <div style="border:1px solid var(--adm-border);padding:1rem;border-radius:8px;margin-bottom:1rem;">
        <strong><?= App::e($r['name']) ?></strong> <span class="badge"><?= App::e($r['status']) ?></span> · <?= App::e($r['price_label']) ?>
        <form method="post" style="display:inline;float:right;"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="rooms"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-danger btn-sm" onclick="return confirm('Delete room?')">Delete</button></form>
        <ul style="margin:.5rem 0;">
          <?php foreach ($ams as $a): ?>
            <li><?= App::e($a['amenity_name']) ?> <?= $a['is_verified'] ? '(Verified)' : '(Unverified)' ?></li>
          <?php endforeach; ?>
        </ul>
        <form method="post" style="display:flex;gap:.5rem;align-items:center;flex-wrap:wrap;">
          <?= Security::csrfField() ?><input type="hidden" name="action" value="add_amenity"><input type="hidden" name="room_id" value="<?= (int) $r['id'] ?>">
          <input type="text" name="amenity_name" placeholder="Add amenity..." required style="max-width:260px;">
          <label style="margin:0;"><input type="checkbox" name="is_verified" value="1"> Verified</label>
          <button type="submit" class="btn btn-outline btn-sm">Add Amenity</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
<?php elseif ($tab === 'cafe'):
  $cats = $pdo->query('SELECT * FROM cafe_categories ORDER BY sort_order ASC')->fetchAll();
  $items = $pdo->query('SELECT ci.*, cc.name AS cat_name FROM cafe_items ci JOIN cafe_categories cc ON ci.category_id = cc.id ORDER BY ci.id DESC')->fetchAll();
?>
  <div class="form-row">
    <div class="adm-card">
      <h2 style="margin-top:0;">Add Café Category</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_cafe_cat">
        <div style="margin-bottom:.6rem;"><label>Category Name</label><input type="text" name="name" required></div>
        <div style="margin-bottom:.6rem;"><label>Description</label><input type="text" name="description"></div>
        <button type="submit" class="btn btn-primary">Add Category</button>
      </form>
    </div>
    <div class="adm-card">
      <h2 style="margin-top:0;">Add Café Item</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_cafe_item">
        <div style="margin-bottom:.6rem;"><label>Category</label><select name="category_id"><?php foreach ($cats as $c): ?><option value="<?= (int) $c['id'] ?>"><?= App::e($c['name']) ?></option><?php endforeach; ?></select></div>
        <div style="margin-bottom:.6rem;"><label>Item Name</label><input type="text" name="name" required></div>
        <div style="margin-bottom:.6rem;"><label>Price Label</label><input type="text" name="price_label" value="Ask at café"></div>
        <div style="margin-bottom:.6rem;"><label>Description</label><input type="text" name="description"></div>
        <button type="submit" class="btn btn-primary">Add Item</button>
      </form>
    </div>
  </div>
  <div class="adm-card">
    <table><thead><tr><th>Category</th><th>Item</th><th>Price</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($items as $it): ?>
        <tr><td><?= App::e($it['cat_name']) ?></td><td><?= App::e($it['name']) ?></td><td><?= App::e($it['price_label']) ?></td>
        <td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="cafe_items"><input type="hidden" name="id" value="<?= (int) $it['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr>
      <?php endforeach; ?>
    </tbody></table>
  </div>
<?php elseif ($tab === 'camping'):
  $rows = $pdo->query('SELECT * FROM camping_options ORDER BY id DESC')->fetchAll();
?>
  <div class="adm-card">
    <h2 style="margin-top:0;">Add Camping Option</h2>
    <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_camping">
      <div class="form-row">
        <div><label>Name</label><input type="text" name="name" required></div>
        <div><label>Price Label</label><input type="text" name="price_label" value="Request price"></div>
        <div><label>Status</label><select name="status"><option value="draft">Draft</option><option value="published">Published</option></select></div>
      </div>
      <div style="margin-bottom:.6rem;"><label>Short Description</label><input type="text" name="short_description"></div>
      <div style="margin-bottom:.6rem;"><label>Safety &amp; Permit Note</label><input type="text" name="safety_permit_note" value="Subject to local authorization and seasonal availability."></div>
      <button type="submit" class="btn btn-primary">Save Camping Option</button>
    </form>
  </div>
  <div class="adm-card">
    <table><thead><tr><th>Name</th><th>Status</th><th>Action</th></tr></thead><tbody>
      <?php foreach ($rows as $r): ?><tr><td><?= App::e($r['name']) ?></td><td><span class="badge"><?= App::e($r['status']) ?></span></td><td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="camping_options"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
    </tbody></table>
  </div>
<?php elseif ($tab === 'experiences'):
  $rows = $pdo->query('SELECT * FROM experiences ORDER BY id DESC')->fetchAll();
?>
  <div class="adm-card">
    <h2 style="margin-top:0;">Add Experience</h2>
    <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_experience">
      <div class="form-row">
        <div><label>Title</label><input type="text" name="title" required></div>
        <div><label>Duration</label><input type="text" name="duration_label" value="Duration on request"></div>
        <div><label>Price Label</label><input type="text" name="price_label" value="Request price"></div>
      </div>
      <div style="margin-bottom:.6rem;"><label>Short Description</label><input type="text" name="short_description"></div>
      <div style="margin-bottom:.6rem;"><label>Inclusions</label><textarea name="inclusions" rows="2"></textarea></div>
      <label style="margin-bottom:.6rem;"><input type="checkbox" name="is_featured" value="1" checked> Feature on homepage</label>
      <button type="submit" class="btn btn-primary">Save Experience</button>
    </form>
  </div>
  <div class="adm-card"><table><thead><tr><th>Title</th><th>Duration</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?><tr><td><?= App::e($r['title']) ?></td><td><?= App::e($r['duration_label']) ?></td><td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="experiences"><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
<?php elseif ($tab === 'packages'):
  $pkgs = $pdo->query('SELECT * FROM packages ORDER BY id DESC')->fetchAll();
?>
  <div class="form-row">
    <div class="adm-card">
      <h2 style="margin-top:0;">Add Package</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_package">
        <div style="margin-bottom:.6rem;"><label>Title</label><input type="text" name="title" required></div>
        <div style="margin-bottom:.6rem;"><label>Duration</label><input type="text" name="duration_label" value="2 Nights / 3 Days"></div>
        <div style="margin-bottom:.6rem;"><label>Audience Tag</label><input type="text" name="audience_tag" value="Delhi NCR &amp; North India"></div>
        <div style="margin-bottom:.6rem;"><label>Short Description</label><input type="text" name="short_description"></div>
        <div style="margin-bottom:.6rem;"><label>Price Label</label><input type="text" name="price_label" value="Request price"></div>
        <button type="submit" class="btn btn-primary">Save Package</button>
      </form>
    </div>
    <div class="adm-card">
      <h2 style="margin-top:0;">Add Package Itinerary Day</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_package_day">
        <div style="margin-bottom:.6rem;"><label>Package</label><select name="package_id"><?php foreach ($pkgs as $pk): ?><option value="<?= (int) $pk['id'] ?>"><?= App::e($pk['title']) ?></option><?php endforeach; ?></select></div>
        <div style="margin-bottom:.6rem;"><label>Day Number</label><input type="number" name="day_number" value="1" min="1"></div>
        <div style="margin-bottom:.6rem;"><label>Day Title</label><input type="text" name="title" required></div>
        <div style="margin-bottom:.6rem;"><label>Description</label><textarea name="description" rows="2" required></textarea></div>
        <button type="submit" class="btn btn-secondary">Add Day</button>
      </form>
    </div>
  </div>
  <div class="adm-card"><table><thead><tr><th>Package</th><th>Duration</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($pkgs as $pk): ?><tr><td><?= App::e($pk['title']) ?></td><td><?= App::e($pk['duration_label']) ?></td><td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="packages"><input type="hidden" name="id" value="<?= (int) $pk['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
<?php elseif ($tab === 'destinations'):
  $dests = $pdo->query('SELECT * FROM destinations ORDER BY id DESC')->fetchAll();
?>
  <div class="adm-card">
    <h2 style="margin-top:0;">Add Destination or Travel Guide</h2>
    <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_destination">
      <div class="form-row">
        <div><label>Name / Title</label><input type="text" name="name" required></div>
        <div><label>Region / Route</label><input type="text" name="region" value="Almora, Kumaon"></div>
        <div><label>Type</label><select name="guide_type"><option value="destination">Destination</option><option value="travel_guide">Travel Guide</option></select></div>
      </div>
      <div style="margin-bottom:.6rem;"><label>Short Description</label><input type="text" name="short_description"></div>
      <div style="margin-bottom:.6rem;"><label>Content</label><textarea name="content" rows="3"></textarea></div>
      <div style="margin-bottom:.6rem;"><label>Travel Verification Note</label><input type="text" name="travel_note" value="Verify local road and weather conditions before travelling."></div>
      <button type="submit" class="btn btn-primary">Save Guide</button>
    </form>
  </div>
  <div class="adm-card"><table><thead><tr><th>Title</th><th>Type</th><th>Region</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($dests as $d): ?><tr><td><?= App::e($d['name']) ?></td><td><span class="badge"><?= App::e($d['guide_type']) ?></span></td><td><?= App::e($d['region']) ?></td><td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="destinations"><input type="hidden" name="id" value="<?= (int) $d['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
<?php elseif ($tab === 'gallery'):
  $albums = $pdo->query('SELECT * FROM gallery_albums ORDER BY id DESC')->fetchAll();
?>
  <div class="form-row">
    <div class="adm-card">
      <h2 style="margin-top:0;">Create Gallery Album</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_album">
        <div style="margin-bottom:.6rem;"><label>Album Title</label><input type="text" name="title" required></div>
        <div style="margin-bottom:.6rem;"><label>Description</label><input type="text" name="description"></div>
        <button type="submit" class="btn btn-primary">Create Album</button>
      </form>
    </div>
    <div class="adm-card">
      <h2 style="margin-top:0;">Add Photo to Album</h2>
      <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_gallery_item">
        <div style="margin-bottom:.6rem;"><label>Album</label><select name="album_id"><?php foreach ($albums as $al): ?><option value="<?= (int) $al['id'] ?>"><?= App::e($al['title']) ?></option><?php endforeach; ?></select></div>
        <div style="margin-bottom:.6rem;"><label>Media Image</label><select name="media_id" required><?php foreach ($mediaList as $m): ?><option value="<?= (int) $m['id'] ?>"><?= App::e($m['original_name']) ?></option><?php endforeach; ?></select></div>
        <div style="margin-bottom:.6rem;"><label>Caption</label><input type="text" name="caption"></div>
        <button type="submit" class="btn btn-secondary">Add to Album</button>
      </form>
    </div>
  </div>
<?php elseif ($tab === 'faqs'):
  $faqs = $pdo->query('SELECT * FROM faqs ORDER BY sort_order ASC, id DESC')->fetchAll();
?>
  <div class="adm-card">
    <h2 style="margin-top:0;">Add FAQ</h2>
    <form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="save_faq">
      <div class="form-row">
        <div><label>Category</label><input type="text" name="category" value="Bookings &amp; Enquiries"></div>
        <div><label>Question</label><input type="text" name="question" required></div>
      </div>
      <div style="margin-bottom:.6rem;"><label>Answer</label><textarea name="answer" rows="2" required></textarea></div>
      <label style="margin-bottom:.6rem;"><input type="checkbox" name="is_featured" value="1" checked> Show on homepage</label>
      <button type="submit" class="btn btn-primary">Add FAQ</button>
    </form>
  </div>
  <div class="adm-card"><table><thead><tr><th>Category</th><th>Question</th><th>Action</th></tr></thead><tbody>
    <?php foreach ($faqs as $f): ?><tr><td><?= App::e($f['category']) ?></td><td><?= App::e($f['question']) ?></td><td><form method="post"><?= Security::csrfField() ?><input type="hidden" name="action" value="delete_row"><input type="hidden" name="table" value="faqs"><input type="hidden" name="id" value="<?= (int) $f['id'] ?>"><button class="btn btn-danger btn-sm">Delete</button></form></td></tr><?php endforeach; ?>
  </tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/layout_bottom.php'; ?>
