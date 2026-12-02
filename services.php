<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function serviceEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

function serviceImageUrl($image)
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

function serviceDescription(array $service, $limit = 220)
{
    $description = trim(strip_tags((string)($service['excerpt'] ?? '')));

    if ($description === '') {
        $description = trim(strip_tags((string)($service['content'] ?? '')));
    }

    $description = preg_replace('/\s+/', ' ', $description);

    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($description, 0, $limit, '...', 'UTF-8');
    }

    return strlen($description) > $limit
        ? substr($description, 0, $limit - 3) . '...'
        : $description;
}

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

$services = [];
$pageError = '';

try {
    $stmt = $pdo->query(
        "SELECT title, excerpt, content, featured_image
         FROM contents
         WHERE type = 'service'
           AND status = 'published'
           AND (published_at IS NULL OR published_at <= NOW())
           AND (expires_at IS NULL OR expires_at >= NOW())
         ORDER BY sort_order ASC, COALESCE(published_at, created_at) DESC, id DESC
         LIMIT 50"
    );
    $services = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Services page query error: ' . $exception->getMessage());
    http_response_code(500);
    $pageError = 'Services could not be loaded right now. Please try again later.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Services | <?= serviceEscape($siteName) ?></title>
    <meta
        name="description"
        content="Explore services offered by <?= serviceEscape($ownerName) ?>."
    >
    <meta name="theme-color" content="#6757e8">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >
    <style>
        :root {
            --services-primary: #6757e8;
            --services-ink: #172033;
            --services-muted: #748096;
            --services-border: #e9edf4;
            --services-surface: #f6f7fb;
        }

        body {
            color: var(--services-ink);
            background: var(--services-surface);
            font-family: 'DM Sans', sans-serif;
        }

        .services-hero {
            padding: 76px 0 56px;
            background:
                radial-gradient(circle at 85% 20%, rgba(167, 139, 250, .2), transparent 28%),
                linear-gradient(135deg, #fff, #f1efff);
            border-bottom: 1px solid var(--services-border);
        }

        .services-eyebrow {
            color: var(--services-primary);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .services-hero h1 {
            margin: 12px 0;
            font-family: Manrope, sans-serif;
            font-size: clamp(2.2rem, 5vw, 3.6rem);
            font-weight: 800;
            letter-spacing: -.05em;
        }

        .services-hero p {
            max-width: 700px;
            margin: 0;
            color: var(--services-muted);
            font-size: 1.05rem;
        }

        .services-content {
            padding: 52px 0 76px;
        }

        .service-card {
            height: 100%;
            overflow: hidden;
            border: 1px solid var(--services-border);
            border-radius: 18px;
            background: #fff;
            box-shadow: 0 7px 26px rgba(23, 32, 51, .045);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 34px rgba(23, 32, 51, .09);
        }

        .service-image,
        .service-image-placeholder {
            display: grid;
            width: 100%;
            height: 210px;
            place-items: center;
            object-fit: cover;
            background: #efedff;
            color: var(--services-primary);
        }

        .service-image-placeholder i {
            font-size: 3rem;
        }

        .service-body {
            padding: 25px;
        }

        .service-icon {
            display: grid;
            width: 48px;
            height: 48px;
            margin-bottom: 17px;
            place-items: center;
            border-radius: 14px;
            background: #efedff;
            color: var(--services-primary);
            font-size: 1.35rem;
        }

        .service-body h2 {
            margin-bottom: 10px;
            font-family: Manrope, sans-serif;
            font-size: 1.2rem;
            font-weight: 800;
        }

        .service-body p {
            margin-bottom: 0;
            color: var(--services-muted);
            line-height: 1.7;
            overflow-wrap: anywhere;
        }

        .services-empty {
            padding: 64px 20px;
            border: 1px dashed #d8ddeb;
            border-radius: 18px;
            background: #fff;
            color: var(--services-muted);
            text-align: center;
        }

        .services-empty i {
            display: block;
            margin-bottom: 14px;
            color: #a7afbf;
            font-size: 2.5rem;
        }

        .services-contact {
            margin-top: 40px;
            padding: 34px 24px;
            border-radius: 18px;
            background: linear-gradient(120deg, #5140c8, #8066ee, #16a99b);
            color: #fff;
            text-align: center;
        }

        .services-contact p {
            max-width: 600px;
            margin: 0 auto 22px;
            color: rgba(255,255,255,.86);
        }

        .services-contact .btn {
            border: 0;
            background: #fff;
            color: var(--services-primary);
            font-weight: 700;
        }

        @media (max-width: 575px) {
            .services-hero {
                padding: 56px 0 42px;
            }

            .service-image,
            .service-image-placeholder {
                height: 185px;
            }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <header class="services-hero">
        <div class="container">
            <div class="services-eyebrow">What I can do</div>
            <h1>Services</h1>
            <p>
                Explore the services offered by <?= serviceEscape($ownerName) ?>.
                <?= $heroSubtitle !== '' ? serviceEscape($heroSubtitle) : '' ?>
            </p>
        </div>
    </header>

    <main class="services-content">
        <div class="container">
            <?php if ($pageError !== ''): ?>
                <div class="alert alert-danger" role="alert">
                    <?= serviceEscape($pageError) ?>
                </div>
            <?php elseif (!$services): ?>
                <div class="services-empty" role="status">
                    <i class="bi bi-briefcase" aria-hidden="true"></i>
                    <h2 class="h5 text-dark">Services are being prepared</h2>
                    <p class="mb-0">
                        Please check back soon or contact me to discuss your project.
                    </p>
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($services as $service): ?>
                        <?php $serviceImage = serviceImageUrl($service['featured_image'] ?? ''); ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="service-card">
                                <?php if ($serviceImage !== ''): ?>
                                    <img
                                        class="service-image"
                                        src="<?= serviceEscape($serviceImage) ?>"
                                        alt="<?= serviceEscape($service['title']) ?>"
                                        loading="lazy"
                                    >
                                <?php endif; ?>
                                <div class="service-body">
                                    <div class="service-icon" aria-hidden="true">
                                        <i class="bi bi-stars"></i>
                                    </div>
                                    <h2><?= serviceEscape($service['title']) ?></h2>
                                    <p><?= serviceEscape(serviceDescription($service)) ?></p>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <section class="services-contact">
                <h2 class="h3 mb-2">Have a project in mind?</h2>
                <p>
                    Tell me about your goals and let's discuss how I can help.
                </p>
                <a class="btn px-4 py-2" href="contact.php">
                    Contact me
                    <i class="bi bi-arrow-right ms-1" aria-hidden="true"></i>
                </a>
            </section>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
