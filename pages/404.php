<?php
declare(strict_types=1);
require APP_ROOT . '/includes/page-banner.php';
?>
<section class="section theme-cream">
  <div class="container" style="max-width:680px;text-align:center;padding:3rem 1rem;">
    <h2>We couldn't find that page</h2>
    <p>The link may have moved or been typed incorrectly. Explore our homestay, café, packages, or send an enquiry directly.</p>
    <div style="display:flex;gap:.75rem;justify-content:center;flex-wrap:wrap;margin-top:1.5rem;">
      <a class="btn btn-primary" href="<?= App::e(App::url('/')) ?>">Back to Home</a>
      <a class="btn btn-outline" href="<?= App::e(App::url('/contact')) ?>">Contact &amp; Enquiry</a>
    </div>
  </div>
</section>
