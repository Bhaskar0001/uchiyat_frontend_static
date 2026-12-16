<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$preselectedService = 'Travel Planning / General';
?>
<section class="section theme-cream">
  <div class="container">
    <p style="max-width:760px;"><?= nl2br(App::e($page['content'] ?? '')) ?></p>
    <div class="grid" style="margin-top:1.5rem;">
      <?php foreach ($guides as $guide): ?>
        <article class="card">
          <div class="card-body">
            <div class="card-meta"><?= App::e($guide['region']) ?></div>
            <h2><?= App::e($guide['name']) ?></h2>
            <p><?= App::e($guide['short_description']) ?></p>
            <div><?= $guide['content'] ?></div>
            <div class="notice-box"><strong>Important:</strong> <?= App::e($guide['travel_note']) ?></div>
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
