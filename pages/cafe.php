<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Work-from-Hills Café';
?>
<section class="section theme-cream">
  <div class="container">
    <div class="notice-box"><?= nl2br(App::e($page['content'] ?? '')) ?></div>

    <h2>Café Menu & Offerings</h2>
    <?php if (empty($cafeMenu)): ?>
      <p>Menu items are being updated. Please enquire with the host for seasonal availability.</p>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($cafeMenu as $cat): ?>
          <article class="card">
            <div class="card-body">
              <h3><?= App::e($cat['name']) ?></h3>
              <?php if (!empty($cat['description'])): ?><p class="card-meta"><?= App::e($cat['description']) ?></p><?php endif; ?>
              <?php if (empty($cat['items'])): ?>
                <p class="card-meta">No published items in this category yet.</p>
              <?php else: ?>
                <?php foreach ($cat['items'] as $item): ?>
                  <div style="border-top:1px solid var(--color-border);padding:.75rem 0;">
                    <div style="display:flex;justify-content:space-between;gap:.5rem;">
                      <strong><?= App::e($item['name']) ?></strong>
                      <span class="badge"><?= App::e($item['price_label']) ?></span>
                    </div>
                    <p class="card-meta" style="margin:.25rem 0 0;"><?= App::e($item['description']) ?> · <?= App::e($item['dietary_tag']) ?></p>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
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
