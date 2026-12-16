<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container" style="max-width:840px;">
    <div class="card">
      <div class="card-body">
        <?= $page['content'] ?? '' ?>
      </div>
    </div>
  </div>
</section>
