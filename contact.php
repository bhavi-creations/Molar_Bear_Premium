<?php
$pageTitle = 'Contact';
include __DIR__ . '/includes/header.php';

$ICON = [
    'pin'   => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>',
    'clock' => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
    'mail'  => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>',
    'phone' => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>',
];
?>
<main id="main" class="lx-home lx-page">

<section class="position-relative lx-phero" style="background: #102D39">
  <div class="container-fluid lx-wrap">
    <div class="lx-phero__inner">
      <span class="lx-eyebrow">Contact</span>
      <h1>Contact us today</h1>
      <p class="lx-lead">Call, message or write. We will find a time that suits you. Our specialists offer personalized treatment plans for everything from routine check-ups to specialized procedures, so you can enjoy long-term oral wellness and a confident smile.</p>
      <div class="lx-actions">
        <a class="mb-btn btn btn-primary" href="tel:+919665235716">Call +91 96652 35716</a>
        <a class="mb-btn btn btn-outline-secondary" href="<?= $SITE['whatsapp'] ?>" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>
  </div>
</section>

<section class="position-relative lx-formsec">
  <div class="container-fluid lx-wrap">
    <div class="lx-formgrid">

      <div class="lx-formcard">
        <div class="x-writing">
          <span class="lx-eyebrow lx-eyebrow--left">Write to us</span>
          <h2>Send a message</h2>
          <form class="lx-form" data-pm-wa="New message from the website" novalidate>
            <div class="lx-field"><label for="cname">Name</label><input autocomplete="name" class="form-control" id="cname" name="Name" required type="text" placeholder="Your name"/></div>
            <div class="lx-field"><label for="cmail">Email address</label><input autocomplete="email" class="form-control" id="cmail" name="Email" required type="email" placeholder="you@example.com"/></div>
            <div class="lx-field"><label for="cmsg">Message</label><textarea class="form-control" id="cmsg" name="Message" required rows="5" placeholder="How can we help?"></textarea></div>
            <button class="mb-btn btn btn-primary" type="submit">Send message</button>
            <p class="lx-formnote">Your message opens in WhatsApp, ready to send to the clinic.</p>
          </form>
        </div>
        <div class="x-sent lx-sent" hidden>
          <span class="lx-ico lx-ico--solid lx-ico--lg" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>
          <strong>Thank you</strong>
          <p role="status">Your message has been sent.</p>
        </div>
      </div>

      <aside class="lx-infocards" aria-label="Clinic details">
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['pin'] ?></span>
          <div><h3>Address</h3><address>Shop No. 4, Chintamani Prestige Building, Opp. Labhde Colony, Near Kattakirr Misal, Cummins College Road, Sridhar Colony, Karve Nagar, Pune, Maharashtra 411052, India</address>
          <a class="lx-link" href="https://www.google.com/maps/search/?api=1&amp;query=Molar+Bear+Dental+Studio+Karve+Nagar+Pune" target="_blank" rel="noopener">Get directions →</a></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['clock'] ?></span>
          <div><h3>Hours</h3><p>Monday to Saturday, 9 AM to 9 PM<br/>Sunday closed</p></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['phone'] ?></span>
          <div><h3>Phone</h3><p><a href="<?= $SITE['phoneHref'] ?>"><?= $SITE['phone'] ?></a></p></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['mail'] ?></span>
          <div><h3>Email</h3><p><a href="mailto:molarbeardentalstudio@gmail.com">molarbeardentalstudio@gmail.com</a></p></div>
        </div>
      </aside>

    </div>
  </div>
</section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
