<?php
require_once __DIR__ . '/includes/posts.php';
$slug = (string) ($_GET['p'] ?? '');
if (!isset($POSTS[$slug])) {
    // Not a built-in article: show the blog published from the admin panel (or a 404 page).
    $_GET['id'] = $slug;
    require __DIR__ . '/fullblog.php';
    exit;
}
$post = $POSTS[$slug];
$pageTitle = $post['title'];
include __DIR__ . '/includes/header.php';

$h2  = 'margin: 44px 0 4px; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: 44px; line-height: 52px';
$txt = 'margin: 0; color: #48606B; font-size: 21px; line-height: 35px';
$li  = 'padding: 22px 0; border-top: 1px solid #C9D5DA; font-weight: 500; font-size: 21px; line-height: 30px';
$h3  = 'margin: 12px 0 0; font-size: 23px; line-height: 32px; font-weight: 600';
$e   = function ($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); };
?>
<main id="main">
<article>
<header style="background: #102D39; color: #FFFFFF"><div class="container-fluid d-flex flex-wrap" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(40px, 5vw, 72px) clamp(20px, 5vw, 64px); display: flex; flex-wrap: wrap; align-items: center; gap: 32px 40px"><div style="flex: 1.3 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 28px"><a href="blog.php" style="color: #A3BCC7; font-weight: 500">← All articles</a><h1 style="margin: 0; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(40px, 5.4vw, 84px); line-height: 1.02; letter-spacing: -0.018em; text-wrap: balance"><?= $e($post['title']) ?></h1><p style="margin: 0; color: #A3BCC7">Molar Bear Dental Studio<?= $post['date'] ? ', ' . $e($post['date']) : '' ?></p></div><div style="flex: 0.8 1 320px; min-width: 0; display: flex; justify-content: center; background: radial-gradient(ellipse 50% 50% at 50% 50%, #1B5A74 0%, rgba(6, 28, 37, 0) 100%)"><img alt="" class="mb-float img-fluid" src="<?= $e($post['img']) ?>" style="display: block; width: 100%; max-width: 560px; height: auto"/></div></div></header>
<div style="background: #FAF9F5"><div style="max-width: 780px; margin: 0 auto; box-sizing: border-box; padding: clamp(72px, 8vw, 112px) 24px; display: flex; flex-direction: column; gap: 22px">
<p style="margin: 0; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: 34px; line-height: 1.36"><?= $e($post['lead']) ?></p>
<?php foreach ($post['blocks'] as $b): switch ($b[0]):
case 'h2': ?>
<h2 style="<?= $h2 ?>"><?= $e($b[1]) ?></h2>
<?php break; case 'p': ?>
<p style="<?= $txt ?>"><?= $e($b[1]) ?></p>
<?php break; case 'h3': ?>
<h3 style="<?= $h3 ?>"><?= $e($b[1]) ?></h3><p style="<?= $txt ?>"><?= $e($b[2]) ?></p>
<?php break; case 'ul': ?>
<ul style="list-style: none; margin: 0; padding: 0">
<?php foreach ($b[1] as $item): ?>
<li style="<?= $li ?>"><?= $e($item) ?></li>
<?php endforeach; ?>
</ul>
<?php break; case 'ol': ?>
<ol style="list-style: none; margin: 0; padding: 0">
<?php foreach ($b[1] as $i => $item): ?>
<li style="display: flex; gap: 24px; padding: 26px 0; border-top: 1px solid #C9D5DA"><span style="flex-shrink: 0; width: 44px; font-family: Gloock, Georgia, serif; font-size: 40px; line-height: 40px; color: #1B5A74"><?= $i + 1 ?></span><span><strong style="display: block; padding-bottom: 6px; font-weight: 600; font-size: 22px; line-height: 30px"><?= $e($item[0]) ?></strong><span style="display: block; color: #48606B; font-size: 19px; line-height: 31px"><?= $e($item[1]) ?></span></span></li>
<?php endforeach; ?>
</ol>
<?php break; case 'table': ?>
<div style="overflow-x: auto"><table style="width: 100%; min-width: 560px; border-collapse: collapse; font-size: 18px; line-height: 27px">
<thead><tr><?php foreach ($b[1] as $th): ?><th style="text-align: left; padding: 16px 14px 16px 0; border-bottom: 2px solid #102D39; font-weight: 600"><?= $e($th) ?></th><?php endforeach; ?></tr></thead>
<tbody>
<?php foreach ($b[2] as $row): ?>
<tr><?php foreach ($row as $c => $cell): ?><td style="padding: 16px 14px 16px 0; border-bottom: 1px solid #C9D5DA; vertical-align: top;<?= $c === 0 ? ' font-weight: 600' : ' color: #48606B' ?>"><?= $e($cell) ?></td><?php endforeach; ?></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php break; endswitch; endforeach; ?>
<?php if (!empty($post['faq'])): ?>
<h2 style="<?= $h2 ?>">Common questions</h2>
<?php foreach ($post['faq'] as $q): ?>
<h3 style="<?= $h3 ?>"><?= $e($q[0]) ?></h3><p style="<?= $txt ?>"><?= $e($q[1]) ?></p>
<?php endforeach; endif; ?>
</div></div>
</article>
<section class="position-relative" style="background: #F2F6F4; color: #102D39">
<div class="container-fluid" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(72px, 9vw, 136px) clamp(20px, 5vw, 64px)">
<h2 style="margin: 0 0 40px; max-width: 13em; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(38px, 5vw, 72px); line-height: 1.04; letter-spacing: -0.012em; text-wrap: balance">Continue exploring</h2><div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(min(100%, 300px), 1fr)); gap: 16px">
<?php foreach ($post['related'] as $r): ?>
<a class="mb-tile mb-span overflow-hidden" href="<?= $e($r[1]) ?>" style="grid-column: span 1; position: relative; display: flex; flex-direction: column; justify-content: flex-end; min-height: 380px; border-radius: 6px; overflow: hidden; background: #173C49; color: #FFFFFF">
<span style="position: absolute; left: 0; right: 0; top: 0; bottom: 92px; display: flex; align-items: center; justify-content: center; overflow: hidden"><img alt="" class="img-fluid" loading="lazy" src="<?= $e($r[2]) ?>" style="display: block; width: 86%; height: 100%; object-fit: contain"/></span>
<span style="position: relative; padding: 0 28px 28px; display: flex; flex-direction: column; gap: 6px"><span style="font-family: Gloock, Georgia, serif; font-weight: 400; font-size: 28px; line-height: 1.15"><?= $e($r[0]) ?></span></span>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<section class="position-relative" style="background: #102D39; color: #FFFFFF; overflow: hidden">
<div class="container-fluid d-flex flex-wrap" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(80px, 10vw, 150px) clamp(20px, 5vw, 64px); display: flex; flex-wrap: wrap; align-items: center; gap: 40px 48px">
<div style="flex: 1.25 1 480px; min-width: 0; display: flex; flex-direction: column; gap: 32px">
<h2 style="margin: 0; font-family: Gloock, Georgia, serif; font-weight: 400; font-size: clamp(46px, 7vw, 104px); line-height: 1; letter-spacing: -0.018em; text-wrap: balance"><?= $e($post['cta']) ?></h2>
<p style="margin: 0; max-width: 30em; font-size: 20px; line-height: 32px; color: #A3BCC7">Let us make your dental experience truly comfortable and stress-free. Monday to Saturday, 9 AM to 9 PM.</p>
<div class="d-flex flex-wrap" style="display: flex; flex-wrap: wrap; gap: 14px">
<a class="mb-btn btn btn-primary" href="tel:+919665235716" style="display: inline-flex; align-items: center; min-height: 60px; padding: 0 32px; border-radius: 999px; background: #FAF9F5; color: #102D39; border: 1px solid #FFFFFF; font-size: 17px; font-weight: 600; box-sizing: border-box">Call +91 96652 35716</a>
<a class="mb-btn btn btn-outline-secondary" href="appointment.php" style="display: inline-flex; align-items: center; min-height: 60px; padding: 0 32px; border-radius: 999px; background: transparent; color: #FFFFFF; border: 1px solid #5D7E8B; font-size: 17px; font-weight: 600; box-sizing: border-box">Book an appointment</a>
</div>
</div>
<div style="flex: 0.75 1 280px; min-width: 0; display: flex; justify-content: center; background: radial-gradient(ellipse 50% 50% at 50% 50%, #1B5A74 0%, rgba(6, 28, 37, 0) 100%)"><img alt="" class="img-fluid" src="<?= $e($post['related'][0][2]) ?>" style="display: block; width: 100%; max-width: 460px; height: auto"/></div>
</div>
</section>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
