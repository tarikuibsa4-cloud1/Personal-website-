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

function contactEscape($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function contactLength($value)
{
    return function_exists('mb_strlen')
        ? mb_strlen($value, 'UTF-8')
        : strlen($value);
}

$settings = [];
try {
    $settings = $pdo->query(
        "SELECT setting_key, setting_value
         FROM settings
         WHERE setting_key IN
            ('site_name', 'owner_name', 'profession', 'email', 'location',
             'hero_subtitle', 'github', 'linkedin', 'facebook', 'telegram')"
    )->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    error_log('Contact page settings error: ' . $e->getMessage());
}

$siteName = $settings['site_name']
    ?? (defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio');
$ownerName = $settings['owner_name'] ?? $siteName;
$profession = $settings['profession'] ?? '';
$contactEmail = $settings['email'] ?? '';
$location = $settings['location'] ?? '';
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

if (empty($_SESSION['contact_csrf'])) {
    $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));
}

$form = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];
$errors = [];
$successMessage = $_SESSION['contact_success'] ?? '';
unset($_SESSION['contact_success']);

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    foreach ($form as $field => $default) {
        $value = $_POST[$field] ?? $default;
        $form[$field] = is_string($value) ? trim($value) : '';
    }

    $csrfToken = $_POST['csrf_token'] ?? '';
    $storedCsrfToken = $_SESSION['contact_csrf'] ?? '';
    if (
        !is_string($csrfToken) ||
        !is_string($storedCsrfToken) ||
        !hash_equals($storedCsrfToken, $csrfToken)
    ) {
        $errors[] = 'Your session expired. Refresh the page and try again.';
    }

    if ($form['name'] === '' || contactLength($form['name']) > 120) {
        $errors[] = 'Enter your name using no more than 120 characters.';
    }

    if (
        !filter_var($form['email'], FILTER_VALIDATE_EMAIL) ||
        contactLength($form['email']) > 190
    ) {
        $errors[] = 'Enter a valid email address using no more than 190 characters.';
    }

    if (contactLength($form['subject']) > 190) {
        $errors[] = 'Keep the subject to 190 characters or fewer.';
    }

    if ($form['message'] === '' || contactLength($form['message']) > 10000) {
        $errors[] = 'Enter a message using no more than 10,000 characters.';
    }

    $lastSentAt = (int)($_SESSION['contact_last_sent_at'] ?? 0);
    if ($lastSentAt > 0 && time() - $lastSentAt < 15) {
        $errors[] = 'Please wait a few seconds before sending another message.';
    }

    if (!$errors) {
        try {
            $messageTable = $pdo->query(
                "SHOW TABLES LIKE 'contact_messages'"
            )->fetchColumn()
                ? 'contact_messages'
                : 'messages';

            $stmt = $pdo->prepare(
                "INSERT INTO `{$messageTable}` (name, email, subject, message)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([
                $form['name'],
                $form['email'],
                $form['subject'],
                $form['message']
            ]);

            $_SESSION['contact_last_sent_at'] = time();
            $_SESSION['contact_success'] = 'Thanks for reaching out. Your message has been received.';
            $_SESSION['contact_csrf'] = bin2hex(random_bytes(32));

            header('Location: contact.php', true, 303);
            exit;
        } catch (PDOException $e) {
            error_log('Contact form database error: ' . $e->getMessage());
            $errors[] = 'Your message could not be sent right now. Please try again later.';
        }
    }
}

