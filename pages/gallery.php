<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container">
    <p style="max-width:760px;"><?= nl2br(App::e($page['content'] ?? '')) ?></p>
    <?php if (empty($albums)): ?>
      <div class="notice-box">No photo albums are published yet. Upload verified property or destination photographs in Admin &rarr; Media &amp; Content.</div>
    <?php else: ?>
      <?php foreach ($albums as $album): ?>
        <div style="margin-top:2.5rem;">
          <h2><?= App::e($album['title']) ?></h2>
          <?php if (!empty($album['description'])): ?><p class="card-meta"><?= App::e($album['description']) ?></p><?php endif; ?>
          <?php if (empty($album['items'])): ?>
            <p class="card-meta">No photos added to this album yet.</p>
          <?php else: ?>
            <div class="grid grid-3">
              <?php foreach ($album['items'] as $item):
                $src = $item['thumbnail_path'] ?: $item['file_path'];
                $cap = $item['caption'] ?: $item['media_caption'];
              ?>
                <figure class="card" style="margin:0;">
                  <a href="<?= App::e(App::uploadUrl($item['file_path'])) ?>" target="_blank" rel="noopener">
                    <div class="card-media"><img src="<?= App::e(App::uploadUrl($src)) ?>" alt="<?= App::e($item['alt_text'] ?: $item['title']) ?>" loading="lazy" width="<?= (int) ($item['width'] ?: 600) ?>" height="<?= (int) ($item['height'] ?: 400) ?>"></div>
                  </a>
                  <figcaption class="card-body">
                    <?php if (!empty($item['title'])): ?><strong><?= App::e($item['title']) ?></strong><?php endif; ?>
                    <?php if (!empty($cap)): ?><span class="card-meta"><?= App::e($cap) ?></span><?php endif; ?>
                    <span class="badge" style="align-self:flex-start;margin-top:.5rem;"><?= !empty($item['is_owner_verified']) ? 'Property Photo' : 'Destination / Reference' ?></span>
                  </figcaption>
                </figure>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>
</section>
