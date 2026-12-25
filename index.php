<?php
$pageTitle = 'Home';
include __DIR__ . '/includes/header.php';

$tooth = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5.5C10.6 4.3 9 3.7 7.3 3.7 4.4 3.7 3 6 3 8.6c0 2.7 1 4.3 1.7 6.6.6 2.1.9 5.1 2.6 5.1 1.6 0 1.7-2.4 2.3-4.2.4-1.2 1.1-1.7 2.4-1.7s2 .5 2.4 1.7c.6 1.8.7 4.2 2.3 4.2 1.7 0 2-3 2.6-5.1.7-2.3 1.7-3.9 1.7-6.6 0-2.6-1.4-4.9-4.3-4.9-1.7 0-3.3.6-4.7 1.8z"/></svg>';
$check = '<svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5 9-10"/></svg>';

$FEATURED = [
    ['Dental implants',      'implants.php',  'images/implant-s.webp', 'A permanent, natural-looking replacement for missing teeth.'],
    ['Invisible aligners',   'aligners.php',  'images/align-s.webp',   'Clear, removable aligners that straighten teeth discreetly.'],
    ['Root canal treatment', 'rootcanal.php', 'images/canal-s.webp',   'Relieves pain and saves your natural tooth.'],
    ['TMJ and jaw pain',     'tmj.php',       'images/tmj-s.webp',     'Care for jaw pain, clicking and bite problems.'],
    ['Laser dentistry',      'laser.php',     'images/laser-s.webp',   'Precise, minimally invasive and comfortable.'],
    ['Pediatric dentistry',  'pediatric.php', 'images/kid-s.webp',     'Gentle care and positive first visits.'],
];
$MORE = [
    'Full mouth rehabilitation' => 'fullmouth.php', 'Crowns and bridges' => 'crowns.php', 'Teeth whitening' => 'whitening.php',
    'Wisdom tooth extraction' => 'wisdomtooth.php', 'Dental fillings' => 'fillings.php', 'Dental bonding' => 'bonding.php',
    'Gum treatment' => 'gumtreatment.php', 'Dentures' => 'dentures.php',
];
$DOCTORS = [
    [
        'name' => 'Dr. Maitreyee, MDS', 'img' => 'images/maitreyee.webp', 'pos' => '50% 20%',
        'role' => 'Pediatric dentistry and laser dentistry',
        'text' => 'Pediatric and laser dentistry, with a special interest in tongue tie.',
        'skills' => ['Pediatric dentistry', 'Infant oral health', 'Tongue tie diagnosis and treatment', 'Laser dentistry'],
    ],
    [
        'name' => 'Dr. Deep, MDS', 'img' => 'images/deep.webp', 'pos' => '50% 0',
        'role' => 'Conservative dentistry, endodontics and full mouth rehabilitation',
        'text' => 'Endodontics and full mouth rehabilitation, with a focus on implants and TMJ.',
        'skills' => ['Dental implants', 'Full mouth rehabilitation', 'TMJ disorder management', 'Root canal treatment'],
    ],
];
$MARQUEE = [
    'Dental implants' => 'implants.php', 'Invisible aligners' => 'aligners.php', 'Root canal treatment' => 'rootcanal.php',
    'Teeth whitening' => 'whitening.php', 'Laser dentistry' => 'laser.php', 'Pediatric dentistry' => 'pediatric.php',
    'TMJ and jaw pain' => 'tmj.php', 'Full mouth rehabilitation' => 'fullmouth.php', 'Crowns and bridges' => 'crowns.php',
];
?>
<main id="main" class="lx-home">

