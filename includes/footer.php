<?php
/*
 * Molar Bear Dental Studio – shared footer
 * ------------------------------------------------
 * Edit ONCE here and every page updates.
 * Usage at the very bottom of each page, right after </main>:
 *   <?php include __DIR__ . '/includes/footer.php'; ?>
 * ($SITE comes from includes/header.php)
 */

$FOOTER = [
    'email'   => 'molarbeardentalstudio@gmail.com',
    'address' => 'Shop No. 4, Chintamani Prestige Building, Opp. Labhde Colony, Near Kattakirr Misal, Cummins College Road, Sridhar Colony, Karve Nagar, Pune, Maharashtra 411052, India',
    'maps'    => 'https://www.google.com/maps/search/?api=1&query=Molar+Bear+Dental+Studio+Karve+Nagar+Pune',
];

$FOOTER_STUDIO = [
    'Home'             => 'index.php',
    'About us'         => 'about.php',
    'Our doctors'      => 'team.php',
    'Treatments'       => 'treatments.php',
    'Reviews'          => 'reviews.php',
    'Before and after' => 'beforeafter.php',
    'Video gallery'    => 'videogallery.php',
    'Blog'             => 'blog.php',
    'Contact'          => 'contact.php',
];

$FOOTER_TREATMENTS = [
    'Dental implants'           => 'implants.php',
    'Root canal treatment'      => 'rootcanal.php',
    'Invisible aligners'        => 'aligners.php',
    'TMJ and jaw pain'          => 'tmj.php',
    'Pediatric dentistry'       => 'pediatric.php',
    'Laser dentistry'           => 'laser.php',
    'Full mouth rehabilitation' => 'fullmouth.php',
    'Teeth whitening'           => 'whitening.php',
];
?>
<footer class="pm-footer">
  <div class="pm-wrap">

    <div class="lx-cta">
      <span class="lx-cta__icon" aria-hidden="true"><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18M9 15l2 2 4-4"/></svg></span>
      <div class="lx-cta__text">
        <span class="pm-eyebrow">Appointments open Monday to Saturday</span>
        <p class="pm-footer__headline">Your brightest smile starts with one visit.</p>
      </div>
      <div class="lx-cta__actions">
        <a class="pm-btn pm-btn--gold" href="appointment.php">Book an appointment</a>
        <a class="pm-btn pm-btn--ghost" href="<?= $SITE['whatsapp'] ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
      <a class="lx-cta__phone" href="<?= $SITE['phoneHref'] ?>">
        <span class="lx-ico" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></span>
        <span><strong><?= $SITE['phone'] ?></strong><small><?= $SITE['hours'] ?></small></span>
      </a>
    </div>

    <div class="pm-footer__grid">
      <div class="pm-footer__brand">
        <img src="images/logo-light.webp" alt="Molar Bear Dental Studio" width="190" height="62" loading="lazy"/>
        <p>Precision dentistry and personalized care for families in Karve Nagar, Pune.</p>
        <span class="lx-orn lx-orn--left" aria-hidden="true"></span>
        <div class="pm-footer__rating"><span class="pm-stars" aria-hidden="true">★★★★★</span><span>5.0 on Google · 120+ reviews</span></div>
      </div>

      <nav class="pm-footer__col" aria-label="Quick links">
        <span class="lx-colhead"><span class="lx-ico" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg></span>Quick links</span>
        <ul>
<?php foreach ($FOOTER_STUDIO as $label => $href): ?>
          <li><a href="<?= $href ?>"><?= $label ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>

      <nav class="pm-footer__col" aria-label="Treatments">
        <span class="lx-colhead"><span class="lx-ico" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5.5C10.6 4.3 9 3.7 7.3 3.7 4.4 3.7 3 6 3 8.6c0 2.7 1 4.3 1.7 6.6.6 2.1.9 5.1 2.6 5.1 1.6 0 1.7-2.4 2.3-4.2.4-1.2 1.1-1.7 2.4-1.7s2 .5 2.4 1.7c.6 1.8.7 4.2 2.3 4.2 1.7 0 2-3 2.6-5.1.7-2.3 1.7-3.9 1.7-6.6 0-2.6-1.4-4.9-4.3-4.9-1.7 0-3.3.6-4.7 1.8z"/></svg></span>Treatments</span>
        <ul class="lx-tooth-list">
<?php foreach ($FOOTER_TREATMENTS as $label => $href): ?>
          <li><a href="<?= $href ?>"><?= $label ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>

      <div class="pm-footer__col lx-visit">
        <span class="lx-colhead"><span class="lx-ico" aria-hidden="true"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></span>Visit or call</span>
        <address><?= $FOOTER['address'] ?></address>
        <a class="pm-footer__link-strong" href="<?= $SITE['phoneHref'] ?>"><?= $SITE['phone'] ?></a>
        <a class="pm-footer__email" href="mailto:<?= $FOOTER['email'] ?>"><?= $FOOTER['email'] ?></a>
      </div>
    </div>

    <div class="pm-footer__bottom">
      <span>© <?= date('Y') ?> Molar Bear Dental Studio, Karve Nagar, Pune. All rights reserved.</span>
      <a href="#top" class="pm-totop" data-pm-top>Back to top <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M8 13V3M4 7l4-4 4 4"/></svg></a>
    </div>

  </div>
</footer>

<div class="pm-mobile-actions" aria-label="Quick contact">
  <a href="<?= $SITE['phoneHref'] ?>">Call clinic</a>
  <a href="appointment.php">Book appointment</a>
</div>

<a class="pm-wa" href="<?= $SITE['whatsapp'] ?>" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
  <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.7-.7 2-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.3A11.8 11.8 0 0 0 1.7 17.7L0 24l6.4-1.7A11.8 11.8 0 0 0 23.8 12a11.7 11.7 0 0 0-3.4-8.5z"/></svg>
  <span class="pm-wa__tip">Chat on WhatsApp</span>
</a>

</div>
<script src="assets/site.js?v=11"></script>
<script src="assets/motion.js?v=11"></script>
<script src="assets/bootstrap.bundle.min.js"></script>
</body>
</html>
