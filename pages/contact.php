<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
$waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '917906681573') ?: '917906681573';
?>
<section class="section theme-cream">
  <div class="container">
    <div class="grid grid-2" style="align-items:start;">
      <div>
        <h2>Direct Host Contact</h2>
        <p><?= nl2br(App::e($page['content'] ?? '')) ?></p>
        <div class="card" style="margin-top:1.25rem;">
          <div class="card-body">
            <p><strong>Address:</strong><br><?= App::e($settings['address_full'] ?? 'Deghat, Almora, Uttarakhand') ?></p>
            <p><strong>Phone / WhatsApp:</strong><br><a href="tel:+<?= App::e($waNumber) ?>"><?= App::e($settings['phone_display'] ?? '+91 7906681573') ?></a></p>
            <?php if (!empty($settings['email_public'])): ?>
              <p><strong>Email:</strong><br><?= App::e($settings['email_public']) ?></p>
            <?php endif; ?>
            <div style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:.75rem;">
              <a class="btn btn-primary" href="https://wa.me/<?= App::e($waNumber) ?>" target="_blank" rel="noopener noreferrer">Message on WhatsApp</a>
              <?php if (!empty($settings['map_directions_url'])): ?>
                <a class="btn btn-outline" href="<?= App::e($settings['map_directions_url']) ?>" target="_blank" rel="noopener noreferrer">Open Map Directions</a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <div>
        <?php require APP_ROOT . '/includes/enquiry-form.php'; ?>
      </div>
    </div>
  </div>
</section>
