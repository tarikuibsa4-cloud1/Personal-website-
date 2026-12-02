<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function storyDetailEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function storyDetailImageUrl($image)
{
    $image = trim((string)($image ?? ''));

    if ($image === '') {
        return '';
    }

    if (filter_var($image, FILTER_VALIDATE_URL)) {
        $scheme = strtolower((string)parse_url($image, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https'], true) ? $image : '';
    }

    $image = str_replace('\\', '/', $image);

    if (strpos($image, '..') !== false) {
        return '';
    }

    return strpos($image, 'uploads/') === 0
        ? $image
        : 'uploads/' . ltrim($image, '/');
}

function storyDetailDate($date)
{
    $timestamp = strtotime((string)$date);

    return $timestamp === false
        ? 'Date unavailable'
        : date('F j, Y', $timestamp);
}

$slugParam = $_GET['slug'] ?? '';
$slug = is_string($slugParam) ? trim($slugParam) : '';
$slug = function_exists('mb_substr')
    ? mb_substr($slug, 0, 210, 'UTF-8')
    : substr($slug, 0, 210);

$siteName = getSetting(
    'site_name',
    defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio'
);
$ownerName = getSetting('owner_name', $siteName);
$heroSubtitle = getSetting('hero_subtitle', '');
$footerSocialLinks = [];

foreach ([
    'github' => ['icon' => 'bi-github', 'label' => 'GitHub'],
    'linkedin' => ['icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
    'facebook' => ['icon' => 'bi-facebook', 'label' => 'Facebook'],
    'telegram' => ['icon' => 'bi-telegram', 'label' => 'Telegram'],
] as $key => $social) {
    $url = trim((string)getSetting($key, ''));
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));

    if (
        filter_var($url, FILTER_VALIDATE_URL) &&
        in_array($scheme, ['http', 'https'], true)
    ) {
        $footerSocialLinks[] = [
            'url' => $url,
            'icon' => $social['icon'],
            'label' => $social['label'],
        ];
    }
}

$story = null;
$pageError = '';

if ($slug !== '') {
    try {
        $stmt = $pdo->prepare(
            "SELECT title, slug, excerpt, content, featured_image,
                    created_at, published_at
             FROM contents
             WHERE type = 'story'
               AND status = 'published'
               AND slug = ?
               AND (published_at IS NULL OR published_at <= NOW())
               AND (expires_at IS NULL OR expires_at >= NOW())
             LIMIT 1"
        );
        $stmt->execute([$slug]);
        $story = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $exception) {
        error_log('Story details query error: ' . $exception->getMessage());
        http_response_code(500);
        $pageError = 'This story could not be loaded right now. Please try again later.';
    }
}

if ($slug === '' && $pageError === '') {
    http_response_code(404);
} elseif ($story === null && $pageError === '') {
    http_response_code(404);
}

$pageTitle = $pageError !== ''
    ? 'Story unavailable'
    : ($story ? (string)$story['title'] : 'Story not found');
$pageDescription = $story
    ? trim(strip_tags((string)($story['excerpt'] ?: $story['content'])))
    : 'Read stories and experiences from ' . $ownerName . '.';
$pageDescription = function_exists('mb_strimwidth')
    ? mb_strimwidth($pageDescription, 0, 160, '...', 'UTF-8')
    : substr($pageDescription, 0, 160);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= storyDetailEscape($pageTitle) ?> | <?= storyDetailEscape($siteName) ?></title>
    <meta name="description" content="<?= storyDetailEscape($pageDescription) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --story-primary: #6757e8;
            --story-ink: #172033;
            --story-muted: #748096;
            --story-border: #e9edf4;
            --story-surface: #f6f7fb;
        }

        body {
            color: var(--story-ink);
            background: var(--story-surface);
            font-family: 'DM Sans', sans-serif;
        }

        .story-hero {
            padding: 64px 0 44px;
            background: linear-gradient(135deg, #fff, #f1efff);
            border-bottom: 1px solid var(--story-border);
        }

        .story-back,
        .story-back:hover {
            color: var(--story-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .story-hero h1 {
            max-width: 900px;
            margin: 24px 0 12px;
            font-family: Manrope, sans-serif;
            font-size: clamp(2rem, 5vw, 3.4rem);
            font-weight: 800;
            letter-spacing: -.045em;
        }

        .story-date {
            color: var(--story-muted);
        }

        .story-content {
            padding: 42px 0 76px;
        }

        .story-article {
            max-width: 880px;
            margin: 0 auto;
            padding: clamp(22px, 5vw, 54px);
            border: 1px solid var(--story-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 30px rgba(23, 32, 51, .045);
        }

        .story-image {
            width: 100%;
            max-height: 520px;
            margin-bottom: 32px;
            border-radius: 14px;
            object-fit: cover;
        }

        .story-lead {
            color: #4a5568;
            font-size: 1.2rem;
            line-height: 1.7;
        }

        .story-body {
            color: #4e596d;
            font-size: 1.05rem;
            line-height: 1.85;
            overflow-wrap: anywhere;
        }

        .story-empty {
            max-width: 720px;
            margin: 0 auto;
            padding: 50px 24px;
            border: 1px solid var(--story-border);
            border-radius: 18px;
            background: #fff;
            color: var(--story-muted);
            text-align: center;
        }

        .story-empty i {
            display: block;
            margin-bottom: 15px;
            color: var(--story-primary);
            font-size: 2.5rem;
        }

        .story-empty .btn {
            border-color: var(--story-primary);
            background: var(--story-primary);
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <?php if ($story && $pageError === ''): ?>
        <?php
        $storyImage = storyDetailImageUrl($story['featured_image'] ?? '');
        $storyPublishedDate = $story['published_at']
            ?: ($story['created_at'] ?? '');
        ?>
        <header class="story-hero">
            <div class="container">
                <a class="story-back" href="stories.php">
                    <i class="bi bi-arrow-left me-1" aria-hidden="true"></i>
                    Back to stories
                </a>
                <h1><?= storyDetailEscape($story['title']) ?></h1>
                <p class="story-date mb-0">
                    <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                    <?= storyDetailEscape(storyDetailDate($storyPublishedDate)) ?>
                </p>
            </div>
        </header>

        <main class="story-content">
            <article class="story-article">
                <?php if ($storyImage !== ''): ?>
                    <img
                        class="story-image"
                        src="<?= storyDetailEscape($storyImage) ?>"
                        alt="<?= storyDetailEscape($story['title']) ?>"
                    >
                <?php endif; ?>
                <?php if (!empty($story['excerpt'])): ?>
                    <p class="story-lead">
                        <?= storyDetailEscape($story['excerpt']) ?>
                    </p>
                <?php endif; ?>
                <div class="story-body">
                    <?= nl2br(storyDetailEscape($story['content'] ?? ''), false) ?>
                </div>
            </article>
        </main>
    <?php else: ?>
        <main class="story-content">
            <div class="container">
                <div class="story-empty" role="<?= $pageError !== '' ? 'alert' : 'status' ?>">
                    <i class="bi <?= $pageError !== '' ? 'bi-exclamation-circle' : 'bi-journal-x' ?>" aria-hidden="true"></i>
                    <h1 class="h4 text-dark">
                        <?= $pageError !== '' ? 'Story unavailable' : 'Story not found' ?>
                    </h1>
                    <p class="mb-4">
                        <?= storyDetailEscape(
                            $pageError !== ''
                                ? $pageError
                                : 'This story may have been removed, expired, or is no longer published.'
                        ) ?>
                    </p>
                    <a class="btn btn-primary" href="stories.php">
                        Browse all stories
                    </a>
                </div>
            </div>
        </main>
    <?php endif; ?>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
