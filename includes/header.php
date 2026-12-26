<?php
/*
 * Molar Bear Dental Studio – shared header
 * ------------------------------------------------
 * Edit ONCE here and every page updates.
 * Usage at the very top of each page:
 *   <?php $pageTitle = 'About us'; include __DIR__ . '/includes/header.php'; ?>
 */

$SITE = [
    'name'      => 'Molar Bear Dental Studio',
    'phone'     => '+91 96652 35716',
    'phoneHref' => 'tel:+919665235716',
    'whatsapp'  => 'https://wa.me/919665235716?text=Hello%20Molar%20Bear%20Dental%20Studio,%20I%20want%20to%20book%20an%20appointment.',
    'hours'     => 'Mon – Sat · 9 AM – 9 PM',
    'area'      => 'Karve Nagar, Pune',
    'facebook'  => 'https://www.facebook.com/',
    'instagram' => 'https://www.instagram.com/',
    'youtube'   => 'https://www.youtube.com/',
    'twitter'   => 'https://x.com/',
];

// Main navigation. 'menu' => true opens the Treatments mega menu.
$NAV = [
    ['label' => 'Home',          'href' => './'],
    ['label' => 'About',        'href' => 'about'],
    ['label' => 'Our doctors',   'href' => 'our-doctors'],
    ['label' => 'Treatments',    'menu' => true],
    ['label' => 'Reviews',       'href' => 'reviews'],
    ['label' => 'Smile gallery', 'href' => 'smile-gallery'],
    ['label' => 'Blog',          'href' => 'blog'],
    ['label' => 'Contact',       'href' => 'contact'],
];

$TREATMENTS = [
    'Restore' => [
        'Dental implants'           => 'treatments/dental-implants',
        'Full mouth rehabilitation' => 'treatments/full-mouth-rehabilitation',
        'Crowns and bridges'        => 'crowns.php',
        'Dentures'                  => 'dentures.php',
    ],
    'Relieve' => [
        'Root canal treatment'    => 'treatments/root-canal-treatment',
        'TMJ and jaw pain'        => 'treatments/tmj-jaw-pain',
        'Wisdom tooth extraction' => 'wisdomtooth.php',
        'Gum treatment'           => 'gumtreatment.php',
    ],
    'Refine' => [
        'Invisible aligners' => 'treatments/invisible-aligners',
        'Teeth whitening'    => 'treatments/teeth-whitening',
        'Dental bonding'     => 'bonding.php',
        'Dental fillings'    => 'fillings.php',
    ],
    'Specialist care' => [
        'Pediatric dentistry'  => 'treatments/pediatric-dentistry',
        'Laser dentistry'      => 'treatments/laser-dentistry',
        'Implant consultation' => 'implantconsultation.php',
        'Video gallery'        => 'videogallery.php',
    ],
];

// Current page (for the active link highlight)
$currentPage = strtolower(basename($_SERVER['PHP_SELF'] ?? 'index.php'));
if (in_array($currentPage, ['blogpost.php', 'fullblog.php', 'blogs.php'], true)) {
    $currentPage = 'blog.php';
}
$inTreatments = ($currentPage === 'treatments.php');
foreach ($TREATMENTS as $items) {
    if (in_array($currentPage, $items, true)) {
        $inTreatments = true;
    }
}

if (!function_exists('mb_current')) {
    function mb_current(string $href): string
    {
        global $currentPage;
        $routeToPage = [
            './' => 'index.php',
            'about' => 'about.php',
            'our-doctors' => 'team.php',
            'treatments' => 'treatments.php',
            'reviews' => 'reviews.php',
            'smile-gallery' => 'beforeafter.php',
            'blog' => 'blog.php',
            'contact' => 'contact.php',
            'treatments/dental-implants' => 'implants.php',
            'treatments/root-canal-treatment' => 'rootcanal.php',
            'treatments/invisible-aligners' => 'aligners.php',
            'treatments/tmj-jaw-pain' => 'tmj.php',
            'treatments/pediatric-dentistry' => 'pediatric.php',
            'treatments/laser-dentistry' => 'laser.php',
            'treatments/full-mouth-rehabilitation' => 'fullmouth.php',
            'treatments/teeth-whitening' => 'whitening.php',
        ];
        $target = $routeToPage[$href] ?? $href;
        return $target === $currentPage ? ' aria-current="page"' : '';
    }
}

$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $SITE['name'] : $SITE['name'];

