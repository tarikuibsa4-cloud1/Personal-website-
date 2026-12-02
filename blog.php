<?php
require_once __DIR__ . '/includes/database.php';

function blogEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function blogImageUrl($image)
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

function blogExcerpt(array $post, $limit = 190)
{
    $text = trim(strip_tags((string)($post['excerpt'] ?? '')));

    if ($text === '') {
        $text = trim(strip_tags((string)($post['content'] ?? '')));
    }

    $text = preg_replace('/\s+/', ' ', $text);

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($text, 0, $limit, '…', 'UTF-8');
    }

    return strlen($text) > $limit
        ? substr($text, 0, $limit - 3) . '...'
        : $text;
}

function blogDate($date)
{
    $timestamp = strtotime((string)$date);

    return $timestamp === false ? 'Date unavailable' : date('M j, Y', $timestamp);
}

$slugParam = $_GET['slug'] ?? '';
$searchParam = $_GET['q'] ?? '';
$slug = is_string($slugParam) ? trim($slugParam) : '';
$search = is_string($searchParam) ? trim($searchParam) : '';
$search = function_exists('mb_substr')
    ? mb_substr($search, 0, 100, 'UTF-8')
    : substr($search, 0, 100);

$page = filter_var(
    $_GET['page'] ?? 1,
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1]]
);
$page = $page === false ? 1 : $page;
$perPage = 9;
$posts = [];
$article = null;
$totalPosts = 0;
$totalPages = 1;
$pageError = '';

$settings = [];
try {
    $settings = $pdo->query(
        "SELECT setting_key, setting_value
         FROM settings
         WHERE setting_key IN
            ('site_name', 'owner_name', 'hero_subtitle', 'github', 'linkedin', 'facebook', 'telegram')"
    )->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    error_log('Blog settings query error: ' . $e->getMessage());
}

