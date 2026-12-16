<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Local Experiences';
?>
<section class="section theme-cream">
  <div class="container">
    <p style="max-width:760px;"><?= nl2br(App::e($page['content'] ?? '')) ?></p>
    <div class="grid grid-2" style="margin-top:1.5rem;">
      <?php foreach ($experiences as $exp): ?>
        <article class="card">
          <?php if (!empty($exp['file_path'])): ?>
            <div class="card-media"><img src="<?= App::e(App::uploadUrl($exp['file_path'])) ?>" alt="<?= App::e($exp['alt_text'] ?: $exp['title']) ?>" loading="lazy"></div>
          <?php endif; ?>
          <div class="card-body">
            <div class="card-meta"><?= App::e($exp['duration_label']) ?></div>
            <h3><?= App::e($exp['title']) ?></h3>
            <p><?= App::e($exp['short_description']) ?></p>
            <?php if (!empty($exp['inclusions'])): ?><p class="card-meta"><strong>Inclusions:</strong> <?= nl2br(App::e($exp['inclusions'])) ?></p><?php endif; ?>
            <div class="card-footer">
              <span class="badge"><?= App::e($exp['price_label']) ?></span>
              <a class="btn btn-primary" href="#enquiry">Enquire</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section theme-white">
  <div class="container">
    <?php require APP_ROOT . '/includes/enquiry-form.php'; ?>
  </div>
</section>
