<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function sitemapEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$siteName = getSetting('site_name', defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio');
$ownerName = getSetting('owner_name', $siteName);
$heroSubtitle = getSetting('hero_subtitle', '');
$footerSocialLinks = [];
$publishedEntries = [];
$publishedTopics = [];
$pageError = '';

try {
    $publishedEntries = $pdo->query(
        "SELECT type, title, slug
         FROM contents
         WHERE status = 'published'
           AND (published_at IS NULL OR published_at <= NOW())
           AND (expires_at IS NULL OR expires_at >= NOW())
           AND type IN ('blog', 'story', 'page')
         ORDER BY COALESCE(published_at, created_at) DESC, id DESC
         LIMIT 500"
    )->fetchAll(PDO::FETCH_ASSOC);

    $publishedTopics = $pdo->query(
        "SELECT id, title
         FROM forum_topics
         WHERE status = 'published'
         ORDER BY created_at DESC
         LIMIT 200"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Sitemap content query error: ' . $exception->getMessage());
    http_response_code(500);
    $pageError = 'The sitemap could not be generated right now.';
}

$publicPages = [
    'Home' => 'index.php',
    'About' => 'about.php',
    'Projects' => 'projects.php',
    'Services' => 'services.php',
    'Skills' => 'skills.php',
    'Education' => 'education.php',
    'Experience' => 'experience.php',
    'Certificates' => 'certificates.php',
    'Testimonials' => 'testimonials.php',
    'Resume' => 'resume.php',
    'Stories' => 'stories.php',
    'Blog' => 'blog.php',
    'Forum discussions' => 'forum.php',
    'FAQ' => 'faq.php',
    'Search' => 'search.php',
    'Privacy policy' => 'privacy-policy.php',
    'Terms and conditions' => 'terms-and-conditions.php',
    'Contact' => 'contact.php',
    'Sitemap' => 'sitemap.php'
];
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sitemap | <?= sitemapEscape($siteName) ?></title>
    <meta name="description" content="Explore public pages and published content on <?= sitemapEscape($siteName) ?>.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; color: #172033; background: #f6f7fb; font-family: 'DM Sans', sans-serif; }
        .sitemap-main { flex: 1; padding: 52px 0 72px; }
        .sitemap-main h1, .sitemap-card h2 { font-family: Manrope, sans-serif; font-weight: 800; }
        .sitemap-card { height: 100%; padding: 24px; border: 1px solid #e9edf4; border-radius: 15px; background: #fff; }
        .sitemap-card ul { margin: 0; padding-left: 1.2rem; }
        .sitemap-card li + li { margin-top: 10px; }
        .sitemap-card a { color: #5545d2; text-decoration: none; }
        .sitemap-card a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>
<main class="sitemap-main">
    <div class="container">
        <header class="mb-4">
            <p class="text-uppercase fw-bold text-primary mb-2">Explore</p>
            <h1 class="display-5 mb-2">Sitemap</h1>
            <p class="text-secondary mb-0"><?= sitemapEscape($heroSubtitle !== '' ? $heroSubtitle : 'Public pages and published content from ' . $ownerName . '.') ?></p>
        </header>

        <?php if ($pageError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= sitemapEscape($pageError) ?></div>
        <?php else: ?>
            <div class="row g-4">
                <section class="col-md-6">
                    <div class="sitemap-card">
                        <h2 class="h5 mb-3">Public pages</h2>
                        <ul>
                            <?php foreach ($publicPages as $label => $href): ?>
                                <li><a href="<?= sitemapEscape($href) ?>"><?= sitemapEscape($label) ?></a></li>
                            <?php endforeach; ?>
                            <li><button class="btn btn-link p-0 align-baseline" type="button" data-open-ai-chat>AI Chat</button></li>
                        </ul>
                    </div>
                </section>

                <section class="col-md-6">
                    <div class="sitemap-card">
                        <h2 class="h5 mb-3">Published content</h2>
                        <?php
                        $hasPublishedContent = false;
                        foreach ($publishedEntries as $entry) {
                            if (
                                ($entry['type'] === 'page' && in_array($entry['slug'], ['privacy-policy', 'terms-and-conditions'], true)) ||
                                in_array($entry['type'], ['blog', 'story'], true)
                            ) {
                                $hasPublishedContent = true;
                                break;
                            }
                        }
                        ?>
                        <?php if (!$hasPublishedContent && !$publishedTopics): ?>
                            <p class="text-secondary mb-0">Published articles, stories, and forum discussions will appear here.</p>
                        <?php else: ?>
                            <ul>
                                <?php foreach ($publishedEntries as $entry): ?>
                                    <?php
                                    $entryUrl = '';
                                    if ($entry['type'] === 'blog') {
                                        $entryUrl = 'blog.php?slug=' . rawurlencode((string)$entry['slug']);
                                    } elseif ($entry['type'] === 'story') {
                                        $entryUrl = 'story-details.php?slug=' . rawurlencode((string)$entry['slug']);
                                    } elseif ($entry['slug'] === 'privacy-policy') {
                                        $entryUrl = 'privacy-policy.php';
                                    } elseif ($entry['slug'] === 'terms-and-conditions') {
                                        $entryUrl = 'terms-and-conditions.php';
                                    }
                                    ?>
                                    <?php if ($entryUrl !== ''): ?>
                                        <li><a href="<?= sitemapEscape($entryUrl) ?>"><?= sitemapEscape($entry['title']) ?></a></li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                                <?php foreach ($publishedTopics as $topic): ?>
                                    <li><a href="forum.php?topic=<?= (int)$topic['id'] ?>"><?= sitemapEscape($topic['title']) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