<!-- ================= HERO ================= -->
<section class="position-relative lx-hero" style="background: #102D39">
  <div class="container-fluid lx-wrap lx-hero__grid">
    <div class="lx-hero__copy">
      <span class="lx-eyebrow lx-eyebrow--left">Karve Nagar, Pune</span>
      <h1>Precision dentistry.<br/><em class="lx-script">Personalized care.</em></h1>
      <p class="lx-lead">Dental implants, root canals, kids dentistry, jaw pain treatment and smile makeovers, planned around you in Karve Nagar, Pune.</p>
      <ul class="lx-feats">
        <li><span class="lx-ico"><?= $tooth ?></span>Dental implants</li>
        <li><span class="lx-ico"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg></span>Root canals</li>
        <li><span class="lx-ico"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M5 21a7 7 0 0 1 14 0"/></svg></span>Kids dentistry</li>
      </ul>
      <div class="lx-actions">
        <a class="mb-btn btn btn-primary" href="appointment.php">Book an appointment</a>
        <a class="mb-btn btn btn-outline-secondary" href="https://wa.me/919665235716?text=Hello%20Molar%20Bear%20Dental%20Studio,%20I%20want%20to%20book%20an%20appointment.">WhatsApp us</a>
      </div>
    </div>
    <div class="lx-hero__art">
      <img alt="Porcelain molar" class="mb-float img-fluid" src="images/hero.webp"/>
      <div class="lx-badge lx-badge--a">
        <span class="lx-ico lx-ico--solid"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="m12 2 3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/></svg></span>
        <span><strong>5.0 on Google</strong><small>120+ reviews</small><i class="lx-stars" aria-hidden="true">★★★★★</i></span>
      </div>
      <div class="lx-badge lx-badge--b">
        <span class="lx-ico lx-ico--solid"><?= $tooth ?></span>
        <span><strong>10+ years</strong><small>of experience</small></span>
      </div>
    </div>
  </div>
  <div class="container-fluid lx-wrap">
    <dl class="lx-stats">
      <div><span class="lx-stats__ico"><svg aria-hidden="true" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"><path d="m12 2 3 6.5 7 .8-5.2 4.8 1.4 7L12 17.6 5.8 21l1.4-7L2 9.3l7-.8z"/></svg></span><dd>5.0</dd><dt>on Google, 120+ reviews</dt></div>
      <div><span class="lx-stats__ico"><svg aria-hidden="true" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16.5 14.5a5 5 0 0 1 5 5"/></svg></span><dd>9,840+</dd><dt>happy patients</dt></div>
      <div><span class="lx-stats__ico"><svg aria-hidden="true" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="9" r="6"/><path d="m8.5 14 -1.5 8 5-3 5 3-1.5-8"/></svg></span><dd>10+</dd><dt>years of experience</dt></div>
      <div><span class="lx-stats__ico"><?= str_replace('width="22" height="22"', 'width="34" height="34"', $tooth) ?></span><dd>4+</dd><dt>doctors on the team</dt></div>
    </dl>
  </div>
</section>

<!-- ================= MARQUEE ================= -->
<section class="pm-marquee" aria-label="Our treatments">
<div class="pm-marquee__track">
<?php for ($copy = 0; $copy < 2; $copy++): ?>
<div class="pm-marquee__group"<?= $copy ? ' aria-hidden="true"' : '' ?>>
<?php foreach ($MARQUEE as $label => $href): ?><a href="<?= $href ?>"<?= $copy ? ' tabindex="-1"' : '' ?>><?= $label ?></a><?php endforeach; ?>
</div>
<?php endfor; ?>
</div>
</section>

<!-- ================= ABOUT ================= -->
<section class="position-relative lx-about">
  <div class="container-fluid lx-wrap">
    <div class="lx-head">
      <span class="lx-eyebrow">About us</span>
      <span class="lx-ico lx-ico--lg"><?= $tooth ?></span>
    </div>
    <p class="lx-statement">Advanced dental technology and <span class="lx-goldtext">personalized patient care</span>, for comfortable, effective treatment across Karve Nagar.</p>
    <ul class="lx-center" style="list-style: none; margin: 0 0 32px; padding: 0; display: flex; flex-wrap: wrap; justify-content: center; gap: 12px">
      <li style="padding: 10px 22px; border: 1px solid rgba(140, 203, 234, 0.45); border-radius: 999px; font-weight: 500">Advanced laser dentistry</li>
      <li style="padding: 10px 22px; border: 1px solid rgba(140, 203, 234, 0.45); border-radius: 999px; font-weight: 500">Pain-free dental care</li>
      <li style="padding: 10px 22px; border: 1px solid rgba(140, 203, 234, 0.45); border-radius: 999px; font-weight: 500">Child-friendly dentistry</li>
    </ul>
    <div class="lx-center"><a class="mb-btn btn btn-outline-secondary" href="about.php">About us</a></div>
  </div>
</section>

<!-- ================= TREATMENTS ================= -->
<section class="position-relative lx-treat">
  <div class="container-fluid lx-wrap">
    <div class="lx-head">
      <span class="lx-eyebrow">Treatments</span>
      <h2>Comprehensive care <em class="lx-script">for perfect smiles</em></h2>
      <span class="lx-orn" aria-hidden="true"></span>
    </div>
    <div class="lx-cards">