$siteName = $settings['site_name']
    ?? (defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio');
$ownerName = $settings['owner_name'] ?? $siteName;
$heroSubtitle = $settings['hero_subtitle'] ?? '';
$footerSocialLinks = [];

foreach ([
    'github' => ['icon' => 'bi-github', 'label' => 'GitHub'],
    'linkedin' => ['icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
    'facebook' => ['icon' => 'bi-facebook', 'label' => 'Facebook'],
    'telegram' => ['icon' => 'bi-telegram', 'label' => 'Telegram']
] as $key => $social) {
    $url = trim((string)($settings[$key] ?? ''));
    $scheme = strtolower((string)parse_url($url, PHP_URL_SCHEME));

    if (
        filter_var($url, FILTER_VALIDATE_URL) &&
        in_array($scheme, ['http', 'https'], true)
    ) {
        $footerSocialLinks[] = [
            'url' => $url,
            'icon' => $social['icon'],
            'label' => $social['label']
        ];
    }
}

try {
    if ($slug !== '') {
        $stmt = $pdo->prepare(
            "SELECT *
             FROM contents
             WHERE type = 'blog'
               AND status = 'published'
               AND slug = ?
               AND (expires_at IS NULL OR expires_at >= NOW())
             LIMIT 1"
        );
        $stmt->execute([$slug]);
        $article = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

        if ($article === null) {
            http_response_code(404);
        }
    } else {
        $where = "type = 'blog'
                  AND status = 'published'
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
        $totalPosts = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($totalPosts / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT *
             FROM contents
             WHERE {$where}
             ORDER BY created_at DESC
             LIMIT :limit OFFSET :offset"
        );

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    error_log('Blog content query error: ' . $e->getMessage());
    http_response_code(500);
    $pageError = 'Blog posts could not be loaded right now. Please try again later.';
}

$pageTitle = $pageError !== ''
    ? 'Blog unavailable'
    : ($article
        ? (string)$article['title']
        : ($slug !== ''
            ? 'Article not found'
            : ($search !== '' ? 'Search results' : 'Blog')));
$pageDescription = $article
    ? blogExcerpt($article, 160)
    : 'Articles, notes, and ideas from ' . $ownerName . '.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= blogEscape($pageTitle) ?> | <?= blogEscape($siteName) ?></title>
    <meta name="description" content="<?= blogEscape($pageDescription) ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --blog-primary: #6757e8;
            --blog-ink: #172033;
            --blog-muted: #748096;
            --blog-border: #e9edf4;
            --blog-surface: #f6f7fb;
        }

        body {
            color: var(--blog-ink);
            font-family: 'DM Sans', sans-serif;
        }

        .blog-nav {
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--blog-border);
        }

        .blog-brand {
            color: var(--blog-ink);
            font-family: Manrope, sans-serif;
            font-weight: 800;
        }

        .blog-nav .nav-link {
            color: var(--blog-muted);
            font-weight: 600;
        }

        .blog-nav .nav-link:hover,
        .blog-nav .nav-link.active {
            color: var(--blog-primary);
        }

        .blog-hero {
            padding: 82px 0 62px;
            background:
                radial-gradient(circle at 85% 20%, rgba(103,87,232,.16), transparent 28%),
                linear-gradient(135deg, #f8f9ff, #f2f3fb);
        }

        .eyebrow {
            color: var(--blog-primary);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .blog-hero h1 {
            margin: 12px 0;
            font-family: Manrope, sans-serif;
            font-size: clamp(2.4rem, 6vw, 4rem);
            font-weight: 800;
            letter-spacing: -.05em;
        }

        .blog-hero p {
            max-width: 620px;
            color: var(--blog-muted);
            font-size: 1.05rem;
        }

        .blog-content {
            min-height: 48vh;
            padding: 54px 0 80px;
        }

        .blog-search {
            max-width: 460px;
        }

        .blog-search .form-control,
        .blog-search .btn {
            min-height: 46px;
        }

        .blog-search .form-control:focus {
            border-color: var(--blog-primary);
            box-shadow: 0 0 0 .2rem rgba(103,87,232,.12);
        }

        .post-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--blog-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(23,32,51,.045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .post-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(23,32,51,.1);
        }

        .post-image,
        .post-image-placeholder {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .post-image-placeholder {
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #6655e8, #a17cf6);
            color: #fff;
            font-size: 2.5rem;
        }

        .post-body {
            padding: 23px;
        }

        .post-date {
            color: var(--blog-muted);
            font-size: .82rem;
        }

        .post-title {
            margin: 10px 0;
            font-family: Manrope, sans-serif;
            font-size: 1.25rem;
            font-weight: 750;
            line-height: 1.4;
        }

        .post-title a {
            color: var(--blog-ink);
            text-decoration: none;
        }

        .post-title a:hover {
            color: var(--blog-primary);
        }

        .post-excerpt {
            color: var(--blog-muted);
            line-height: 1.7;
        }

        .read-link {
            color: var(--blog-primary);
            font-weight: 700;
            text-decoration: none;
        }

        .article-content {
            color: #344055;
            font-size: 1.05rem;
            line-height: 1.9;
            overflow-wrap: anywhere;
        }

        .article-image {
            display: block;
            width: 100%;
            max-height: 520px;
            margin: 24px auto 34px;
            border-radius: 18px;
            object-fit: cover;
        }

        .blog-comments {
            max-width: 900px;
            margin: 42px auto 0;
            padding-top: 30px;
            border-top: 1px solid var(--blog-border);
        }

        .blog-comment {
            padding: 18px;
            border: 1px solid var(--blog-border);
            border-radius: 12px;
            background: #fff;
        }

        .blog-comment-body {
            margin: 10px 0 0;
            color: #344055;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
        }

        .comment-honeypot {
            position: absolute;
            left: -10000px;
            width: 1px;
            height: 1px;
            overflow: hidden;
        }

        .empty-state {
            padding: 64px 20px;
            border: 1px dashed #d8ddeb;
            border-radius: 18px;
            color: var(--blog-muted);
            text-align: center;
        }

        .empty-state i {
            display: block;
            margin-bottom: 14px;
            color: #a7afbf;
            font-size: 2.5rem;
        }

        .pagination .page-link {
            color: var(--blog-primary);
        }

        .pagination .active .page-link {
            border-color: var(--blog-primary);
            background: var(--blog-primary);
            color: #fff;
        }

        @media (max-width: 575px) {
            .blog-hero {
                padding: 58px 0 44px;
            }

            .post-image,
            .post-image-placeholder {
                height: 190px;
            }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <?php if ($pageError !== ''): ?>
        <main class="blog-content">
            <div class="container">
                <div class="alert alert-danger" role="alert">
                    <?= blogEscape($pageError) ?>
                </div>
            </div>
        </main>
    <?php elseif ($article): ?>
        <header class="blog-hero">
            <div class="container">
                <a class="read-link" href="blog.php">
                    <i class="bi bi-arrow-left me-1"></i> Back to all articles
                </a>
                <div class="eyebrow mt-4">From the blog</div>
                <h1><?= blogEscape($article['title']) ?></h1>
                <p class="mb-0"><?= blogEscape(blogDate($article['created_at'] ?? '')) ?></p>
            </div>
        </header>

        <main class="blog-content">
            <article class="container" style="max-width: 900px">
                <?php
                $articleImage = blogImageUrl(
                    $article['featured_image'] ?? ($article['image'] ?? '')
                );
                ?>
                <?php if ($articleImage !== ''): ?>
                    <img class="article-image" src="<?= blogEscape($articleImage) ?>" alt="<?= blogEscape($article['title']) ?>">
                <?php endif; ?>
                <?php if (!empty($article['excerpt'])): ?>
                    <p class="lead text-secondary mb-4"><?= blogEscape($article['excerpt']) ?></p>
                <?php endif; ?>
                <div class="article-content"><?= nl2br(blogEscape($article['content'] ?? '')) ?></div>
            </article>
            <section
                class="container blog-comments"
                id="blogComments"
                data-slug="<?= blogEscape($article['slug']) ?>"
                aria-labelledby="blogCommentsTitle"
            >
                <h2 class="h4 mb-3" id="blogCommentsTitle">
                    Comments (<span id="blogCommentCount">0</span>)
                </h2>
                <div class="d-grid gap-3" id="blogCommentsList" aria-live="polite">
                    <p class="text-secondary">Loading comments…</p>
                </div>

                <div class="mt-4">
                    <h3 class="h5">Leave a comment</h3>
                    <p class="small text-secondary">
                        Comments are reviewed before they appear publicly. Please do not include sensitive information.
                    </p>
                    <form id="blogCommentForm">
                        <input type="hidden" name="csrf_token" value="">
                        <div class="comment-honeypot" aria-hidden="true">
                            <label for="blogCommentWebsite">Leave this field empty</label>
                            <input
                                type="text"
                                id="blogCommentWebsite"
                                name="website"
                                tabindex="-1"
                                autocomplete="off"
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="blogCommentName">Name</label>
                            <input
                                class="form-control"
                                type="text"
                                id="blogCommentName"
                                name="author_name"
                                maxlength="80"
                                autocomplete="name"
                                required
                            >
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="blogCommentBody">Comment</label>
                            <textarea
                                class="form-control"
                                id="blogCommentBody"
                                name="comment"
                                rows="4"
                                maxlength="2000"
                                required
                            ></textarea>
                        </div>
                        <button class="btn btn-primary" id="blogCommentSubmit" type="submit" disabled>
                            Submit comment
                        </button>
                        <p class="small mt-3 mb-0" id="blogCommentStatus" role="status"></p>
                    </form>
                </div>
            </section>
        </main>
    <?php elseif ($slug !== ''): ?>
        <main class="blog-content">
            <div class="container">
                <div class="empty-state">
                    <i class="bi bi-file-earmark-x"></i>
                    <h1 class="h4 text-dark">Article not found</h1>
                    <p class="mb-3">This article may have been removed or is no longer published.</p>
                    <a class="btn btn-primary" href="blog.php" style="background:var(--blog-primary);border-color:var(--blog-primary)">
                        Browse all articles
                    </a>
                </div>
            </div>
        </main>
    <?php else: ?>
        <header class="blog-hero">
            <div class="container">
                <div class="eyebrow">Ideas &amp; articles</div>
                <h1><?= $search !== '' ? 'Search the blog' : 'The Blog' ?></h1>
                <p class="mb-0">
                    Articles, notes, and ideas from <?= blogEscape($ownerName) ?>.
                </p>
            </div>
        </header>

        <main class="blog-content">
            <div class="container">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <p class="text-secondary mb-0">
                        <?= number_format($totalPosts) ?>
                        <?= $totalPosts === 1 ? 'article' : 'articles' ?>
                        <?= $search !== '' ? ' matching your search' : ' published' ?>
                    </p>
                    <form class="input-group blog-search" method="get" action="blog.php" role="search">
                        <input class="form-control" type="search" name="q" value="<?= blogEscape($search) ?>" maxlength="100" placeholder="Search articles" aria-label="Search articles">
                        <button class="btn btn-primary" type="submit" style="background:var(--blog-primary);border-color:var(--blog-primary)">
                            <i class="bi bi-search me-1"></i> Search
                        </button>
                        <?php if ($search !== ''): ?>
                            <a class="btn btn-outline-secondary" href="blog.php" aria-label="Clear search">Clear</a>
                        <?php endif; ?>
                    </form>
                </div>

                <?php if (!$posts): ?>
                    <div class="empty-state">
                        <i class="bi bi-journal-text"></i>
                        <h2 class="h5 text-dark">No articles found</h2>
                        <p class="mb-0">
                            <?= $search !== ''
                                ? 'Try another search phrase.'
                                : 'Published articles will appear here.' ?>
                        </p>
                    </div>
                <?php else: ?>
                    <div class="row g-4">
                        <?php foreach ($posts as $post): ?>
                            <?php
                            $postImage = blogImageUrl(
                                $post['featured_image'] ?? ($post['image'] ?? '')
                            );
                            $postSlug = (string)($post['slug'] ?? '');
                            ?>
                            <div class="col-md-6 col-lg-4">
                                <article class="post-card">
                                    <a href="blog-details.php?slug=<?= rawurlencode($postSlug) ?>" aria-label="Read <?= blogEscape($post['title']) ?>">
                                        <?php if ($postImage !== ''): ?>
                                            <img class="post-image" src="<?= blogEscape($postImage) ?>" alt="<?= blogEscape($post['title']) ?>" loading="lazy">
                                        <?php else: ?>
                                            <div class="post-image-placeholder" aria-hidden="true">
                                                <i class="bi bi-journal-richtext"></i>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                    <div class="post-body">
                                        <div class="post-date">
                                            <i class="bi bi-calendar3 me-1"></i>
                                            <?= blogEscape(blogDate($post['created_at'] ?? '')) ?>
                                        </div>
                                        <h2 class="post-title">
                                            <a href="blog-details.php?slug=<?= rawurlencode($postSlug) ?>">
                                                <?= blogEscape($post['title']) ?>
                                            </a>
                                        </h2>
                                        <p class="post-excerpt"><?= blogEscape(blogExcerpt($post)) ?></p>
                                        <a class="read-link" href="blog-details.php?slug=<?= rawurlencode($postSlug) ?>">
                                            Read article <i class="bi bi-arrow-right ms-1"></i>
                                        </a>
                                    </div>
                                </article>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($totalPages > 1): ?>
                        <nav class="mt-5" aria-label="Blog pages">
                            <ul class="pagination justify-content-center">
                                <?php for ($pageNumber = 1; $pageNumber <= $totalPages; $pageNumber++): ?>
                                    <li class="page-item <?= $pageNumber === $page ? 'active' : '' ?>">
                                        <a class="page-link" href="blog.php?<?= http_build_query(array_filter([
                                            'q' => $search,
                                            'page' => $pageNumber
                                        ], static function ($value) {
                                            return $value !== '';
                                        })) ?>" <?= $pageNumber === $page ? 'aria-current="page"' : '' ?>>
                                            <?= $pageNumber ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </main>
    <?php endif; ?>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <?php if ($article): ?>
        <script>
        (function () {
            const section = document.getElementById('blogComments');
            const form = document.getElementById('blogCommentForm');
            const commentsList = document.getElementById('blogCommentsList');
            const commentCount = document.getElementById('blogCommentCount');
            const status = document.getElementById('blogCommentStatus');
            const submitButton = document.getElementById('blogCommentSubmit');
            const csrfInput = form && form.querySelector('[name="csrf_token"]');
            const nameInput = document.getElementById('blogCommentName');
            const bodyInput = document.getElementById('blogCommentBody');
            const websiteInput = document.getElementById('blogCommentWebsite');

            if (!section || !form || !commentsList || !commentCount || !status ||
                !submitButton || !csrfInput || !nameInput || !bodyInput || !websiteInput) {
                return;
            }

            const slug = section.dataset.slug;
            const endpoint = 'api/comments.php';

            function setStatus(message, isError) {
                status.textContent = message;
                status.className = 'small mt-3 mb-0 ' + (isError ? 'text-danger' : 'text-success');
            }

            function renderComments(comments) {
                commentsList.replaceChildren();
                commentCount.textContent = String(comments.length);

                if (comments.length === 0) {
                    const empty = document.createElement('p');
                    empty.className = 'text-secondary';
                    empty.textContent = 'No comments yet. Be the first to comment.';
                    commentsList.appendChild(empty);
                    return;
                }

                comments.forEach(function (comment) {
                    const item = document.createElement('article');
                    item.className = 'blog-comment';

                    const heading = document.createElement('div');
                    heading.className = 'd-flex justify-content-between flex-wrap gap-2';

                    const author = document.createElement('strong');
                    author.textContent = comment.author_name;
                    heading.appendChild(author);

                    const date = document.createElement('time');
                    date.className = 'small text-secondary';
                    date.textContent = comment.created_label;
                    heading.appendChild(date);

                    const body = document.createElement('p');
                    body.className = 'blog-comment-body';
                    body.textContent = comment.body;

                    item.appendChild(heading);
                    item.appendChild(body);
                    commentsList.appendChild(item);
                });
            }

            async function loadComments() {
                const response = await fetch(endpoint + '?slug=' + encodeURIComponent(slug), {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin',
                    cache: 'no-store'
                });
                const result = await response.json();

                if (!response.ok || !result.success ||
                    typeof result.csrf_token !== 'string' ||
                    !Array.isArray(result.comments)) {
                    throw new Error(result.message || 'Comments could not be loaded.');
                }

                csrfInput.value = result.csrf_token;
                renderComments(result.comments);
                submitButton.disabled = false;
            }

            form.addEventListener('submit', async function (event) {
                event.preventDefault();
                if (submitButton.disabled) {
                    return;
                }

                submitButton.disabled = true;
                setStatus('Submitting comment…', false);

                try {
                    const response = await fetch(endpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },
                        credentials: 'same-origin',
                        body: JSON.stringify({
                            slug: slug,
                            csrf_token: csrfInput.value,
                            author_name: nameInput.value,
                            comment: bodyInput.value,
                            website: websiteInput.value
                        })
                    });
                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Your comment could not be submitted.');
                    }

                    nameInput.value = '';
                    bodyInput.value = '';
                    websiteInput.value = '';
                    setStatus(result.message, false);
                } catch (error) {
                    setStatus(
                        error instanceof Error ? error.message : 'Your comment could not be submitted.',
                        true
                    );
                } finally {
                    submitButton.disabled = false;
                }
            });

            loadComments().catch(function (error) {
                commentsList.textContent = error instanceof Error
                    ? error.message
                    : 'Comments could not be loaded.';
                submitButton.disabled = true;
            });
        })();
        </script>
    <?php endif; ?>
</body>
</html>