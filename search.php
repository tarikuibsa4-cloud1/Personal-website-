<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function publicSearchEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function publicSearchLink($type, $slug)
{
    $slug = rawurlencode((string)$slug);
    $routes = [
        'project' => 'projects.php',
        'service' => 'services.php',
        'skill' => 'skills.php',
        'education' => 'education.php',
        'experience' => 'experience.php',
        'certificate' => 'certificates.php',
        'testimonial' => 'testimonials.php',
        'about' => 'about.php#about-posts',
        'blog' => 'blog.php?slug=' . $slug,
        'story' => 'story-details.php?slug=' . $slug,
        'page' => $slug === 'privacy-policy'
            ? 'privacy-policy.php'
            : ($slug === 'terms-and-conditions' ? 'terms-and-conditions.php' : '')
    ];

    return $routes[$type] ?? '';
}

function publicSearchExcerpt(array $item, $limit = 220)
{
    $text = trim(strip_tags((string)($item['excerpt'] ?? '')));
    if ($text === '') {
        $text = trim(strip_tags((string)($item['content'] ?? '')));
    }
    $text = preg_replace('/\s+/', ' ', $text);

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, '...', 'UTF-8');
    }

    return strlen($text) > $limit ? substr($text, 0, $limit - 3) . '...' : $text;
}

$queryValue = $_GET['q'] ?? '';
$searchTerm = is_string($queryValue) ? trim($queryValue) : '';
$searchTerm = function_exists('mb_substr')
    ? mb_substr($searchTerm, 0, 100, 'UTF-8')
    : substr($searchTerm, 0, 100);
$siteName = getSetting('site_name', defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio');
$ownerName = getSetting('owner_name', $siteName);
$heroSubtitle = getSetting('hero_subtitle', '');
$footerSocialLinks = [];
$results = [];
$pageError = '';

if ($searchTerm !== '') {
    try {
        $like = '%' . str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $searchTerm) . '%';
        $stmt = $pdo->prepare(
            "SELECT type, title, slug, excerpt, content, created_at
             FROM contents
             WHERE status = 'published'
               AND (published_at IS NULL OR published_at <= NOW())
               AND (expires_at IS NULL OR expires_at >= NOW())
               AND (
                    title LIKE :title_search ESCAPE '!'
                    OR excerpt LIKE :excerpt_search ESCAPE '!'
                    OR content LIKE :content_search ESCAPE '!'
               )
             ORDER BY COALESCE(published_at, created_at) DESC, id DESC
             LIMIT 50"
        );
        $stmt->execute([
            ':title_search' => $like,
            ':excerpt_search' => $like,
            ':content_search' => $like
        ]);
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $exception) {
        error_log('Public search query error: ' . $exception->getMessage());
        http_response_code(500);
        $pageError = 'Search is temporarily unavailable. Please try again later.';
    }
}

$typeLabels = [
    'project' => 'Project',
    'service' => 'Service',
    'skill' => 'Skill',
    'education' => 'Education',
    'experience' => 'Experience',
    'certificate' => 'Certificate',
    'testimonial' => 'Testimonial',
    'blog' => 'Blog post',
    'story' => 'Story',
    'about' => 'About',
    'page' => 'Page'
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search | <?= publicSearchEscape($siteName) ?></title>
    <meta name="description" content="Search published portfolio content by <?= publicSearchEscape($ownerName) ?>.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; color: #172033; background: #f6f7fb; font-family: 'DM Sans', sans-serif; }
        .search-main { flex: 1; padding: 58px 0 76px; }
        .search-main h1, .search-result h2 { font-family: Manrope, sans-serif; font-weight: 800; }
        .search-form { max-width: 720px; }
        .search-form .form-control, .search-form .btn { min-height: 50px; }
        .search-result { border: 1px solid #e9edf4; border-radius: 14px; background: #fff; }
        .search-result img { width: 100%; max-height: 260px; object-fit: cover; }
        .search-result a { color: #5545d2; text-decoration: none; }
        .search-result a:hover { text-decoration: underline; }
        .search-muted { color: #748096; }
    </style>
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>
<main class="search-main">
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-bold text-primary mb-2">Explore the portfolio</p>
            <h1 class="display-5 mb-2">Search</h1>
            <p class="search-muted"><?= publicSearchEscape($heroSubtitle !== '' ? $heroSubtitle : 'Find projects, articles, skills, and other published content.') ?></p>
        </header>

        <form class="input-group search-form mb-4" action="search.php" method="get" role="search">
            <label class="visually-hidden" for="searchQuery">Search published content</label>
            <input class="form-control" id="searchQuery" type="search" name="q" value="<?= publicSearchEscape($searchTerm) ?>" maxlength="100" placeholder="Search published content">
            <button class="btn btn-primary" type="submit"><i class="bi bi-search me-1" aria-hidden="true"></i> Search</button>
        </form>

        <?php if ($pageError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= publicSearchEscape($pageError) ?></div>
        <?php elseif ($searchTerm === ''): ?>
            <p class="search-muted">Enter a search term to find published portfolio content.</p>
        <?php elseif (!$results): ?>
            <div class="alert alert-light border" role="status">No published content matched “<?= publicSearchEscape($searchTerm) ?>”.</div>
        <?php else: ?>
            <p class="search-muted mb-3">Showing <?= count($results) ?> result<?= count($results) === 1 ? '' : 's' ?> (up to 50).</p>
            <div class="d-grid gap-3">
                <?php foreach ($results as $item): ?>
                    <?php $link = publicSearchLink((string)$item['type'], (string)$item['slug']); ?>
                    <?php $image = imagePath($item['featured_image'] ?? ''); ?>
                    <article class="search-result p-3 p-md-4">
                        <?php if ($image !== ''): ?>
                            <img
                                class="img-fluid rounded mb-3"
                                src="<?= publicSearchEscape($image) ?>"
                                alt="<?= publicSearchEscape($item['title']) ?>"
                                loading="lazy"
                            >
                        <?php endif; ?>
                        <div class="small text-uppercase fw-bold text-secondary mb-1"><?= publicSearchEscape($typeLabels[$item['type']] ?? 'Content') ?></div>
                        <h2 class="h5 mb-2">
                            <?php if ($link !== ''): ?>
                                <a href="<?= publicSearchEscape($link) ?>"><?= publicSearchEscape($item['title']) ?></a>
                            <?php else: ?>
                                <?= publicSearchEscape($item['title']) ?>
                            <?php endif; ?>
                        </h2>
                        <p class="search-muted mb-0"><?= publicSearchEscape(publicSearchExcerpt($item)) ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
