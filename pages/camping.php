<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Camping (Subject to Verification)';
?>
<section class="section theme-cream">
  <div class="container">
    <div class="notice-box"><?= nl2br(App::e($page['content'] ?? '')) ?></div>

    <?php if (empty($campingOptions)): ?>
      <p>No camping options are currently active. Please contact the host to check seasonal availability.</p>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($campingOptions as $opt): ?>
          <article class="card">
            <?php if (!empty($opt['file_path'])): ?>
              <div class="card-media"><img src="<?= App::e(App::uploadUrl($opt['file_path'])) ?>" alt="<?= App::e($opt['alt_text'] ?: $opt['name']) ?>" loading="lazy"></div>
            <?php endif; ?>
            <div class="card-body">
              <h3><?= App::e($opt['name']) ?></h3>
              <p><?= App::e($opt['short_description']) ?></p>
              <?php if (!empty($opt['description'])): ?><p><?= nl2br(App::e($opt['description'])) ?></p><?php endif; ?>
              <p class="card-meta"><strong>Safety & Permit Note:</strong> <?= App::e($opt['safety_permit_note']) ?></p>
              <div class="card-footer">
                <span class="badge"><?= App::e($opt['price_label']) ?></span>
                <a class="btn btn-primary" href="#enquiry">Check Availability</a>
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
