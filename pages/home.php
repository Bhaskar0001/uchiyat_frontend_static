<?php
declare(strict_types=1);

foreach ($sections as $sec):
    $key = $sec['section_key'];
    $theme = 'theme-' . ($sec['theme'] ?? 'cream');
    $spacing = 'spacing-' . ($sec['spacing'] ?? 'normal');
    $bgUrl = !empty($sec['bg_file_path']) ? App::uploadUrl($sec['bg_file_path']) : '';
    $overlay = (float) ($sec['overlay_opacity'] ?? 0.45);

    if ($key === 'hero'):
        $heroBg = $bgUrl ?: (!empty($page['hero_file_path']) ? App::uploadUrl($page['hero_file_path']) : '');
        $heroStyle = $heroBg ? 'background-image:url(\'' . App::e($heroBg) . '\');' : '';
?>
<section class="hero" style="<?= $heroStyle ?>--overlay:<?= App::e((string) $overlay) ?>;">
  <div class="hero-overlay"></div>
  <div class="container hero-content">
    <?php if (!empty($sec['subtitle'])): ?><span class="eyebrow"><?= App::e($sec['subtitle']) ?></span><?php endif; ?>
    <h1><?= App::e($sec['title']) ?></h1>
    <?php if (!empty($sec['body'])): ?><p><?= App::e($sec['body']) ?></p><?php endif; ?>
    <div class="hero-actions">
      <?php if (!empty($sec['cta_label']) && !empty($sec['cta_url'])): ?>
        <a class="btn btn-light" href="<?= App::e(App::url($sec['cta_url'])) ?>"><?= App::e($sec['cta_label']) ?></a>
      <?php endif; ?>
      <?php if (!empty($sec['secondary_cta_label']) && !empty($sec['secondary_cta_url'])): ?>
        <a class="btn btn-secondary" href="<?= App::e(App::url($sec['secondary_cta_url'])) ?>" target="_blank" rel="noopener noreferrer"><?= App::e($sec['secondary_cta_label']) ?></a>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php continue; endif; ?>

