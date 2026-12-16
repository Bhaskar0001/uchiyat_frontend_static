<?php
declare(strict_types=1);

$brand = $settings['brand_name'] ?? 'UCHIYAT';
$waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '917906681573') ?: '917906681573';
$phoneDisplay = $settings['phone_display'] ?? '+91 7906681573';
$telHref = 'tel:+' . $waNumber;
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h3><?= App::e($brand) ?></h3>
        <p><?= App::e($settings['tagline'] ?? 'Come for the mountains. Stay for the feeling.') ?></p>
        <p><?= App::e($settings['location_short'] ?? 'Deghat, Almora, Uttarakhand, India') ?></p>
        <p>
          Phone / WhatsApp: <a href="<?= App::e($telHref) ?>"><?= App::e($phoneDisplay) ?></a>
        </p>
        <?php if (!empty($socialLinks)): ?>
          <p style="display:flex;gap:.75rem;flex-wrap:wrap;margin-top:.75rem;">
            <?php foreach ($socialLinks as $soc): ?>
              <a href="<?= App::e($soc['url']) ?>" target="_blank" rel="noopener noreferrer"><?= App::e($soc['label']) ?></a>
            <?php endforeach; ?>
          </p>
        <?php endif; ?>
      </div>

      <?php foreach ($footerColumns as $col): ?>
        <div>
          <h4><?= App::e($col['title']) ?></h4>
          <ul>
            <?php foreach ($col['links'] as $link):
              $href = !empty($link['is_external']) ? $link['url'] : App::url($link['url']);
              $target = !empty($link['is_external']) ? ' target="_blank" rel="noopener noreferrer"' : '';
            ?>
              <li><a href="<?= App::e($href) ?>"<?= $target ?>><?= App::e($link['label']) ?></a></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="footer-bottom">
      <span><?= App::e($settings['footer_copyright'] ?? '© UCHIYAT · Deghat, Almora, Uttarakhand.') ?></span>
      <span>Enquiry-only platform · All stays confirmed manually by host</span>
    </div>
  </div>
</footer>

<div class="floating-contact" aria-label="Quick contact actions">
  <a href="<?= App::e($telHref) ?>" aria-label="Call <?= App::e($phoneDisplay) ?>">Call</a>
  <a class="wa-btn" href="https://wa.me/<?= App::e($waNumber) ?>" target="_blank" rel="noopener noreferrer" aria-label="Message on WhatsApp">WhatsApp</a>
</div>

<script src="<?= App::e(App::asset('js/main.js')) ?>" defer></script>
</body>
</html>
