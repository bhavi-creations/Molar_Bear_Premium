<?php
// Old address of the blog list. The list (admin blogs + built-in articles) lives in blog.php.
$service = trim((string) ($_GET['service'] ?? ''));
header('Location: blog.php' . ($service !== '' ? '?service=' . rawurlencode($service) : ''), true, 301);
exit;
