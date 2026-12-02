<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function storyEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function storyImageUrl($image)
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

function storyExcerpt(array $story, $limit = 180)
{
    $text = trim(strip_tags((string)($story['excerpt'] ?? '')));

    if ($text === '') {
        $text = trim(strip_tags((string)($story['content'] ?? '')));
    }

    $text = preg_replace('/\s+/', ' ', $text);

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, '...', 'UTF-8');
    }

    return strlen($text) > $limit
        ? substr($text, 0, $limit - 3) . '...'
        : $text;
}

function storyDate($date)
{
    $timestamp = strtotime((string)$date);

    return $timestamp === false
        ? 'Date unavailable'
        : date('M j, Y', $timestamp);
}

$searchParam = $_GET['q'] ?? '';
$search = is_string($searchParam) ? trim($searchParam) : '';
$search = function_exists('mb_substr')
    ? mb_substr($search, 0, 100, 'UTF-8')
    : substr($search, 0, 100);

$pageParam = $_GET['page'] ?? '1';
$page = is_string($pageParam) || is_int($pageParam)
    ? filter_var(
        $pageParam,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    )
    : false;
$page = $page === false ? 1 : $page;
$perPage = 9;
$stories = [];
$totalStories = 0;
$totalPages = 1;
$pageError = '';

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

try {
    $where = "type = 'story'
              AND status = 'published'
              AND (published_at IS NULL OR published_at <= NOW())
              AND (expires_at IS NULL OR expires_at >= NOW())";
    $params = [];

    if ($search !== '') {
        $where .= ' AND (title LIKE :title_search OR excerpt LIKE :excerpt_search)';
        $like = '%' . $search . '%';
        $params['title_search'] = $like;
        $params['excerpt_search'] = $like;
    }

    $countStmt = $pdo->prepare("SELECT COUNT(*) FROM contents WHERE {$where}");
    $countStmt->execute($params);
    $totalStories = (int)$countStmt->fetchColumn();
    $totalPages = max(1, (int)ceil($totalStories / $perPage));
    $page = min($page, $totalPages);
    $offset = ($page - 1) * $perPage;

    $stmt = $pdo->prepare(
        "SELECT id, title, slug, excerpt, content, featured_image,
                created_at, published_at
         FROM contents
         WHERE {$where}
         ORDER BY COALESCE(published_at, created_at) DESC, id DESC
         LIMIT :limit OFFSET :offset"
    );

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();
    $stories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Stories page query error: ' . $exception->getMessage());
    http_response_code(500);
    $pageError = 'Stories could not be loaded right now. Please try again later.';
}

$pageTitle = $pageError !== ''
    ? 'Stories unavailable'
    : ($search !== '' ? 'Search Stories' : 'Stories');
