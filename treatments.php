<?php
$pageTitle = 'Treatments';
include __DIR__ . '/includes/header.php';

/* Short description + image for every treatment page (taken from each page's own intro).
   The groups and order come from $TREATMENTS in includes/header.php. */
$TREATMENT_INFO = [
    'implants.php'            => ['images/implant-s.webp', 'A permanent, natural-looking replacement for missing teeth, built to restore chewing, speech and confidence.'],
    'fullmouth.php'           => ['images/full-s.webp',    'One customized plan for missing teeth, worn teeth, bite problems and complex dental concerns.'],
    'crowns.php'              => ['images/crown-s.webp',   'Natural-looking restorations for damaged or missing teeth, made to improve your bite and your smile.'],
    'dentures.php'            => ['images/denture-s.webp', 'Comfortable, natural-looking dentures, custom-made so you can eat, speak and smile with ease.'],
    'rootcanal.php'           => ['images/canal-s.webp',   'Save your natural tooth, clear the infection and relieve the pain with a safe, effective procedure.'],
    'tmj.php'                 => ['images/tmj-s.webp',     'Personalized care for jaw pain, clicking, headaches and TMJ disorders, aimed at the cause and not only the symptom.'],
    'wisdomtooth.php'         => ['images/wisdom-s.webp',  'Safe, effective removal that relieves pain and prevents complications.'],
    'gumtreatment.php'        => ['images/gum-s.webp',     'Prevent, manage and treat gum disease, because healthy gums hold everything else in place.'],
    'aligners.php'            => ['images/align-s.webp',   'Clear, removable aligners that straighten teeth discreetly and comfortably.'],
    'whitening.php'           => ['images/white-s.webp',   'Lift stains and discoloration with whitening that is supervised, tailored and safe for your enamel.'],
    'bonding.php'             => ['images/bond-s.webp',    'Repair chips, close small gaps and cover stains, often in a single visit.'],
    'fillings.php'            => ['images/fill-s.webp',    'A simple treatment that repairs decay or minor damage before it becomes something bigger.'],
    'pediatric.php'           => ['images/kid-s.webp',     'Gentle, specialist care from infancy through adolescence, so good dental habits begin early.'],
    'laser.php'               => ['images/laser-s.webp',   'Soft tissue laser care and photobiomodulation for tongue tie, healing, nerve recovery support and TMJ discomfort.'],
    'implantconsultation.php' => ['images/implant-s.webp', 'Replace missing teeth with fixed, natural-looking teeth. Implant evaluation and treatment planning by Dr. Deep, MDS.'],
];
$tooth = '<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="currentColor"><path d="M12 5.5C10.6 4.3 9 3.7 7.3 3.7 4.4 3.7 3 6 3 8.6c0 2.7 1 4.3 1.7 6.6.6 2.1.9 5.1 2.6 5.1 1.6 0 1.7-2.4 2.3-4.2.4-1.2 1.1-1.7 2.4-1.7s2 .5 2.4 1.7c.6 1.8.7 4.2 2.3 4.2 1.7 0 2-3 2.6-5.1.7-2.3 1.7-3.9 1.7-6.6 0-2.6-1.4-4.9-4.3-4.9-1.7 0-3.3.6-4.7 1.8z"/></svg>';
?>
<main id="main" class="lx-home lx-page">

<section class="position-relative lx-phero" style="background: #102D39">
  <div class="container-fluid lx-wrap">
    <div class="lx-phero__inner">
      <span class="lx-eyebrow">Treatments</span>
      <h1>Comprehensive care for perfect smiles</h1>
      <p class="lx-lead">Dental implants, root canals, kids dentistry, jaw pain treatment and smile makeovers, planned around you in Karve Nagar, Pune.</p>
      <div class="lx-actions">
        <a class="mb-btn btn btn-primary" href="appointment.php">Book an appointment</a>
        <a class="mb-btn btn btn-outline-secondary" href="<?= $SITE['phoneHref'] ?>">Call <?= $SITE['phone'] ?></a>
      </div>
    </div>
  </div>
</section>

<?php foreach ($TREATMENTS as $group => $items):
    $cards = array_filter($items, function ($href) use ($TREATMENT_INFO) { return isset($TREATMENT_INFO[$href]); });
    if (!$cards) continue; ?>
<section class="position-relative lx-treat" id="<?= strtolower(str_replace(' ', '-', $group)) ?>">
  <div class="container-fluid lx-wrap">
    <div class="lx-head">
      <span class="lx-eyebrow">Treatments</span>
      <h2><?= $group ?></h2>
      <span class="lx-orn" aria-hidden="true"></span>
    </div>
    <div class="lx-cards lx-cards--4">
<?php foreach ($cards as $label => $href): [$img, $desc] = $TREATMENT_INFO[$href]; ?>
      <a class="mb-tile lx-tcard" href="<?= $href ?>">
        <span class="lx-tcard__media"><img alt="" loading="lazy" src="<?= $img ?>"/></span>
        <span class="lx-tcard__badge"><?= $tooth ?></span>
        <span class="lx-tcard__title"><?= $label ?></span>
        <span class="lx-tcard__text"><?= $desc ?></span>
        <span class="lx-tcard__btn">Learn more <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg></span>
      </a>
<?php endforeach; ?>
    </div>
  </div>
</section>
<?php endforeach; ?>

</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
