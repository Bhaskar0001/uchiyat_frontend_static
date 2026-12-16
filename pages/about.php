<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container">
    <div class="grid grid-2">
      <div>
        <h2>Rooted in Deghat, Almora</h2>
        <p><?= nl2br(App::e($page['content'] ?? '')) ?></p>
        <p><strong>Location:</strong> <?= App::e($settings['location_short'] ?? 'Deghat, Almora, Uttarakhand, India') ?></p>
        <p><strong>Host Contact:</strong> <?= App::e($settings['phone_display'] ?? '+91 7906681573') ?></p>
      </div>
      <div class="card">
        <div class="card-body">
          <h3>Our Enquiry-First Promise</h3>
          <ul>
            <li>No fake scarcity, countdown timers, or unverified claims.</li>
            <li>No automated online payments before host confirmation.</li>
            <li>Honest seasonal guidance on roads, weather, and camping availability.</li>
            <li>Personal communication via phone or WhatsApp before your arrival.</li>
          </ul>
          <a class="btn btn-primary" href="<?= App::e(App::url('/contact#enquiry')) ?>">Send an Enquiry</a>
        </div>
      </div>
    </div>

    <?php if (!empty($testimonials)): ?>
      <div style="margin-top:3rem;">
        <h2>Approved Guest Notes</h2>
        <div class="grid grid-3">
          <?php foreach ($testimonials as $t): ?>
            <blockquote class="card" style="margin:0;">
              <div class="card-body">
                <p>"<?= App::e($t['quote']) ?>"</p>
                <footer class="card-meta" style="margin-top:auto;"><strong><?= App::e($t['guest_name']) ?></strong> · <?= App::e($t['source_name']) ?></footer>
              </div>
            </blockquote>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>
