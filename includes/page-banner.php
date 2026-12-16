<?php
declare(strict_types=1);
?>
<section class="page-banner">
  <div class="container">
    <?php if (!empty($breadcrumbs)): ?>
      <nav class="breadcrumbs" aria-label="Breadcrumb">
        <?php foreach ($breadcrumbs as $i => $crumb): ?>
          <?php if ($i > 0): ?> / <?php endif; ?>
          <?php if ($i < count($breadcrumbs) - 1): ?>
            <a href="<?= App::e(App::url($crumb['url'])) ?>"><?= App::e($crumb['label']) ?></a>
          <?php else: ?>
            <span aria-current="page"><?= App::e($crumb['label']) ?></span>
          <?php endif; ?>
        <?php endforeach; ?>
      </nav>
    <?php endif; ?>
    <h1><?= App::e($page['title']) ?></h1>
    <?php if (!empty($page['subtitle'])): ?>
      <p style="margin:.5rem 0 0;max-width:680px;color:#E8E2D5;"><?= App::e($page['subtitle']) ?></p>
    <?php endif; ?>
  </div>
</section>
