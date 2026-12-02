<?php
$slug = $_GET['slug'] ?? '';

if (!is_string($slug) || trim($slug) === '') {
    header('Location: blog.php');
    exit;
}

header('Location: blog.php?slug=' . rawurlencode(trim($slug)));
exit;