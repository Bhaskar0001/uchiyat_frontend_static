<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container">
    <p style="max-width:760px;"><?= nl2br(App::e($page['content'] ?? '')) ?></p>
    <div class="grid grid-2" style="margin-top:1.5rem;">
      <?php foreach ($destinations as $dest): ?>
        <article class="card">
          <?php if (!empty($dest['file_path'])): ?>
            <div class="card-media"><img src="<?= App::e(App::uploadUrl($dest['file_path'])) ?>" alt="<?= App::e($dest['alt_text'] ?: $dest['name']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="card-body">
            <div class="card-meta"><?= App::e($dest['region']) ?></div>
            <h3><?= App::e($dest['name']) ?></h3>
            <p><?= App::e($dest['short_description']) ?></p>
            <?php if (!empty($dest['content'])): ?><div><?= $dest['content'] ?></div><?php endif; ?>
            <div class="notice-box" style="margin-top:auto;"><strong>Travel Note:</strong> <?= App::e($dest['travel_note']) ?></div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
