<?php
if (session_status() === PHP_SESSION_NONE) {
    $isSecure = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => $isSecure,
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}

require_once __DIR__ . '/includes/database.php';

function forumEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function forumTextLength($value)
{
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}

if (empty($_SESSION['forum_csrf'])) {
    $_SESSION['forum_csrf'] = bin2hex(random_bytes(32));
}

$siteName = defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio';
$ownerName = $siteName;
$heroSubtitle = '';
$footerSocialLinks = [];
$csrfToken = $_SESSION['forum_csrf'];
$errors = [];
$pageError = '';
$forumAvailable = true;
$topic = null;
$topics = [];
$replies = [];
$notice = '';
$oldName = '';
$oldTitle = '';
$oldBody = '';
$oldReplyBody = '';

if (isset($_SESSION['forum_notice']) && is_string($_SESSION['forum_notice'])) {
    $notice = $_SESSION['forum_notice'];
    unset($_SESSION['forum_notice']);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (
        !is_string($postedToken) ||
        !is_string($csrfToken) ||
        !hash_equals($csrfToken, $postedToken)
    ) {
        http_response_code(403);
        $errors[] = 'Security verification failed. Refresh the page and try again.';
    } else {
        $action = $_POST['action'] ?? '';
        $oldName = is_string($_POST['author_name'] ?? null) ? trim($_POST['author_name']) : '';
        $oldTitle = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
        $oldBody = is_string($_POST['body'] ?? null) ? trim($_POST['body']) : '';
        $oldReplyBody = is_string($_POST['reply_body'] ?? null) ? trim($_POST['reply_body']) : '';
        $lastSubmission = (int)($_SESSION['forum_last_submission'] ?? 0);

        if (time() - $lastSubmission < 15) {
            $errors[] = 'Please wait a few seconds before submitting again.';
        } elseif ($action === 'topic') {
            if (forumTextLength($oldName) < 2 || forumTextLength($oldName) > 80) {
                $errors[] = 'Your display name must be between 2 and 80 characters.';
            }
            if (forumTextLength($oldTitle) < 5 || forumTextLength($oldTitle) > 180) {
                $errors[] = 'The discussion title must be between 5 and 180 characters.';
            }
            if (forumTextLength($oldBody) < 10 || forumTextLength($oldBody) > 5000) {
                $errors[] = 'Your discussion must be between 10 and 5,000 characters.';
            }

            if (!$errors) {
                try {
                    $stmt = $pdo->prepare(
                        'INSERT INTO forum_topics (title, body, author_name)
                         VALUES (:title, :body, :author_name)'
                    );
                    $stmt->execute([
                        ':title' => $oldTitle,
                        ':body' => $oldBody,
                        ':author_name' => $oldName
                    ]);
                    $_SESSION['forum_last_submission'] = time();
                    $_SESSION['forum_notice'] = 'Your discussion was submitted and will appear after administrator approval.';
                    header('Location: forum.php', true, 303);
                    exit;
                } catch (PDOException $exception) {
                    error_log('Forum topic submission error: ' . $exception->getMessage());
                    http_response_code(503);
                    $forumAvailable = false;
                    $pageError = 'The discussion forum is unavailable. Apply database/migrations/008_public_forum.sql and try again.';
                }
            }
        } elseif ($action === 'reply') {
            $replyTopicId = filter_var(
                $_POST['topic_id'] ?? null,
                FILTER_VALIDATE_INT,
                ['options' => ['min_range' => 1]]
            );

            if (!$replyTopicId) {
                $errors[] = 'Choose a valid discussion before replying.';
            }
            if (forumTextLength($oldName) < 2 || forumTextLength($oldName) > 80) {
                $errors[] = 'Your display name must be between 2 and 80 characters.';
            }
            if (forumTextLength($oldReplyBody) < 2 || forumTextLength($oldReplyBody) > 3000) {
                $errors[] = 'Your reply must be between 2 and 3,000 characters.';
            }

            if (!$errors) {
                try {
                    $checkTopic = $pdo->prepare(
                        "SELECT id FROM forum_topics
                         WHERE id = ? AND status = 'published'
                         LIMIT 1"
                    );
                    $checkTopic->execute([$replyTopicId]);

                    if (!$checkTopic->fetchColumn()) {
                        http_response_code(404);
                        $errors[] = 'That discussion is not available for replies.';
                    } else {
                        $stmt = $pdo->prepare(
                            'INSERT INTO forum_replies (topic_id, body, author_name)
                             VALUES (:topic_id, :body, :author_name)'
                        );
                        $stmt->execute([
                            ':topic_id' => $replyTopicId,
                            ':body' => $oldReplyBody,
                            ':author_name' => $oldName
                        ]);
                        $_SESSION['forum_last_submission'] = time();
                        $_SESSION['forum_notice'] = 'Your reply was submitted and will appear after administrator approval.';
                        header('Location: forum.php?topic=' . $replyTopicId, true, 303);
                        exit;
                    }
                } catch (PDOException $exception) {
                    error_log('Forum reply submission error: ' . $exception->getMessage());
                    http_response_code(503);
                    $forumAvailable = false;
                    $pageError = 'The discussion forum is unavailable. Apply database/migrations/008_public_forum.sql and try again.';
                }
            }
        } else {
            $errors[] = 'Choose a valid forum action.';
        }
    }
}

