document.addEventListener('DOMContentLoaded', function () {
  // Mobile Navigation Toggle
  const navToggle = document.querySelector('.nav-toggle');
  const siteNav = document.getElementById('site-nav');
  if (navToggle && siteNav) {
    navToggle.addEventListener('click', function () {
      const expanded = navToggle.getAttribute('aria-expanded') === 'true';
      navToggle.setAttribute('aria-expanded', String(!expanded));
      siteNav.classList.toggle('open');
    });
  }

  // FAQ Accordion
  document.querySelectorAll('.faq-question').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const expanded = btn.getAttribute('aria-expanded') === 'true';
      btn.setAttribute('aria-expanded', String(!expanded));
      const ans = btn.nextElementSibling;
      if (ans) {
        ans.hidden = expanded;
      }
    });
  });

  // Enquiry Form Date Validation Hint
  const checkIn = document.getElementById('enq-check-in');
  const checkOut = document.getElementById('enq-check-out');
  if (checkIn && checkOut) {
    checkIn.addEventListener('change', function () {
      if (checkIn.value) {
        checkOut.min = checkIn.value;
      }
    });
  }
});