<section class="section <?= App::e($theme) ?> <?= App::e($spacing) ?>"
  <?php if ($bgUrl): ?>style="background-image:linear-gradient(rgba(21,40,32,<?= App::e((string) $overlay) ?>),rgba(21,40,32,<?= App::e((string) $overlay) ?>)),url('<?= App::e($bgUrl) ?>');background-size:cover;background-position:center;"<?php endif; ?>>
  <div class="container">
    <?php if (!empty($sec['subtitle'])): ?><span class="eyebrow"><?= App::e($sec['subtitle']) ?></span><?php endif; ?>
    <h2><?= App::e($sec['title']) ?></h2>
    <?php if (!empty($sec['body'])): ?><p style="max-width:740px;"><?= nl2br(App::e($sec['body'])) ?></p><?php endif; ?>

    <?php if ($key === 'homestay' && !empty($rooms)): ?>
      <div class="grid grid-2" style="margin-top:1.75rem;">
        <?php foreach ($rooms as $room): ?>
          <article class="card">
            <?php if (!empty($room['file_path'])): ?>
              <div class="card-media"><img src="<?= App::e(App::uploadUrl($room['file_path'])) ?>" alt="<?= App::e($room['alt_text'] ?: $room['name']) ?>" loading="lazy" width="<?= (int) ($room['width'] ?: 600) ?>" height="<?= (int) ($room['height'] ?: 400) ?>"></div>
            <?php endif; ?>
            <div class="card-body">
              <div class="card-meta">Up to <?= (int) $room['capacity_adults'] ?> adults · <?= (int) $room['capacity_children'] ?> children</div>
              <h3><?= App::e($room['name']) ?></h3>
              <p><?= App::e($room['short_description']) ?></p>
              <div class="card-footer">
                <span class="badge"><?= App::e($room['price_label']) ?></span>
                <a class="btn btn-outline" href="<?= App::e(App::url('/homestay')) ?>">Room Details</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'cafe' && !empty($cafeMenu)): ?>
      <div class="grid grid-2" style="margin-top:1.75rem;">
        <?php foreach ($cafeMenu as $cat): if (empty($cat['items'])) continue; ?>
          <article class="card">
            <div class="card-body">
              <h3><?= App::e($cat['name']) ?></h3>
              <?php foreach ($cat['items'] as $item): ?>
                <div style="border-top:1px solid var(--color-border);padding:.65rem 0;">
                  <strong><?= App::e($item['name']) ?></strong>
                  <span class="badge" style="float:right;"><?= App::e($item['price_label']) ?></span>
                  <p class="card-meta" style="margin:.2rem 0 0;"><?= App::e($item['description']) ?></p>
                </div>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'experiences' && !empty($experiences)): ?>
      <div class="grid grid-2" style="margin-top:1.75rem;">
        <?php foreach ($experiences as $exp): ?>
          <article class="card">
            <div class="card-body">
              <div class="card-meta"><?= App::e($exp['duration_label']) ?></div>
              <h3><?= App::e($exp['title']) ?></h3>
              <p><?= App::e($exp['short_description']) ?></p>
              <div class="card-footer">
                <span class="badge"><?= App::e($exp['price_label']) ?></span>
                <a class="btn btn-outline" href="<?= App::e(App::url('/experiences')) ?>">Explore</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'packages' && !empty($packages)): ?>
      <div class="grid grid-2" style="margin-top:1.75rem;">
        <?php foreach ($packages as $pkg): ?>
          <article class="card">
            <div class="card-body">
              <div class="card-meta"><?= App::e($pkg['duration_label']) ?> · <?= App::e($pkg['audience_tag']) ?></div>
              <h3><?= App::e($pkg['title']) ?></h3>
              <p><?= App::e($pkg['short_description']) ?></p>
              <div class="card-footer">
                <span class="badge"><?= App::e($pkg['price_label']) ?></span>
                <a class="btn btn-outline" href="<?= App::e(App::url('/packages')) ?>">View Itinerary</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'destinations' && !empty($destinations)): ?>
      <div class="grid grid-2" style="margin-top:1.75rem;">
        <?php foreach ($destinations as $dest): ?>
          <article class="card">
            <div class="card-body">
              <div class="card-meta"><?= App::e($dest['region']) ?></div>
              <h3><?= App::e($dest['name']) ?></h3>
              <p><?= App::e($dest['short_description']) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'testimonials'): ?>
      <?php if (!empty($testimonials)): ?>
        <div class="grid grid-3" style="margin-top:1.75rem;">
          <?php foreach ($testimonials as $t): ?>
            <blockquote class="card" style="margin:0;">
              <div class="card-body">
                <p>"<?= App::e($t['quote']) ?>"</p>
                <footer class="card-meta" style="margin-top:auto;">
                  <strong><?= App::e($t['guest_name']) ?></strong>
                  <?= !empty($t['guest_location']) ? ' · ' . App::e($t['guest_location']) : '' ?>
                  <?= !empty($t['source_name']) ? ' (' . App::e($t['source_name']) . ')' : '' ?>
                </footer>
              </div>
            </blockquote>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="notice-box">No verified guest testimonials are published yet. Only host-approved guest notes appear here.</div>
      <?php endif; ?>
    <?php elseif ($key === 'gallery' && !empty($albums)): ?>
      <div class="grid grid-3" style="margin-top:1.75rem;">
        <?php foreach ($albums as $al): if (empty($al['items'])) continue;
          $first = $al['items'][0];
          $imgSrc = $first['thumbnail_path'] ?: $first['file_path'];
        ?>
          <article class="card">
            <div class="card-media"><img src="<?= App::e(App::uploadUrl($imgSrc)) ?>" alt="<?= App::e($first['alt_text'] ?: $al['title']) ?>" loading="lazy"></div>
            <div class="card-body">
              <h3><?= App::e($al['title']) ?></h3>
              <p class="card-meta"><?= count($al['items']) ?> photo(s)</p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php elseif ($key === 'faqs' && !empty($faqs)): ?>
      <div style="margin-top:1.5rem;max-width:780px;">
        <?php foreach ($faqs as $idx => $faq): ?>
          <div class="faq-item">
            <button type="button" class="faq-question" aria-expanded="false">
              <span><?= App::e($faq['question']) ?></span><span>+</span>
            </button>
            <div class="faq-answer" hidden><?= nl2br(App::e($faq['answer'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($sec['cta_label']) && !empty($sec['cta_url'])): ?>
      <div style="margin-top:1.75rem;display:flex;gap:.75rem;flex-wrap:wrap;">
        <a class="btn <?= ($sec['theme'] === 'forest' || $sec['theme'] === 'earth') ? 'btn-light' : 'btn-primary' ?>" href="<?= App::e(App::url($sec['cta_url'])) ?>"><?= App::e($sec['cta_label']) ?></a>
        <?php if (!empty($sec['secondary_cta_label']) && !empty($sec['secondary_cta_url'])): ?>
          <a class="btn btn-secondary" href="<?= App::e(App::url($sec['secondary_cta_url'])) ?>"><?= App::e($sec['secondary_cta_label']) ?></a>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php endforeach; ?>
