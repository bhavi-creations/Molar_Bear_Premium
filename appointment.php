<?php
$pageTitle = 'Book an appointment';
include __DIR__ . '/includes/header.php';

$ICON = [
    'pin'   => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg>',
    'clock' => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',
    'phone' => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>',
    'cal'   => '<svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18M9 15l2 2 4-4"/></svg>',
];
?>
<main id="main" class="lx-home lx-page">

<section class="position-relative lx-phero" style="background: #102D39">
  <div class="container-fluid lx-wrap">
    <div class="lx-phero__inner">
      <span class="lx-eyebrow">Appointments open Monday to Saturday</span>
      <h1>Book an appointment</h1>
      <p class="lx-lead">Let us make your dental experience truly comfortable and stress-free. Monday to Saturday, 9 AM to 9 PM.</p>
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
          <span class="lx-eyebrow lx-eyebrow--left">Your visit</span>
          <h2>Request an appointment</h2>
          <form class="lx-form lx-form--2" data-pm-wa="Appointment request from the website" novalidate>
            <div class="lx-field"><label for="aname">Full name *</label><input autocomplete="name" class="form-control" id="aname" name="Name" required type="text" placeholder="Your name"/></div>
            <div class="lx-field"><label for="aphone">Phone number *</label><input autocomplete="tel" class="form-control" id="aphone" name="Phone" required type="tel" inputmode="tel" pattern="[0-9+\s\-]{10,15}" placeholder="+91 98765 43210"/></div>
            <div class="lx-field"><label for="atreat">Treatment</label>
              <select class="form-select form-control" id="atreat" name="Treatment">
                <option value="General check-up">General check-up / not sure</option>
<?php foreach ($TREATMENTS as $group => $items): ?>
                <optgroup label="<?= $group ?>">
<?php foreach ($items as $label => $href): if ($href === 'videogallery.php') continue; ?>
                  <option<?= (($_GET['t'] ?? '') === basename($href, '.php')) ? ' selected' : '' ?>><?= $label ?></option>
<?php endforeach; ?>
                </optgroup>
<?php endforeach; ?>
              </select>
            </div>
            <div class="lx-field"><label for="adoc">Preferred doctor</label>
              <select class="form-select form-control" id="adoc" name="Doctor">
                <option>No preference</option>
                <option>Dr. Maitreyee, MDS (pediatric and laser dentistry)</option>
                <option>Dr. Deep, MDS (implants, root canal, TMJ)</option>
              </select>
            </div>
            <div class="lx-field"><label for="adate">Preferred date *</label><input class="form-control" id="adate" name="Date" required type="date" data-pm-nosunday/></div>
            <div class="lx-field"><label for="atime">Preferred time *</label>
              <select class="form-select form-control" id="atime" name="Time" required>
                <option value="">Choose a time</option>
                <option>Morning (9 AM – 12 PM)</option>
                <option>Afternoon (12 PM – 4 PM)</option>
                <option>Evening (4 PM – 9 PM)</option>
              </select>
            </div>
            <div class="lx-field lx-field--full"><label for="anote">Anything we should know?</label><textarea class="form-control" id="anote" name="Note" rows="3" placeholder="Pain, swelling, a past treatment, or a question for the doctor"></textarea></div>
            <div class="lx-field--full lx-formfoot">
              <button class="mb-btn btn btn-primary" type="submit">Request appointment</button>
              <p class="lx-formnote">Your request opens in WhatsApp, ready to send. The clinic will confirm your slot.</p>
            </div>
          </form>
        </div>
        <div class="x-sent lx-sent" hidden>
          <span class="lx-ico lx-ico--solid lx-ico--lg" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg></span>
          <strong>Thank you</strong>
          <p role="status">Your appointment request is ready in WhatsApp. Send it, and the clinic will confirm your slot.</p>
        </div>
      </div>

      <aside class="lx-infocards" aria-label="Clinic details">
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['clock'] ?></span>
          <div><h3>Clinic hours</h3><p>Monday to Saturday, 9 AM to 9 PM<br/>Sunday closed</p></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['phone'] ?></span>
          <div><h3>Prefer to call?</h3><p><a href="<?= $SITE['phoneHref'] ?>"><?= $SITE['phone'] ?></a><br/><a href="<?= $SITE['whatsapp'] ?>" target="_blank" rel="noopener">Chat on WhatsApp</a></p></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['pin'] ?></span>
          <div><h3>Address</h3><address>Shop No. 4, Chintamani Prestige Building, Opp. Labhde Colony, Near Kattakirr Misal, Cummins College Road, Sridhar Colony, Karve Nagar, Pune, Maharashtra 411052, India</address>
          <a class="lx-link" href="https://www.google.com/maps/search/?api=1&amp;query=Molar+Bear+Dental+Studio+Karve+Nagar+Pune" target="_blank" rel="noopener">Get directions →</a></div>
        </div>
        <div class="lx-info">
          <span class="lx-ico"><?= $ICON['cal'] ?></span>
          <div><h3>Your first visit</h3><p>Evaluation and treatment planning first. You see your options, steps and cost before you decide.</p></div>
        </div>
      </aside>

    </div>
  </div>
</section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
