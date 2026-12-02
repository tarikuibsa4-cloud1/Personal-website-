<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

function faqEscape($value)
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

$siteName = getSetting('site_name', 'Personal Portfolio');
$ownerName = getSetting('owner_name', $siteName);
$heroSubtitle = getSetting('hero_subtitle', '');
$settings = [];

try {
    $settings = $pdo->query(
        "SELECT setting_key, setting_value
         FROM settings
         WHERE setting_key IN ('github', 'linkedin', 'facebook', 'telegram')"
    )->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $exception) {
    error_log('FAQ page social links query error: ' . $exception->getMessage());
}

$footerSocialLinks = [];
foreach ([
    'github' => ['icon' => 'bi-github', 'label' => 'GitHub'],
    'linkedin' => ['icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
    'facebook' => ['icon' => 'bi-facebook', 'label' => 'Facebook'],
    'telegram' => ['icon' => 'bi-telegram', 'label' => 'Telegram'],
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
            'label' => $social['label'],
        ];
    }
}

$faqs = [];
$pageError = '';

try {
    $faqs = $pdo->query(
        "SELECT question, answer, language
         FROM ai_faqs
         WHERE status = 'published'
         ORDER BY sort_order ASC, updated_at DESC, id DESC
         LIMIT 50"
    )->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $exception) {
    error_log('Public FAQ query error: ' . $exception->getMessage());
    http_response_code(500);
    $pageError = 'Frequently asked questions are temporarily unavailable. Please try again later.';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Frequently Asked Questions | <?= faqEscape($siteName) ?></title>
    <meta
        name="description"
        content="Answers to frequently asked questions about <?= faqEscape($ownerName) ?> and their work."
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
            --faq-primary: #6757e8;
            --faq-ink: #172033;
            --faq-muted: #748096;
            --faq-border: #e9edf4;
            --faq-background: #f6f7fb;
        }

        body {
            min-height: 100vh;
            color: var(--faq-ink);
            background: var(--faq-background);
            font-family: 'DM Sans', sans-serif;
        }

        h1,
        h2,
        h3 {
            font-family: Manrope, sans-serif;
            font-weight: 800;
        }

        .faq-hero {
            padding: 72px 0 42px;
            background:
                radial-gradient(circle at 85% 20%, rgba(167, 139, 250, .2), transparent 28%),
                linear-gradient(135deg, #fff, #f3f1ff);
            border-bottom: 1px solid var(--faq-border);
        }

        .faq-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--faq-primary);
            font-size: .78rem;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .faq-hero h1 {
            max-width: 760px;
            margin-bottom: 14px;
            font-size: clamp(2.2rem, 5vw, 3.6rem);
            letter-spacing: -.05em;
        }

        .faq-hero p {
            max-width: 650px;
            margin: 0;
            color: var(--faq-muted);
            font-size: 1.05rem;
        }

        .faq-content {
            padding: 48px 0 76px;
        }

        .faq-list {
            display: grid;
            gap: 14px;
        }

        .faq-item {
            overflow: hidden;
            border: 1px solid var(--faq-border);
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 5px 20px rgba(23, 32, 51, .035);
        }

        .faq-item summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            padding: 20px 22px;
            color: var(--faq-ink);
            font-weight: 700;
            cursor: pointer;
            list-style: none;
        }

        .faq-item summary::-webkit-details-marker {
            display: none;
        }

        .faq-item summary::after {
            content: "+";
            flex: 0 0 auto;
            color: var(--faq-primary);
            font-size: 1.5rem;
            font-weight: 500;
            line-height: 1;
        }

        .faq-item[open] summary::after {
            content: "\2212";
        }

        .faq-item summary:focus-visible {
            outline: 3px solid rgba(103, 87, 232, .45);
            outline-offset: -3px;
        }

        .faq-answer {
            padding: 0 22px 22px;
            color: var(--faq-muted);
            line-height: 1.75;
            overflow-wrap: anywhere;
        }

        .faq-language {
            display: inline-block;
            margin: 0 22px 14px;
            padding: 4px 9px;
            border-radius: 999px;
            background: #f1efff;
            color: #5948d2;
            font-size: .72rem;
            font-weight: 700;
        }

        .faq-empty,
        .faq-error {
            padding: 30px;
            border: 1px solid var(--faq-border);
            border-radius: 14px;
            background: #fff;
            color: var(--faq-muted);
        }

        .faq-contact {
            margin-top: 36px;
            padding: 28px;
            border: 1px solid var(--faq-border);
            border-radius: 16px;
            background: #fff;
            text-align: center;
        }

        .faq-contact p {
            color: var(--faq-muted);
        }

        .faq-contact .btn {
            border-color: var(--faq-primary);
            background: var(--faq-primary);
        }

        @media (max-width: 576px) {
            .faq-hero {
                padding: 52px 0 34px;
            }

            .faq-item summary {
                padding: 17px;
            }

            .faq-answer {
                padding: 0 17px 18px;
            }

            .faq-language {
                margin-left: 17px;
            }
        }
    </style>
</head>
<body>
    <?php require __DIR__ . '/includes/header.php'; ?>

    <main>
        <section class="faq-hero">
            <div class="container">
                <span class="faq-eyebrow">
                    <i class="bi bi-chat-square-text" aria-hidden="true"></i>
                    Helpful answers
                </span>
                <h1>Frequently asked questions</h1>
                <p>
                    Find answers about <?= faqEscape($ownerName) ?>,
                    their work, and how to get in touch.
                </p>
            </div>
        </section>

        <section class="faq-content">
            <div class="container" style="max-width: 900px;">
                <?php if ($pageError !== ''): ?>
                    <div class="faq-error" role="alert">
                        <?= faqEscape($pageError) ?>
                    </div>
                <?php elseif (!$faqs): ?>
                    <div class="faq-empty" role="status">
                        <h2 class="h5 mb-2">No FAQs have been published yet</h2>
                        <p class="mb-0">
                            Please use the contact page if you have a question.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="faq-list">
                        <?php foreach ($faqs as $faq): ?>
                            <details class="faq-item">
                                <summary><?= faqEscape($faq['question']) ?></summary>
                                <?php if (!empty($faq['language'])): ?>
                                    <span class="faq-language">
                                        <?= faqEscape($faq['language']) ?>
                                    </span>
                                <?php endif; ?>
                                <div class="faq-answer">
                                    <?= nl2br(faqEscape($faq['answer']), false) ?>
                                </div>
                            </details>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <aside class="faq-contact">
                    <h2 class="h4 mb-2">Still have a question?</h2>
                    <p class="mb-3">
                        Get in touch and I will be happy to help.
                    </p>
                    <a class="btn btn-primary px-4" href="contact.php">
                        Contact me
                    </a>
                </aside>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
