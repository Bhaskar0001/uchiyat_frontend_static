<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container" style="max-width:840px;">
    <?php
    $grouped = [];
    foreach ($faqs as $f) {
        $grouped[$f['category']][] = $f;
    }
    foreach ($grouped as $cat => $items):
    ?>
      <h2 style="margin-top:2rem;"><?= App::e($cat) ?></h2>
      <?php foreach ($items as $faq): ?>
        <div class="faq-item">
          <button type="button" class="faq-question" aria-expanded="false">
            <span><?= App::e($faq['question']) ?></span><span>+</span>
          </button>
          <div class="faq-answer" hidden><?= nl2br(App::e($faq['answer'])) ?></div>
        </div>
      <?php endforeach; ?>
    <?php endforeach; ?>
  </div>
</section>