$csrfToken = contactEscape($_SESSION['contact_csrf']);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact | <?= contactEscape($siteName) ?></title>
    <meta name="description" content="Get in touch with <?= contactEscape($ownerName) ?>.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --contact-primary: #6757e8;
            --contact-ink: #172033;
            --contact-muted: #748096;
            --contact-border: #e9edf4;
            --contact-bg: #f6f7fb;
        }

        body {
            color: var(--contact-ink);
            font-family: 'DM Sans', sans-serif;
        }

        .contact-nav {
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--contact-border);
        }

        .contact-brand {
            color: var(--contact-ink);
            font-family: Manrope, sans-serif;
            font-weight: 800;
        }

        .contact-nav .nav-link {
            color: var(--contact-muted);
            font-weight: 600;
        }

        .contact-nav .nav-link:hover,
        .contact-nav .nav-link.active {
            color: var(--contact-primary);
        }

        .contact-hero {
            padding: 76px 0 58px;
            background:
                radial-gradient(circle at 85% 20%, rgba(103,87,232,.16), transparent 28%),
                linear-gradient(135deg, #f8f9ff, #f2f3fb);
        }

        .contact-eyebrow {
            color: var(--contact-primary);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .contact-hero h1 {
            margin: 12px 0;
            font-family: Manrope, sans-serif;
            font-size: clamp(2.4rem, 6vw, 4rem);
            font-weight: 800;
            letter-spacing: -.05em;
        }

        .contact-hero p {
            max-width: 650px;
            margin-bottom: 0;
            color: var(--contact-muted);
            font-size: 1.05rem;
        }

        .contact-main {
            padding: 56px 0 82px;
        }

        .contact-panel,
        .contact-info-card {
            height: 100%;
            border: 1px solid var(--contact-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 8px 26px rgba(23,32,51,.045);
        }

        .contact-panel {
            padding: clamp(22px, 4vw, 38px);
        }

        .contact-panel h2 {
            margin-bottom: 8px;
            font-family: Manrope, sans-serif;
            font-weight: 800;
        }

        .contact-panel .intro {
            color: var(--contact-muted);
        }

        .contact-form .form-label {
            font-size: .9rem;
            font-weight: 700;
        }

        .contact-form .form-control {
            min-height: 48px;
            border-color: #dfe4ee;
            border-radius: 10px;
        }

        .contact-form textarea.form-control {
            min-height: 170px;
            resize: vertical;
        }

        .contact-form .form-control:focus {
            border-color: var(--contact-primary);
            box-shadow: 0 0 0 .2rem rgba(103,87,232,.12);
        }

        .contact-submit {
            min-height: 48px;
            padding: 0 22px;
            border: 0;
            border-radius: 10px;
            background: var(--contact-primary);
            color: #fff;
            font-weight: 700;
        }

        .contact-submit:hover {
            background: #5545d2;
        }

        .contact-info-card {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 22px;
        }

        .contact-info-icon {
            display: grid;
            width: 46px;
            height: 46px;
            flex: 0 0 46px;
            place-items: center;
            border-radius: 13px;
            background: #f0edff;
            color: var(--contact-primary);
            font-size: 1.2rem;
        }

        .contact-info-card h3 {
            margin: 1px 0 5px;
            font-size: 1rem;
            font-weight: 800;
        }

        .contact-info-card p,
        .contact-info-card a {
            margin: 0;
            color: var(--contact-muted);
            overflow-wrap: anywhere;
        }

        .contact-info-card a:hover {
            color: var(--contact-primary);
        }

        @media (max-width: 575px) {
            .contact-hero {
                padding: 54px 0 42px;
            }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <header class="contact-hero">
        <div class="container">
            <div class="contact-eyebrow">Let's connect</div>
            <h1>Get in touch</h1>
            <p>
                <?= $heroSubtitle !== ''
                    ? contactEscape($heroSubtitle)
                    : 'Have a question, project, or idea? Send a message and I will get back to you.' ?>
            </p>
        </div>
    </header>

    <main class="contact-main">
        <div class="container">
            <div class="row g-4 g-lg-5">
                <div class="col-lg-7">
                    <section class="contact-panel">
                        <h2 class="h3">Send a message</h2>
                        <p class="intro mb-4">Fill in the form and I will respond as soon as I can.</p>

                        <?php if ($successMessage !== ''): ?>
                            <div class="alert alert-success" role="status">
                                <?= contactEscape($successMessage) ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($errors): ?>
                            <div class="alert alert-danger" role="alert">
                                <ul class="mb-0">
                                    <?php foreach ($errors as $error): ?>
                                        <li><?= contactEscape($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <form class="contact-form" method="post" action="contact.php">
                            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label" for="name">Your name</label>
                                    <input
                                        class="form-control"
                                        id="name"
                                        name="name"
                                        type="text"
                                        maxlength="120"
                                        autocomplete="name"
                                        value="<?= contactEscape($form['name']) ?>"
                                        required
                                    >
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label" for="email">Email address</label>
                                    <input
                                        class="form-control"
                                        id="email"
                                        name="email"
                                        type="email"
                                        maxlength="190"
                                        autocomplete="email"
                                        value="<?= contactEscape($form['email']) ?>"
                                        required
                                    >
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="subject">Subject <span class="text-secondary fw-normal">(optional)</span></label>
                                    <input
                                        class="form-control"
                                        id="subject"
                                        name="subject"
                                        type="text"
                                        maxlength="190"
                                        value="<?= contactEscape($form['subject']) ?>"
                                    >
                                </div>

                                <div class="col-12">
                                    <label class="form-label" for="message">Message</label>
                                    <textarea
                                        class="form-control"
                                        id="message"
                                        name="message"
                                        maxlength="10000"
                                        required
                                    ><?= contactEscape($form['message']) ?></textarea>
                                </div>

                                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3">
                                    <small class="text-secondary">Your details are used only to respond to your message.</small>
                                    <button class="contact-submit" type="submit">
                                        Send message <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </section>
                </div>

                <div class="col-lg-5">
                    <div class="d-grid gap-3">
                        <?php if ($contactEmail !== ''): ?>
                            <section class="contact-info-card">
                                <span class="contact-info-icon"><i class="bi bi-envelope"></i></span>
                                <div>
                                    <h3>Email</h3>
                                    <a href="mailto:<?= contactEscape($contactEmail) ?>"><?= contactEscape($contactEmail) ?></a>
                                </div>
                            </section>
                        <?php endif; ?>

                        <?php if ($location !== ''): ?>
                            <section class="contact-info-card">
                                <span class="contact-info-icon"><i class="bi bi-geo-alt"></i></span>
                                <div>
                                    <h3>Location</h3>
                                    <p><?= contactEscape($location) ?></p>
                                </div>
                            </section>
                        <?php endif; ?>

                        <?php if ($profession !== ''): ?>
                            <section class="contact-info-card">
                                <span class="contact-info-icon"><i class="bi bi-briefcase"></i></span>
                                <div>
                                    <h3>Professional focus</h3>
                                    <p><?= contactEscape($profession) ?></p>
                                </div>
                            </section>
                        <?php endif; ?>

                        <section class="contact-info-card">
                            <span class="contact-info-icon"><i class="bi bi-clock"></i></span>
                            <div>
                                <h3>Response time</h3>
                                <p>I usually respond as soon as I can.</p>
                            </div>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>