$requestedTopic = $_GET['topic'] ?? '';
$requestedTopicId = null;
if ($requestedTopic !== '') {
    $requestedTopicId = filter_var(
        $requestedTopic,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );
    if (!$requestedTopicId) {
        http_response_code(404);
    }
}

if ($forumAvailable) {
    try {
        if ($requestedTopicId) {
            $stmt = $pdo->prepare(
                "SELECT id, title, body, author_name, created_at
                 FROM forum_topics
                 WHERE id = ? AND status = 'published'
                 LIMIT 1"
            );
            $stmt->execute([$requestedTopicId]);
            $topic = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;

            if (!$topic) {
                http_response_code(404);
            } else {
                $stmt = $pdo->prepare(
                    "SELECT author_name, body, created_at
                     FROM forum_replies
                     WHERE topic_id = ? AND status = 'published'
                     ORDER BY created_at ASC
                     LIMIT 100"
                );
                $stmt->execute([$requestedTopicId]);
                $replies = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }
        } else {
            $topics = $pdo->query(
                "SELECT t.id, t.title, t.body, t.author_name, t.created_at,
                    (SELECT COUNT(*) FROM forum_replies r
                     WHERE r.topic_id = t.id AND r.status = 'published') AS reply_count
                 FROM forum_topics t
                 WHERE t.status = 'published'
                 ORDER BY t.created_at DESC
                 LIMIT 50"
            )->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch (PDOException $exception) {
        error_log('Forum page load error: ' . $exception->getMessage());
        http_response_code(503);
        $forumAvailable = false;
        $pageError = 'The discussion forum is unavailable. Apply database/migrations/008_public_forum.sql and try again.';
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forum discussions | <?= forumEscape($siteName) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; flex-direction: column; background: #f6f7fb; color: #172033; font-family: 'DM Sans', sans-serif; }
        .forum-main { flex: 1; padding: 48px 0 72px; }
        .forum-heading { margin-bottom: 28px; }
        .forum-heading h1, .forum-card h2 { font-family: Manrope, sans-serif; font-weight: 800; }
        .forum-card { border: 1px solid #e9edf4; border-radius: 16px; background: #fff; box-shadow: 0 8px 26px rgba(23,32,51,.04); }
        .forum-content { white-space: pre-wrap; overflow-wrap: anywhere; line-height: 1.7; }
        .forum-muted { color: #748096; font-size: .9rem; }
        .forum-card .btn-primary { border-color: #6757e8; background: #6757e8; }
        .forum-card .btn-primary:hover { border-color: #5545d2; background: #5545d2; }
    </style>
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<main class="forum-main">
    <div class="container">
        <header class="forum-heading">
            <p class="text-uppercase fw-bold text-primary mb-2">Community</p>
            <h1 class="display-5 mb-2">Forum discussions</h1>
            <p class="forum-muted mb-0">Share questions and ideas. New topics and replies are reviewed before they appear publicly.</p>
        </header>

        <?php if ($notice !== ''): ?>
            <div class="alert alert-success" role="status"><?= forumEscape($notice) ?></div>
        <?php endif; ?>
        <?php if ($pageError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= forumEscape($pageError) ?></div>
        <?php endif; ?>
        <?php foreach ($errors as $error): ?>
            <div class="alert alert-warning" role="alert"><?= forumEscape($error) ?></div>
        <?php endforeach; ?>

        <div class="row g-4 align-items-start">
            <div class="<?= $topic ? 'col-lg-8' : 'col-lg-7' ?>">
                <?php if ($topic): ?>
                    <article class="forum-card p-4 p-md-5 mb-4">
                        <a class="small text-decoration-none" href="forum.php">
                            <i class="bi bi-arrow-left" aria-hidden="true"></i> All discussions
                        </a>
                        <h2 class="h3 mt-3 mb-2"><?= forumEscape($topic['title']) ?></h2>
                        <p class="forum-muted mb-3">
                            By <?= forumEscape($topic['author_name']) ?>
                            · <time datetime="<?= forumEscape($topic['created_at']) ?>"><?= forumEscape($topic['created_at']) ?></time>
                        </p>
                        <div class="forum-content"><?= forumEscape($topic['body']) ?></div>
                    </article>

                    <section class="forum-card p-4 p-md-5">
                        <h2 class="h5 mb-4">Replies (<?= count($replies) ?>)</h2>
                        <?php if (!$replies): ?>
                            <p class="forum-muted">No approved replies yet. Be the first to respond.</p>
                        <?php else: ?>
                            <?php foreach ($replies as $reply): ?>
                                <article class="border-bottom pb-3 mb-3">
                                    <p class="forum-muted mb-2">
                                        <?= forumEscape($reply['author_name']) ?>
                                        · <time datetime="<?= forumEscape($reply['created_at']) ?>"><?= forumEscape($reply['created_at']) ?></time>
                                    </p>
                                    <div class="forum-content"><?= forumEscape($reply['body']) ?></div>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </section>
                <?php elseif ($requestedTopic !== '' && $forumAvailable): ?>
                    <div class="alert alert-warning" role="status">
                        This discussion is not available. It may still be awaiting approval.
                    </div>
                    <a href="forum.php" class="btn btn-outline-primary">Browse discussions</a>
                <?php elseif ($forumAvailable && !$topics): ?>
                    <div class="forum-card p-4 p-md-5">
                        <h2 class="h5">No discussions yet</h2>
                        <p class="forum-muted mb-0">Start a topic. It will be visible after an administrator approves it.</p>
                    </div>
                <?php elseif ($forumAvailable): ?>
                    <div class="d-grid gap-3">
                        <?php foreach ($topics as $item): ?>
                            <article class="forum-card p-4">
                                <h2 class="h5 mb-2">
                                    <a class="text-decoration-none" href="forum.php?topic=<?= (int)$item['id'] ?>">
                                        <?= forumEscape($item['title']) ?>
                                    </a>
                                </h2>
                                <p class="forum-muted mb-2">
                                    By <?= forumEscape($item['author_name']) ?>
                                    · <time datetime="<?= forumEscape($item['created_at']) ?>"><?= forumEscape($item['created_at']) ?></time>
                                    · <?= (int)$item['reply_count'] ?> replies
                                </p>
                                <p class="forum-content mb-0"><?= forumEscape($item['body']) ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <?php if ($forumAvailable): ?>
                <aside class="<?= $topic ? 'col-lg-4' : 'col-lg-5' ?>">
                    <section class="forum-card p-4">
                        <h2 class="h5 mb-3"><?= $topic ? 'Add a reply' : 'Start a discussion' ?></h2>
                        <form method="post" action="<?= $topic ? 'forum.php?topic=' . (int)$topic['id'] : 'forum.php' ?>">
                            <input type="hidden" name="csrf_token" value="<?= forumEscape($csrfToken) ?>">
                            <input type="hidden" name="action" value="<?= $topic ? 'reply' : 'topic' ?>">
                            <?php if ($topic): ?>
                                <input type="hidden" name="topic_id" value="<?= (int)$topic['id'] ?>">
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label" for="authorName">Display name</label>
                                <input
                                    class="form-control"
                                    type="text"
                                    name="author_name"
                                    id="authorName"
                                    maxlength="80"
                                    value="<?= forumEscape($oldName) ?>"
                                    required
                                >
                            </div>
                            <?php if (!$topic): ?>
                                <div class="mb-3">
                                    <label class="form-label" for="topicTitle">Discussion title</label>
                                    <input
                                        class="form-control"
                                        type="text"
                                        name="title"
                                        id="topicTitle"
                                        maxlength="180"
                                        value="<?= forumEscape($oldTitle) ?>"
                                        required
                                    >
                                </div>
                            <?php endif; ?>
                            <div class="mb-3">
                                <label class="form-label" for="forumBody"><?= $topic ? 'Your reply' : 'Discussion' ?></label>
                                <textarea
                                    class="form-control"
                                    name="<?= $topic ? 'reply_body' : 'body' ?>"
                                    id="forumBody"
                                    rows="6"
                                    maxlength="<?= $topic ? '3000' : '5000' ?>"
                                    required
                                ><?= forumEscape($topic ? $oldReplyBody : $oldBody) ?></textarea>
                            </div>
                            <p class="forum-muted">Submissions are held for administrator approval before public display.</p>
                            <button class="btn btn-primary w-100" type="submit">
                                <?= $topic ? 'Submit reply' : 'Submit discussion' ?>
                            </button>
                        </form>
                    </section>
                </aside>
            <?php endif; ?>
        </div>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
