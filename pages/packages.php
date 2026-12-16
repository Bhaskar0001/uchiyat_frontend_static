<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Stay Package';
?>
<section class="section theme-cream">
  <div class="container">
    <p style="max-width:760px;"><?= nl2br(App::e($page['content'] ?? '')) ?></p>
    <div class="grid" style="margin-top:1.5rem;">
      <?php foreach ($packages as $pkg): ?>
        <article class="card">
          <div class="card-body">
            <div class="card-meta"><?= App::e($pkg['duration_label']) ?> · <?= App::e($pkg['audience_tag']) ?></div>
            <h3><?= App::e($pkg['title']) ?></h3>
            <p><?= App::e($pkg['short_description']) ?></p>
            <?php if (!empty($pkg['description'])): ?><p><?= nl2br(App::e($pkg['description'])) ?></p><?php endif; ?>

            <?php if (!empty($pkg['days'])): ?>
              <h4 style="margin-top:1rem;">Day-wise Outline</h4>
              <ol style="padding-left:1.25rem;">
                <?php foreach ($pkg['days'] as $day): ?>
                  <li style="margin-bottom:.5rem;">
                    <strong>Day <?= (int) $day['day_number'] ?>: <?= App::e($day['title']) ?></strong><br>
                    <span class="card-meta"><?= App::e($day['description']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ol>
            <?php endif; ?>

            <div class="grid grid-2" style="margin-top:1rem;">
              <?php if (!empty($pkg['inclusions'])): ?>
                <div><strong>Inclusions:</strong><br><span class="card-meta"><?= nl2br(App::e($pkg['inclusions'])) ?></span></div>
              <?php endif; ?>
              <?php if (!empty($pkg['exclusions'])): ?>
                <div><strong>Exclusions:</strong><br><span class="card-meta"><?= nl2br(App::e($pkg['exclusions'])) ?></span></div>
              <?php endif; ?>
            </div>

            <div class="card-footer">
              <span class="badge"><?= App::e($pkg['price_label']) ?></span>
              <a class="btn btn-primary" href="#enquiry">Request Package Quote</a>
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
