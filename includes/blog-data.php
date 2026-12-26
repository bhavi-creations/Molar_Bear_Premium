<?php
/*
 * Molar Bear Dental Studio – blog data
 * ------------------------------------------------
 * The blog page lists the blogs published from the admin panel (database table `blogs`).
 * The built-in articles in includes/posts.php are listed only when there are no admin
 * blogs or the database is unavailable. Their own pages (blog/<slug>) always work.
 */
require_once __DIR__ . '/posts.php';

function mb_e($s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Short preview for the blog cards. */
function mb_preview(string $text): string
{
    return mb_strlen($text) > 120 ? rtrim(mb_substr($text, 0, 120)) . '…' : $text;
}

/** Database connection, or null when it is not available. */
function mb_blog_db(): ?mysqli
{
    static $db = false;
    if ($db === false) {
        $db = null;
        try {
            include __DIR__ . '/../db.connection/db_connection.php';
            if (isset($conn) && $conn instanceof mysqli) {
                $conn->set_charset('utf8mb4');
                $db = $conn;
            }
        } catch (Throwable $ex) {
            error_log('Blog database: ' . $ex->getMessage());
        }
    }
    return $db;
}

/** Plain text from editor HTML. */
function mb_plain($html): string
{
    $text = html_entity_decode(strip_tags(str_replace('<', ' <', (string) $html)), ENT_QUOTES, 'UTF-8');
    return trim(preg_replace('/\s+/u', ' ', $text) ?? '');
}

function mb_blog_image(?string $file): string
{
    $file = basename((string) $file);
    return $file !== '' && is_file(__DIR__ . '/../admin/uploads/photos/' . $file)
        ? 'admin/uploads/photos/' . rawurlencode($file)
        : '';
}

function mb_blog_url(array $row): string
{
    global $POSTS;
    $slug = (string) $row['slug'];
    return preg_match('/^[a-z0-9_-]+$/i', $slug) && !isset($POSTS[$slug])
        ? 'blog/' . $slug
        : 'fullblog.php?id=' . (int) $row['id'];
}

/** Articles for the blog page, newest first. A service name limits the list to admin blogs of that service. */
function mb_blog_list(string $service = ''): array
{
    global $POSTS;
    $list = [];
    if ($db = mb_blog_db()) {
        try {
            $sql = 'SELECT id, slug, title, main_content, main_image, created_at FROM blogs';
            $stmt = $db->prepare($sql . ($service !== '' ? ' WHERE service = ?' : '') . ' ORDER BY created_at DESC, id DESC');
            if ($service !== '') {
                $stmt->bind_param('s', $service);
            }
            $stmt->execute();
            foreach ($stmt->get_result()->fetch_all(MYSQLI_ASSOC) as $row) {
                $photo = mb_blog_image($row['main_image']);
                $time = strtotime((string) $row['created_at']) ?: 0;
                $list[] = [
                    'title' => mb_plain($row['title']),
                    'text'  => mb_preview(mb_plain($row['main_content'])),
                    'url'   => mb_blog_url($row),
                    'date'  => $time ? date('M j, Y', $time) : '',
                    'time'  => $time,
                    'img'   => $photo ?: 'images/full.webp',
                    'photo' => $photo !== '',
                ];
            }
        } catch (Throwable $ex) {
            error_log('Blog list: ' . $ex->getMessage());
        }
    }
    // Built-in articles are listed only while there are no admin blogs (or no database).
    if ($service === '' && !$list) {
        foreach ($POSTS as $slug => $post) {
            $list[] = [
                'title' => $post['title'],
                'text'  => mb_preview($post['lead']),
                'url'   => 'blog/' . $slug,
                'date'  => $post['date'],
                'time'  => $post['date'] ? (strtotime($post['date']) ?: 0) : 0,
                'img'   => $post['thumb'],
                'photo' => false,
            ];
        }
    }
    usort($list, fn($a, $b) => $b['time'] <=> $a['time']);
    return $list;
}

/** One admin blog by numeric id or slug. */
function mb_blog_find(string $key): ?array
{
    $db = mb_blog_db();
    if ($key === '' || !$db) {
        return null;
    }
    try {
        $stmt = $db->prepare('SELECT * FROM blogs WHERE slug = ? OR id = ? ORDER BY slug = ? DESC LIMIT 1');
        $id = ctype_digit($key) ? (int) $key : 0;
        $stmt->bind_param('sis', $key, $id, $key);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ?: null;
    } catch (Throwable $ex) {
        error_log('Blog find: ' . $ex->getMessage());
        return null;
    }
}

/** Like / dislike totals for an admin blog. */
function mb_blog_votes(int $id): array
{
    $votes = ['like' => 0, 'dislike' => 0];
    try {
        $stmt = mb_blog_db()->prepare('SELECT reaction, COUNT(*) FROM blog_reactions WHERE blog_id = ? GROUP BY reaction');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        foreach ($stmt->get_result()->fetch_all(MYSQLI_NUM) as [$reaction, $n]) {
            $votes[$reaction] = (int) $n;
        }
    } catch (Throwable $ex) {
        error_log('Blog votes: ' . $ex->getMessage());
    }
    return $votes;
}

function mb_blog_card(array $p): string
{
    return '<a class="mb-tile overflow-hidden" href="' . mb_e($p['url']) . '" style="display: flex; flex-direction: column; gap: 16px">'
        . '<span style="display: flex; align-items: center; justify-content: center; height: 340px; border-radius: 6px; overflow: hidden; background: #173C49">'
        . '<img alt="" class="img-fluid" loading="lazy" src="' . mb_e($p['img']) . '" style="display: block; width: 100%; height: 100%; object-fit: ' . ($p['photo'] ? 'cover' : 'contain') . '"/></span>'
        . '<span style="font-size: 16px; line-height: 24px; color: #48606B; padding-top: 6px">' . mb_e($p['date'] ?: 'Guide') . '</span>'
        . '<span style="font-family: Gloock, Georgia, serif; font-weight: 400; font-size: 29px; line-height: 36px; overflow-wrap: anywhere">' . mb_e($p['title']) . '</span>'
        . '<span class="lx-post-text">' . mb_e($p['text']) . '</span>'
        . '<span class="lx-tcard__btn lx-post-more">Read more</span></a>';
}
