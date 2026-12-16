<?php
declare(strict_types=1);

$flash = $_SESSION['enquiry_flash'] ?? null;
unset($_SESSION['enquiry_flash']);
$old = $flash['old'] ?? [];
$errs = $flash['errors'] ?? [];
$defaultService = $preselectedService ?? ($old['service_type'] ?? 'Homestay');
$defaultPackage = $preselectedPackage ?? ($old['package_name'] ?? '');
?>
<div id="enquiry" class="enquiry-box">
  <h3>Send a Stay or Experience Enquiry</h3>
  <p class="card-meta">This is an enquiry request, not an instant booking. Your host will confirm availability, pricing, and directions manually.</p>

  <?php if (!empty($flash['message'])): ?>
    <div class="alert <?= ($flash['type'] ?? '') === 'success' ? 'alert-success' : 'alert-error' ?>" role="status">
      <p style="margin:0;"><?= App::e($flash['message']) ?></p>
      <?php if (!empty($flash['whatsapp_url'])): ?>
        <p style="margin:.75rem 0 0;">
          <a class="btn btn-primary" href="<?= App::e($flash['whatsapp_url']) ?>" target="_blank" rel="noopener noreferrer">Continue on WhatsApp</a>
        </p>
      <?php endif; ?>
    </div>
  <?php endif; ?>

  <form method="post" action="<?= App::e(App::url('/enquiry-submit')) ?>" novalidate>
    <?= Security::csrfField() ?>
    <input type="hidden" name="return_to" value="<?= App::e($currentPath ?? '/contact') ?>">
    <input type="hidden" name="source_page" value="<?= App::e($currentPath ?? '/contact') ?>">
    <div class="hp-field" aria-hidden="true">
      <label for="website_url">Leave blank</label>
      <input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
    </div>

    <div class="form-grid">
      <div class="form-field">
        <label for="enq-name">Full Name *</label>
        <input type="text" id="enq-name" name="name" required value="<?= App::e($old['name'] ?? '') ?>">
        <?php if (!empty($errs['name'])): ?><span class="field-error"><?= App::e($errs['name']) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="enq-phone">Phone / WhatsApp Number *</label>
        <input type="tel" id="enq-phone" name="phone" required placeholder="+91 98XXXXXXXX" value="<?= App::e($old['phone'] ?? '') ?>">
        <?php if (!empty($errs['phone'])): ?><span class="field-error"><?= App::e($errs['phone']) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="enq-email">Email (Optional)</label>
        <input type="email" id="enq-email" name="email" value="<?= App::e($old['email'] ?? '') ?>">
        <?php if (!empty($errs['email'])): ?><span class="field-error"><?= App::e($errs['email']) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="enq-service">Enquiry For *</label>
        <select id="enq-service" name="service_type">
          <?php
          $services = ['Homestay', 'Work-from-Hills Café', 'Camping (Subject to Verification)', 'Local Experiences', 'Stay Package', 'Travel Planning / General'];
          foreach ($services as $srv):
          ?>
            <option value="<?= App::e($srv) ?>"<?= $defaultService === $srv ? ' selected' : '' ?>><?= App::e($srv) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-field">
        <label for="enq-check-in">Preferred Check-in Date</label>
        <input type="date" id="enq-check-in" name="check_in" min="<?= date('Y-m-d') ?>" value="<?= App::e($old['check_in'] ?? '') ?>">
        <?php if (!empty($errs['check_in'])): ?><span class="field-error"><?= App::e($errs['check_in']) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="enq-check-out">Preferred Check-out Date</label>
        <input type="date" id="enq-check-out" name="check_out" min="<?= date('Y-m-d') ?>" value="<?= App::e($old['check_out'] ?? '') ?>">
        <?php if (!empty($errs['check_out'])): ?><span class="field-error"><?= App::e($errs['check_out']) ?></span><?php endif; ?>
      </div>

      <div class="form-field">
        <label for="enq-adults">Adults</label>
        <input type="number" id="enq-adults" name="adults" min="1" max="30" value="<?= App::e((string) ($old['adults'] ?? '2')) ?>">
      </div>

      <div class="form-field">
        <label for="enq-children">Children</label>
        <input type="number" id="enq-children" name="children" min="0" max="20" value="<?= App::e((string) ($old['children'] ?? '0')) ?>">
      </div>

      <?php if ($defaultPackage !== ''): ?>
        <div class="form-field full">
          <label for="enq-package">Selected Package / Item</label>
          <input type="text" id="enq-package" name="package_name" value="<?= App::e($defaultPackage) ?>">
        </div>
      <?php endif; ?>

      <div class="form-field full">
        <label for="enq-message">Message / Questions / Origin City *</label>
        <textarea id="enq-message" name="message" rows="4" required placeholder="Share your preferred dates, room/experience questions, or where you are travelling from..."><?= App::e($old['message'] ?? '') ?></textarea>
        <?php if (!empty($errs['message'])): ?><span class="field-error"><?= App::e($errs['message']) ?></span><?php endif; ?>
      </div>

      <div class="form-field full">
        <label style="font-weight:400;display:flex;gap:.5rem;align-items:flex-start;">
          <input type="checkbox" name="consent" value="1"<?= !empty($old['consent']) ? ' checked' : '' ?> required>
          <span>I agree to UCHIYAT storing these details solely to respond to my enquiry, as described in the <a href="<?= App::e(App::url('/privacy-policy')) ?>">Privacy Policy</a>.</span>
        </label>
        <?php if (!empty($errs['consent'])): ?><span class="field-error"><?= App::e($errs['consent']) ?></span><?php endif; ?>
      </div>

      <div class="form-field full">
        <button type="submit" class="btn btn-primary">Send Enquiry</button>
      </div>
    </div>
  </form>
</div>