<?php foreach ($FEATURED as [$title, $href, $img, $desc]): ?>
      <a class="mb-tile lx-tcard" href="<?= $href ?>">
        <span class="lx-tcard__media"><img alt="" loading="lazy" src="<?= $img ?>"/></span>
        <span class="lx-tcard__badge"><?= $tooth ?></span>
        <span class="lx-tcard__title"><?= $title ?></span>
        <span class="lx-tcard__text"><?= $desc ?></span>
        <span class="lx-tcard__btn">Learn more <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg></span>
      </a>
<?php endforeach; ?>
    </div>
    <div class="lx-chips">
<?php foreach ($MORE as $label => $href): ?>
      <a href="<?= $href ?>"><?= $tooth ?><?= $label ?></a>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= IMPLANT OFFER ================= -->
<section class="position-relative lx-offer" style="background: #102D39">
  <div class="container-fluid lx-wrap lx-split">
    <div class="lx-offer__art"><img alt="Dental implant, abutment and crown" class="mb-float img-fluid" src="images/implant.webp"/></div>
    <div class="lx-offer__copy">
      <span class="lx-eyebrow lx-eyebrow--left">Signature care</span>
      <p class="lx-offer__from">Dental implants from</p>
      <p class="lx-price pm-shimmer">₹24,500*</p>
      <p class="lx-lead">Evaluation and treatment planning by Dr. Deep, MDS. You see your options, steps and cost before you decide.</p>
      <div class="lx-actions"><a class="mb-btn btn btn-primary" href="implantconsultation.php">Explore implant options</a></div>
      <p class="lx-note">*Final cost depends on your clinical needs.</p>
    </div>
  </div>
</section>

<!-- ================= DOCTORS ================= -->
<section class="position-relative lx-docs">
  <div class="container-fluid lx-wrap">
    <div class="lx-head">
      <span class="lx-eyebrow">Our doctors</span>
      <h2>Two specialists, <em class="lx-script">from first tooth to full mouth</em></h2>
      <span class="lx-orn" aria-hidden="true"></span>
    </div>
    <div class="lx-doclist">
<?php foreach ($DOCTORS as $doc): ?>
      <article class="mb-tile lx-doc">
        <span class="lx-doc__photo"><img alt="<?= $doc['name'] ?>" loading="lazy" src="<?= $doc['img'] ?>" style="object-position: <?= $doc['pos'] ?>"/></span>
        <div class="lx-doc__body">
          <span class="lx-ico"><?= $tooth ?></span>
          <h3><?= $doc['name'] ?></h3>
          <p class="lx-doc__role"><?= $doc['role'] ?></p>
          <p class="lx-doc__text"><?= $doc['text'] ?></p>
          <ul>
<?php foreach ($doc['skills'] as $s): ?>
            <li><span><?= $check ?></span><?= $s ?></li>
<?php endforeach; ?>
          </ul>
          <a class="mb-btn btn btn-outline-secondary lx-btn-sm" href="team.php">Meet the doctors</a>
        </div>
      </article>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ================= REVIEW ================= -->
<section class="position-relative lx-review">
  <div class="container-fluid lx-wrap">
    <div class="lx-head">
      <span class="lx-ico lx-ico--lg"><?= $tooth ?></span>
      <span class="lx-eyebrow">Google review</span>
    </div>
    <figure class="lx-quote">
      <blockquote>“… very happy with the care and patience shown with my dental checkup and treatment.”</blockquote>
      <figcaption><span class="lx-avatar" aria-hidden="true">VK</span><span>Vishal Khapre<small>Google review</small></span><span class="lx-verified" aria-hidden="true"><?= $check ?></span></figcaption>
    </figure>
    <div class="lx-center"><a class="mb-btn btn btn-primary" href="reviews.php">Read all reviews</a></div>
  </div>
</section>

<!-- ================= CONTACT CTA ================= -->
<section class="position-relative lx-reach" style="background: #102D39">
  <div class="container-fluid lx-wrap lx-split">
    <div class="lx-reach__copy">
      <h2>Reach out for your <em class="lx-script">brightest smile</em></h2>
      <p class="lx-lead">Let us make your dental experience truly comfortable and stress-free. Monday to Saturday, 9 AM to 9 PM.</p>
      <div class="lx-actions">
        <a class="mb-btn btn btn-primary" href="tel:+919665235716">Call +91 96652 35716</a>
        <a class="mb-btn btn btn-outline-secondary" href="appointment.php">Book an appointment</a>
      </div>
    </div>
    <div class="lx-reach__art"><img alt="" class="img-fluid" loading="lazy" src="images/hero-s.webp"/></div>
  </div>
</section>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