$chevron = '<svg aria-hidden="true" width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M2 4l4 4 4-4"/></svg>';
$arrow   = '<svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8h10M9 4l4 4-4 4"/></svg>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php
$documentRoot = str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'] ?? '', '/'));
$appRoot = str_replace('\\', '/', str_replace('\\', '/', __DIR__));
$appRoot = dirname($appRoot);
$baseHref = '/';
if ($documentRoot !== '' && stripos($appRoot, $documentRoot) === 0) {
    $relativeRoot = substr($appRoot, strlen($documentRoot));
    $baseHref = '/' . trim($relativeRoot, '/') . '/';
    if ($baseHref === '//') {
        $baseHref = '/';
    }
}
?>
<base href="<?= htmlspecialchars($baseHref, ENT_QUOTES, 'UTF-8') ?>">
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1" name="viewport"/>
<title><?= htmlspecialchars($pageTitle) ?></title>
<meta name="theme-color" content="#061d22"/>
<link href="assets/bootstrap.min.css" rel="stylesheet"/>
<style>
body{margin:0;background:#061d22}
a{color:inherit;text-decoration:none}
summary::-webkit-details-marker{display:none}
.mb-tile img{transition:transform .8s cubic-bezier(.2,.7,.2,1)}.mb-tile:hover img{transform:scale(1.06)}
.mb-btn{transition:opacity .2s}.mb-btn:hover{opacity:.82}
.mb-float{animation:mbf 8s ease-in-out infinite}
@keyframes mbf{50%{transform:translateY(-14px)}}
@media (max-width:900px){.mb-span{grid-column:auto!important}}
@media (prefers-reduced-motion:reduce){.mb-float{animation:none}.mb-tile img{transition:none}}
</style>
<link rel="preconnect" href="https://fonts.googleapis.com"/>
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,600;1,700&family=Poppins:wght@400;500;600;700&family=Kaushan+Script&display=swap" rel="stylesheet"/>
<link href="assets/premium.css?v=30" rel="stylesheet"/>
<link href="assets/motion.css?v=30" rel="stylesheet"/>
<link href="assets/luxe.css?v=31" rel="stylesheet"/>
<script>
/* Motion setup: runs before paint. The intro curtain plays once per visit. */
(function (h) {
  h.classList.add('pm-js');
  try { if (sessionStorage.getItem('pmSeen')) h.classList.add('pm-seen'); else sessionStorage.setItem('pmSeen', '1'); }
  catch (e) { h.classList.add('pm-seen'); }
})(document.documentElement);
</script>
</head>
<body class="page-<?= htmlspecialchars(basename($currentPage, '.php')) ?>">
<div style="font-family: Figtree, 'Mukta', system-ui, sans-serif; color: #102D39; background: #102D39; font-size: 18px; line-height: 29px; overflow-x: hidden">

<a class="pm-skip" href="#main">Skip to content</a>

<div class="pm-intro" aria-hidden="true"><div class="pm-intro__inner"><img src="images/logo-light.webp" alt="" width="170" height="55"/><span class="pm-intro__bar"></span></div></div>

<div class="pm-topbar" role="complementary" aria-label="Clinic information">
  <div class="pm-wrap pm-topbar__inner">
    <span class="pm-topbar__item"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><?= $SITE['hours'] ?></span>
    <span class="pm-topbar__item pm-hide-sm"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 0 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg><?= $SITE['area'] ?></span>
    <a class="pm-topbar__item" href="<?= $SITE['phoneHref'] ?>"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg><?= $SITE['phone'] ?></a>
    <span class="pm-topbar__spacer"></span>
    <span class="lx-social pm-hide-sm">
      <a href="<?= $SITE['whatsapp'] ?>" target="_blank" rel="noopener" aria-label="WhatsApp"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.7-.8-2-.9-.3-.1-.5-.1-.7.1-.2.3-.8.9-.9 1.1-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5c.2-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.7-.7 2-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3zM12 21.8c-1.8 0-3.5-.5-5-1.4l-.4-.2-3.7 1 1-3.6-.2-.4A9.8 9.8 0 1 1 12 21.8zm8.4-18.3A11.8 11.8 0 0 0 1.7 17.7L0 24l6.4-1.7A11.8 11.8 0 0 0 23.8 12a11.7 11.7 0 0 0-3.4-8.5z"/></svg></a>
      <a href="<?= $SITE['phoneHref'] ?>" aria-label="Call"><svg aria-hidden="true" width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg></a>
      <a href="contact" aria-label="Contact"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></a>
      <a href="<?= $SITE['facebook'] ?>" target="_blank" rel="noopener" aria-label="Facebook"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M14 8h3V4h-3c-3.3 0-5 2-5 5v3H6v4h3v8h4v-8h3l1-4h-4V9c0-.7.3-1 1-1z"/></svg></a>
      <a href="<?= $SITE['instagram'] ?>" target="_blank" rel="noopener" aria-label="Instagram"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a>
      <a href="<?= $SITE['youtube'] ?>" target="_blank" rel="noopener" aria-label="YouTube"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M23 12s0-3.3-.4-4.8c-.2-.9-.9-1.6-1.8-1.8C19.3 5 12 5 12 5s-7.3 0-8.8.4c-.9.2-1.6.9-1.8 1.8C1 8.7 1 12 1 12s0 3.3.4 4.8c.2.9.9 1.6 1.8 1.8C4.7 19 12 19 12 19s7.3 0 8.8-.4c.9-.2 1.6-.9 1.8-1.8.4-1.5.4-4.8.4-4.8zM9.8 15.5v-7l6 3.5-6 3.5z"/></svg></a>
      <a href="<?= $SITE['twitter'] ?>" target="_blank" rel="noopener" aria-label="Twitter"><svg aria-hidden="true" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.9 2H22l-6.8 7.8L23 22h-6.1l-4.8-6.3L6.5 22H3.3l7.3-8.4L3 2h6.3l4.3 5.7L18.9 2zm-1.1 18h1.7L8.1 3.9H6.3L17.8 20z"/></svg></a>
    </span>
  </div>
</div>

<header class="pm-header" id="pm-header">
  <div class="pm-wrap pm-header__inner">
    <a class="pm-logo" href="./" aria-label="Molar Bear Dental Studio, home"><img src="images/logo-light.webp" alt="Molar Bear Dental Studio" width="148" height="48"/></a>

    <nav class="pm-nav" aria-label="Main">
<?php foreach ($NAV as $n): ?>
<?php if (!empty($n['menu'])): ?>
      <a class="pm-nav__link pm-nav__trigger<?= $inTreatments ? ' is-current' : '' ?>" href="treatments" aria-haspopup="true" aria-expanded="false" aria-controls="pm-mega" data-pm-mega<?= $currentPage === 'treatments.php' ? ' aria-current="page"' : '' ?>><?= $n['label'] ?> <?= $chevron ?></a>
<?php else: ?>
      <a class="pm-nav__link" href="<?= $n['href'] ?>"<?= mb_current($n['href']) ?>><?= $n['label'] ?></a>
<?php endif; ?>
<?php endforeach; ?>
    </nav>

    <div class="pm-header__actions">
      <a class="pm-btn pm-btn--gold pm-header__cta lx-noarrow" href="book-appointment"><svg aria-hidden="true" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4.5" width="18" height="16.5" rx="2.5"/><path d="M16 2.5v4M8 2.5v4M3 10h18M9 15l2 2 4-4"/></svg>Book appointment</a>
      <button type="button" class="pm-burger" aria-label="Open menu" aria-expanded="false" aria-controls="pm-drawer" data-pm-drawer><span></span><span></span></button>
    </div>
  </div>

  <div class="pm-mega" id="pm-mega" hidden>
    <div class="pm-wrap pm-mega__inner">
      <div class="pm-mega__grid">
<?php foreach ($TREATMENTS as $group => $items): ?>
        <div class="pm-mega__col">
          <span class="pm-eyebrow"><?= $group ?></span>
<?php foreach ($items as $label => $href): ?>
          <a href="<?= $href ?>"<?= mb_current($href) ?>><span><?= $label ?></span><?= $arrow ?></a>
<?php endforeach; ?>
        </div>
<?php endforeach; ?>
      </div>
      <aside class="pm-mega__feature">
        <span class="pm-eyebrow">Signature care</span>
        <p class="pm-mega__title">Dental implants from ₹24,500*</p>
        <p class="pm-mega__text">Planned by Dr. Deep, MDS. See your options, steps and cost before you decide.</p>
        <a class="pm-btn pm-btn--gold" href="implantconsultation.php">Explore implants</a>
      </aside>
    </div>
  </div>
</header>

<div class="pm-drawer" id="pm-drawer" hidden>
  <div class="pm-drawer__backdrop" data-pm-close></div>
  <div class="pm-drawer__panel" role="dialog" aria-modal="true" aria-label="Menu">
    <div class="pm-drawer__head">
      <img src="images/logo-light.webp" alt="Molar Bear Dental Studio" width="120" height="39"/>
      <button type="button" class="pm-drawer__close" aria-label="Close menu" data-pm-close><svg aria-hidden="true" width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 4l12 12M16 4L4 16"/></svg></button>
    </div>
    <div class="pm-drawer__body">
      <div class="pm-drawer__group">
<?php foreach ($NAV as $n): $href = !empty($n['menu']) ? 'treatments.php' : $n['href']; ?>
        <a href="<?= $href ?>"<?= mb_current($href) ?>><?= $n['label'] ?></a>
<?php endforeach; ?>
      </div>
      <a class="pm-drawer__heading" href="treatments">Treatments <?= $arrow ?></a>
<?php foreach ($TREATMENTS as $group => $items): ?>
      <details class="pm-drawer__group"<?= in_array($currentPage, $items, true) ? ' open' : '' ?>>
        <summary><span class="pm-eyebrow"><?= $group ?></span><?= $chevron ?></summary>
<?php foreach ($items as $label => $href): ?>
        <a href="<?= $href ?>"<?= mb_current($href) ?>><?= $label ?></a>
<?php endforeach; ?>
      </details>
<?php endforeach; ?>
    </div>
    <div class="pm-drawer__foot">
      <a class="pm-btn pm-btn--gold" href="book-appointment">Book appointment</a>
      <a class="pm-btn pm-btn--ghost" href="<?= $SITE['phoneHref'] ?>">Call <?= $SITE['phone'] ?></a>
    </div>
  </div>
</div>
