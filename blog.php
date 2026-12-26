<?php
$pageTitle = 'Blog';
require __DIR__ . '/includes/blog-data.php';
$service = trim((string) ($_GET['service'] ?? ''));
$posts = mb_blog_list($service);
$first = array_shift($posts);
include __DIR__ . '/includes/header.php';
?>
<main id="main">
<section class="position-relative" style="background: #102D39; color: #FFFFFF">
<div class="container-fluid d-flex flex-wrap" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(40px, 5vw, 72px) clamp(20px, 5vw, 64px); display: flex; flex-wrap: wrap; align-items: center; gap: 32px 40px">
<div style="flex: 1 1 480px; min-width: 0; display: flex; flex-direction: column; gap: 30px">
<h1 style="margin: 0; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(54px, 8.4vw, 128px); line-height: 1; letter-spacing: -0.018em; text-wrap: balance">Straight answers about your teeth</h1>
<p style="margin: 0; max-width: 31em; font-size: 21px; line-height: 34px; color: #A3BCC7">Guides from the Molar Bear team on treatments and aftercare.</p>
</div>
</div>
</section>
<section class="position-relative" style="background: #FAF9F5; color: #102D39">
<div class="container-fluid" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(72px, 9vw, 136px) clamp(20px, 5vw, 64px)">
<?php if ($service !== ''): ?>
<p style="margin: 0 0 32px; font-size: 20px; line-height: 32px; color: #48606B">Articles about <?= mb_e($service) ?>. <a href="blog" style="border-bottom: 1px solid currentColor">Show all articles</a></p>
<?php endif; ?>
<?php if ($first): ?>
<a class="mb-tile lx-post-first d-flex flex-wrap overflow-hidden" href="<?= mb_e($first['url']) ?>" style="display: flex; flex-wrap: wrap; align-items: stretch; border-radius: 6px; overflow: hidden; background: #102D39; color: #FFFFFF; margin-bottom: 72px"><span style="flex: 1 1 380px; min-width: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; background: #173C49"><img alt="" class="img-fluid" src="<?= mb_e($first['img']) ?>" style="display: block; width: 100%; <?= $first['photo'] ? 'height: 100%; max-height: 560px; object-fit: cover' : 'max-width: 560px; height: auto' ?>"/></span><span style="flex: 1.1 1 420px; min-width: 0; padding: 56px clamp(28px, 5vw, 72px); box-sizing: border-box; display: flex; flex-direction: column; justify-content: center; gap: 22px"><span style="color: #A3BCC7"><?= mb_e($first['date']) ?></span><span style="font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(32px, 3.7vw, 52px); line-height: 1.12; overflow-wrap: anywhere"><?= mb_e($first['title']) ?></span><span class="lx-post-text"><?= mb_e($first['text']) ?></span><span class="lx-tcard__btn lx-post-more">Read more</span></span></a>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr)); gap: 32px 20px">
<?php foreach ($posts as $p) echo mb_blog_card($p), "\n"; ?>
</div>
<?php else: ?>
<p style="margin: 0; font-size: 20px; line-height: 32px; color: #48606B">No articles here yet.</p>
<?php endif; ?>
</div>
</section>
<section class="position-relative" style="background: #102D39; color: #FFFFFF; overflow: hidden">
<div class="container-fluid d-flex flex-wrap" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(80px, 10vw, 150px) clamp(20px, 5vw, 64px); display: flex; flex-wrap: wrap; align-items: center; gap: 40px 48px">
<div style="flex: 1.25 1 480px; min-width: 0; display: flex; flex-direction: column; gap: 32px">
<h2 style="margin: 0; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(46px, 7vw, 104px); line-height: 1; letter-spacing: -0.018em; text-wrap: balance">Reach out for your brightest smile</h2>
<p style="margin: 0; max-width: 30em; font-size: 20px; line-height: 32px; color: #A3BCC7">Let us make your dental experience truly comfortable and stress-free. Monday to Saturday, 9 AM to 9 PM.</p>
<div class="d-flex flex-wrap" style="display: flex; flex-wrap: wrap; gap: 14px">
<a class="mb-btn btn btn-primary" href="tel:+919665235716" style="display: inline-flex; align-items: center; min-height: 60px; padding: 0 32px; border-radius: 999px; background: #FAF9F5; color: #102D39; border: 1px solid #FFFFFF; font-size: 17px; font-weight: 600; box-sizing: border-box">Call +91 96652 35716</a>
<a class="mb-btn btn btn-outline-secondary" href="appointment.php" style="display: inline-flex; align-items: center; min-height: 60px; padding: 0 32px; border-radius: 999px; background: transparent; color: #FFFFFF; border: 1px solid #5D7E8B; font-size: 17px; font-weight: 600; box-sizing: border-box">Book an appointment</a>
</div>
</div>
<div style="flex: 0.75 1 280px; min-width: 0; display: flex; justify-content: center; background: radial-gradient(ellipse 50% 50% at 50% 50%, #1B5A74 0%, rgba(6, 28, 37, 0) 100%)"><img alt="" class="img-fluid" src="images/denture-s.webp" style="display: block; width: 100%; max-width: 460px; height: auto"/></div>
</div>
</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
