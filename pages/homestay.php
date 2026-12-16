<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Homestay';
?>
<section class="section theme-cream">
  <div class="container">
    <div class="notice-box"><?= nl2br(App::e($page['content'] ?? '')) ?></div>

    <h2>Homestay Rooms</h2>
    <?php if (empty($rooms)): ?>
      <p>No published rooms yet. Please check back or send an enquiry below.</p>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($rooms as $room): ?>
          <article class="card">
            <?php if (!empty($room['file_path'])): ?>
              <div class="card-media"><img src="<?= App::e(App::uploadUrl($room['file_path'])) ?>" alt="<?= App::e($room['alt_text'] ?: $room['name']) ?>" loading="lazy"></div>
            <?php endif; ?>
            <div class="card-body">
              <div class="card-meta">Capacity: <?= (int) $room['capacity_adults'] ?> adults, <?= (int) $room['capacity_children'] ?> children</div>
              <h3><?= App::e($room['name']) ?></h3>
              <p><?= App::e($room['short_description']) ?></p>
              <?php if (!empty($room['description'])): ?><p class="card-meta"><?= nl2br(App::e($room['description'])) ?></p><?php endif; ?>
              <?php if (!empty($room['amenities'])): ?>
                <ul style="padding-left:1.2rem;margin:.5rem 0;">
                  <?php foreach ($room['amenities'] as $am): ?>
                    <li><?= App::e($am['amenity_name']) ?><?= !$am['is_verified'] ? ' <em>(Pending verification)</em>' : '' ?></li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
              <div class="card-footer">
                <span class="badge"><?= App::e($room['price_label']) ?></span>
                <a class="btn btn-primary" href="#enquiry">Enquire for This Room</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<section class="section theme-white">
  <div class="container">
    <?php require APP_ROOT . '/includes/enquiry-form.php'; ?>
  </div>
</section>
