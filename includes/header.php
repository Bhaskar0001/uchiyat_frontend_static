<?php
declare(strict_types=1);

$brand = $settings['brand_name'] ?? 'UCHIYAT';
$waNumber = preg_replace('/\D+/', '', $settings['whatsapp_number'] ?? '917906681573') ?: '917906681573';
$phoneDisplay = $settings['phone_display'] ?? '+91 7906681573';
$forestColor = $settings['color_forest'] ?? '#1F3A2E';
$creamColor = $settings['color_cream'] ?? '#F7F3EB';
$earthColor = $settings['color_earth'] ?? '#7A5438';
$charcoalColor = $settings['color_charcoal'] ?? '#222624';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= App::e($seoMeta['title']) ?></title>
  <meta name="description" content="<?= App::e($seoMeta['description']) ?>">
  <meta name="robots" content="<?= App::e($seoMeta['robots']) ?>">
  <link rel="canonical" href="<?= App::e($seoMeta['canonical']) ?>">
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= App::e($seoMeta['og_title']) ?>">
  <meta property="og:description" content="<?= App::e($seoMeta['og_description']) ?>">
  <meta property="og:url" content="<?= App::e($seoMeta['canonical']) ?>">
  <?php if (!empty($seoMeta['og_image'])): ?>
    <meta property="og:image" content="<?= App::e($seoMeta['og_image']) ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= App::e(App::asset('css/style.css')) ?>">
  <style>
    :root {
      --color-forest: <?= App::e($forestColor) ?>;
      --color-cream: <?= App::e($creamColor) ?>;
      --color-earth: <?= App::e($earthColor) ?>;
      --color-charcoal: <?= App::e($charcoalColor) ?>;
    }
  </style>
  <?php foreach ($jsonLd as $schema): ?>
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
  <?php endforeach; ?>
</head>
<body>
<a class="skip-link" href="#main-content">Skip to main content</a>

<?php if (($settings['announcement_enabled'] ?? '1') === '1' && !empty($settings['announcement_text'])): ?>
  <div class="announcement-bar">
    <div class="container"><?= App::e($settings['announcement_text']) ?></div>
  </div>
<?php endif; ?>

<header class="site-header">
  <div class="container header-inner">
    <a class="brand-logo" href="<?= App::e(App::url('/')) ?>">
      <?php if (!empty($settings['logo_path'])): ?>
        <img src="<?= App::e(App::uploadUrl($settings['logo_path'])) ?>" alt="<?= App::e($brand) ?> logo" width="120" height="40">
      <?php else: ?>
        <span><?= App::e($brand) ?></span>
      <?php endif; ?>
    </a>

    <button type="button" class="nav-toggle" aria-expanded="false" aria-controls="site-nav" aria-label="Toggle navigation menu">
      Menu
    </button>

    <nav id="site-nav" class="site-nav" aria-label="Primary navigation">
      <ul>
        <?php foreach ($navTree as $item):
          $href = !empty($item['is_external']) ? $item['url'] : App::url($item['url']);
          $isCurrent = $currentPath === $item['url'];
          $targetAttr = !empty($item['open_new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
        ?>
          <li>
            <a href="<?= App::e($href) ?>"<?= $isCurrent ? ' aria-current="page"' : '' ?><?= $targetAttr ?>>
              <?= App::e($item['label']) ?>
            </a>
            <?php if (!empty($item['children'])): ?>
              <ul class="sub-menu">
                <?php foreach ($item['children'] as $child):
                  $cHref = !empty($child['is_external']) ? $child['url'] : App::url($child['url']);
                  $cTarget = !empty($child['open_new_tab']) ? ' target="_blank" rel="noopener noreferrer"' : '';
                ?>
                  <li><a href="<?= App::e($cHref) ?>"<?= $cTarget ?>><?= App::e($child['label']) ?></a></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>

    <div class="header-cta">
      <a class="btn btn-primary" href="<?= App::e(App::url('/contact#enquiry')) ?>">Enquire Now</a>
    </div>
  </div>
</header>

<main id="main-content">
