<?php
// Saves a like / dislike from fullblog.php and returns the new totals.
require __DIR__ . '/includes/blog-data.php';
header('Content-Type: application/json');

$id   = (int) ($_POST['blog_id'] ?? 0);
$type = (string) ($_POST['vote_type'] ?? '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($type, ['like', 'dislike'], true) || !mb_blog_find((string) $id)) {
    http_response_code(400);
    exit(json_encode(['success' => false]));
}
try {
    $stmt = mb_blog_db()->prepare('INSERT INTO blog_reactions (blog_id, reaction) VALUES (?, ?)');
    $stmt->bind_param('is', $id, $type);
    $stmt->execute();
    $votes = mb_blog_votes($id);
    echo json_encode(['success' => true, 'new_likes' => $votes['like'], 'new_dislikes' => $votes['dislike']]);
} catch (Throwable $ex) {
    error_log('Blog vote: ' . $ex->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false]);
}
