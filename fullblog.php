<?php
/*
 * One blog published from the admin panel.
 * Opens at blog/<slug> (through blogpost.php) or fullblog.php?id=<id or slug>.
 */
require_once __DIR__ . '/includes/blog-data.php';

$blog = mb_blog_find(trim((string) ($_GET['id'] ?? '')));

if (!$blog) {
    http_response_code(404);
    $pageTitle = 'Article not found';
    include __DIR__ . '/includes/header.php';
    ?>
<main id="main">
<section style="background: #102D39; color: #FFFFFF">
<div class="container-fluid" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(72px, 9vw, 136px) clamp(20px, 5vw, 64px)">
<h1 style="margin: 0 0 24px">Article not found</h1>
<p style="margin: 0 0 32px; font-size: 20px; line-height: 32px; color: #A3BCC7">This article may have been moved or removed.</p>
<a class="mb-btn btn btn-primary" href="blog" style="display: inline-flex; align-items: center; min-height: 60px; padding: 0 32px; border-radius: 999px">See all articles</a>
</div>
</section>
</main>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

$id        = (int) $blog['id'];
$title     = mb_plain($blog['title']);
$time      = strtotime((string) $blog['created_at']);
$photo     = mb_blog_image($blog['main_image']);
$video     = basename((string) $blog['video']);
$hasVideo  = $video !== '' && is_file(__DIR__ . '/admin/uploads/videos/' . $video);
$hasTelugu = mb_plain($blog['telugu_main_content']) !== '' || mb_plain($blog['telugu_full_content']) !== '';
$votes     = mb_blog_votes($id);
$url       = mb_blog_url($blog);
$latest    = array_slice(array_filter(mb_blog_list(), fn($p) => $p['url'] !== $url), 0, 3);

// The page title is the only h1; h1s typed in the editor become h2s.
$body = fn($html) => preg_replace('~<(/?)h1(?=[\s>])~i', '<$1h2', (string) $html);

$pageTitle = $title;
include __DIR__ . '/includes/header.php';
?>
<main id="main">
<article>
<header style="background: #102D39; color: #FFFFFF"><div class="container-fluid d-flex flex-wrap" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(40px, 5vw, 72px) clamp(20px, 5vw, 64px); align-items: center; gap: 32px 40px">
<div style="flex: 1.3 1 460px; min-width: 0; display: flex; flex-direction: column; gap: 28px">
<a href="blog" style="color: #A3BCC7; font-weight: 500">← All articles</a>
<h1 style="margin: 0; overflow-wrap: anywhere"><span data-lang="en"><?= mb_e($title) ?></span><?php if ($hasTelugu): ?><span data-lang="te" lang="te" hidden><?= mb_e(mb_plain($blog['telugu_title']) ?: $title) ?></span><?php endif; ?></h1>
<p style="margin: 0; color: #A3BCC7">Molar Bear Dental Studio<?= $time ? ', ' . date('M j, Y', $time) : '' ?></p>
<?php if ($hasTelugu): ?>
<div class="lx-post-lang" role="group" aria-label="Language">
<button type="button" data-set-lang="en" aria-pressed="true">English</button>
<button type="button" data-set-lang="te" aria-pressed="false" lang="te">తెలుగు</button>
</div>
<?php endif; ?>
</div>
<div style="flex: 0.8 1 320px; min-width: 0">
<?php if ($hasVideo): ?>
<video class="lx-post-cover" controls src="admin/uploads/videos/<?= rawurlencode($video) ?>"></video>
<?php else: ?>
<img alt="" class="lx-post-cover" src="<?= mb_e($photo ?: 'images/full.webp') ?>"/>
<?php endif; ?>
</div>
</div></header>
<div style="background: #FAF9F5"><div class="lx-post-body">
<div data-lang="en"><?= $body($blog['main_content']) ?><?= $body($blog['full_content']) ?></div>
<?php if ($hasTelugu): ?>
<div data-lang="te" lang="te" hidden><?= $body($blog['telugu_main_content']) ?><?= $body($blog['telugu_full_content']) ?></div>
<?php endif; ?>
<div class="lx-post-votes" data-blog-id="<?= $id ?>">
<button type="button" data-vote="like">👍 Like (<span><?= $votes['like'] ?></span>)</button>
<button type="button" data-vote="dislike">👎 Dislike (<span><?= $votes['dislike'] ?></span>)</button>
</div>
</div></div>
</article>
<?php if ($latest): ?>
<section style="background: #F2F6F4; color: #102D39">
<div class="container-fluid" style="max-width: 1320px; margin: 0 auto; box-sizing: border-box; padding: clamp(72px, 9vw, 136px) clamp(20px, 5vw, 64px)">
<h2 style="margin: 0 0 40px">Latest articles</h2>
<div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 340px), 1fr)); gap: 32px 20px">
<?php foreach ($latest as $p) echo mb_blog_card($p), "\n"; ?>
</div>
</div>
</section>
<?php endif; ?>
</main>
<script>
(function () {
  var langButtons = document.querySelectorAll('[data-set-lang]');
  langButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      var lang = button.dataset.setLang;
      document.querySelectorAll('[data-lang]').forEach(function (el) { el.hidden = el.dataset.lang !== lang; });
      langButtons.forEach(function (b) { b.setAttribute('aria-pressed', String(b === button)); });
    });
  });

  var box = document.querySelector('[data-blog-id]');
  var key = 'voted_' + box.dataset.blogId;
  var voteButtons = box.querySelectorAll('[data-vote]');
  function lock(on) { voteButtons.forEach(function (b) { b.disabled = on; }); }
  try { if (localStorage.getItem(key)) lock(true); } catch (e) {}
  voteButtons.forEach(function (button) {
    button.addEventListener('click', function () {
      lock(true);
      fetch('update_vote.php', { method: 'POST', body: new URLSearchParams({ blog_id: box.dataset.blogId, vote_type: button.dataset.vote }) })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (!data.success) { lock(false); return; }
          box.querySelector('[data-vote=like] span').textContent = data.new_likes;
          box.querySelector('[data-vote=dislike] span').textContent = data.new_dislikes;
          try { localStorage.setItem(key, '1'); } catch (e) {}
        })
        .catch(function () { lock(false); });
    });
  });
})();
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