$pageDescription = 'Personal stories and experiences from ' . $ownerName . '.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= storyEscape($pageTitle) ?> | <?= storyEscape($siteName) ?></title>
    <meta name="description" content="<?= storyEscape($pageDescription) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --stories-primary: #6757e8;
            --stories-ink: #172033;
            --stories-muted: #748096;
            --stories-border: #e9edf4;
            --stories-surface: #f6f7fb;
        }

        body {
            color: var(--stories-ink);
            background: var(--stories-surface);
            font-family: 'DM Sans', sans-serif;
        }

        .stories-hero {
            padding: 72px 0 52px;
            background: linear-gradient(135deg, #fff, #f1efff);
            border-bottom: 1px solid var(--stories-border);
        }

        .stories-eyebrow {
            color: var(--stories-primary);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .stories-hero h1 {
            margin: 12px 0;
            font-family: Manrope, sans-serif;
            font-size: clamp(2.2rem, 5vw, 3.5rem);
            font-weight: 800;
            letter-spacing: -.05em;
        }

        .stories-hero p {
            max-width: 650px;
            margin: 0;
            color: var(--stories-muted);
        }

        .stories-content {
            padding: 46px 0 76px;
        }

        .story-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--stories-border);
            border-radius: 17px;
            background: #fff;
            box-shadow: 0 6px 24px rgba(23, 32, 51, .04);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .story-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 34px rgba(23, 32, 51, .09);
        }

        .story-image,
        .story-image-placeholder {
            display: grid;
            width: 100%;
            height: 220px;
            place-items: center;
            object-fit: cover;
            background: #eeebff;
            color: var(--stories-primary);
        }

        .story-image-placeholder i {
            font-size: 3rem;
        }

        .story-body {
            padding: 23px;
        }

        .story-date {
            margin-bottom: 10px;
            color: var(--stories-muted);
            font-size: .82rem;
        }

        .story-title {
            margin-bottom: 10px;
            font-family: Manrope, sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
            line-height: 1.4;
        }

        .story-title a {
            color: var(--stories-ink);
            text-decoration: none;
        }

        .story-title a:hover,
        .story-read-link:hover {
            color: var(--stories-primary);
        }

        .story-excerpt {
            color: var(--stories-muted);
            line-height: 1.65;
        }

        .story-read-link {
            color: var(--stories-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .stories-empty {
            padding: 60px 20px;
            border: 1px dashed #d8ddeb;
            border-radius: 17px;
            background: #fff;
            color: var(--stories-muted);
            text-align: center;
        }

        .stories-empty i {
            display: block;
            margin-bottom: 14px;
            color: #a7afbf;
            font-size: 2.5rem;
        }

        .stories-search {
            max-width: 460px;
        }

        .stories-search .btn {
            border-color: var(--stories-primary);
            background: var(--stories-primary);
        }

        .pagination .page-link {
            color: var(--stories-primary);
        }

        .pagination .active .page-link {
            border-color: var(--stories-primary);
            background: var(--stories-primary);
            color: #fff;
        }

        @media (max-width: 575px) {
            .stories-hero {
                padding: 54px 0 40px;
            }

            .story-image,
            .story-image-placeholder {
                height: 190px;
            }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <header class="stories-hero">
        <div class="container">
            <div class="stories-eyebrow">Personal reflections</div>
            <h1><?= $search !== '' ? 'Search Stories' : 'Stories' ?></h1>
            <p>
                Experiences, lessons, and moments from <?= storyEscape($ownerName) ?>.
                <?= $heroSubtitle !== '' ? storyEscape($heroSubtitle) : '' ?>
            </p>
        </div>
    </header>

    <main class="stories-content">
        <div class="container">
            <?php if ($pageError !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= storyEscape($pageError) ?>
                </div>
            <?php else: ?>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <p class="text-secondary mb-0">
                        <?= number_format($totalStories) ?>
                        <?= $totalStories === 1 ? 'story' : 'stories' ?>
                        <?= $search !== '' ? 'matching your search' : 'published' ?>
                    </p>
                    <form
                        class="input-group stories-search"
                        method="get"
                        action="stories.php"
                        role="search"
                    >
                        <input
                            class="form-control"
                            type="search"
                            name="q"
                            value="<?= storyEscape($search) ?>"
                            maxlength="100"
                            placeholder="Search stories"
                            aria-label="Search stories"
                        >
                        <button class="btn btn-primary" type="submit">
                            <i class="bi bi-search me-1" aria-hidden="true"></i>
                            Search
                        </button>
                        <?php if ($search !== ''): ?>
                            <a class="btn btn-outline-secondary" href="stories.php">
                                Clear
                            </a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (!$stories): ?>
                    <div class="stories-empty">
                        <i class="bi bi-journal-richtext" aria-hidden="true"></i>
                        <h2 class="h5 text-dark">No stories found</h2>
                        <p class="mb-0">
                            <?= $search !== ''
                                ? 'Try another search phrase.'
                                : 'Published stories will appear here.' ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($stories as $story): ?>
                            <?php
                            $storyImage = storyImageUrl($story['featured_image'] ?? '');
                            $storySlug = (string)($story['slug'] ?? '');
                            $storyPublishedDate = $story['published_at']
                                ?: ($story['created_at'] ?? '');
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="story-card">
                                    <a
                                        href="story-details.php?slug=<?= rawurlencode($storySlug) ?>"
                                        aria-label="Read <?= storyEscape($story['title']) ?>"
                                    >
                                        <?php if ($storyImage !== ''): ?>
                                            <img
                                                class="story-image"
                                                src="<?= storyEscape($storyImage) ?>"
                                                alt="<?= storyEscape($story['title']) ?>"
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <div class="story-image-placeholder" aria-hidden="true">
                                                <i class="bi bi-journal-text"></i>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                    <div class="story-body">
                                        <div class="story-date">
                                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i>
                                            <?= storyEscape(storyDate($storyPublishedDate)) ?>
                                        </div>
                                        <h2 class="story-title">
                                            <a href="story-details.php?slug=<?= rawurlencode($storySlug) ?>">
                                                <?= storyEscape($story['title']) ?>
                                            </a>
                                        </h2>
                                        <p class="story-excerpt">
                                            <?= storyEscape(storyExcerpt($story)) ?>
                                        </p>
                                        <a
                                            class="story-read-link"
                                            href="story-details.php?slug=<?= rawurlencode($storySlug) ?>"
                                        >
                                            Read story
                                            <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-5" aria-label="Story pages">
                            <ul class="pagination justify-content-center">
                                <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                                    <li class="page-item <?= $pageNumber === $page ? 'active' : '' ?>">
                                        <a
                                            class="page-link"
                                            href="stories.php?<?= storyEscape(http_build_query(array_filter([
                                                'q' => $search,
                                                'page' => $pageNumber,
                                            ], static function ($value) {
                                                return $value !== '';
                                            }))) ?>"
                                            <?= $pageNumber === $page ? 'aria-current="page"' : '' ?>
                                        >
                                            <?= $pageNumber ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
