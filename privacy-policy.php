<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$siteName = getSetting(
    'site_name',
    defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio'
);
$ownerName = getSetting('owner_name', $siteName);
$heroSubtitle = getSetting('hero_subtitle', '');
$contactEmail = trim((string)getSetting('email', ''));
$contactEmailDomain = strtolower(substr(strrchr($contactEmail, '@') ?: '', 1));
if (
    !filter_var($contactEmail, FILTER_VALIDATE_EMAIL) ||
    in_array($contactEmailDomain, ['example.com', 'example.org', 'example.net', 'example.test'], true)
) {
    $contactEmail = '';
}

$policyUpdatedDate = 'November 30, 2026';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Privacy policy | <?= e($siteName) ?></title>
    <meta name="description" content="Learn how <?= e($siteName) ?> handles information submitted through this website, its AI assistant, newsletter, and analytics.">
    <meta name="theme-color" content="#f6f7fb">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --policy-ink: #172033;
            --policy-muted: #69758a;
            --policy-primary: #5b5ce2;
            --policy-border: #e8ebf2;
            --policy-surface: #fff;
            --policy-background: #f6f7fb;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 105px;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: var(--policy-ink);
            background: var(--policy-background);
            font-family: 'DM Sans', sans-serif;
        }

        .policy-skip-link {
            position: fixed;
            top: 12px;
            left: 12px;
            z-index: 1100;
            padding: 10px 15px;
            border-radius: 9px;
            background: var(--policy-ink);
            color: #fff;
            transform: translateY(-160%);
        }

        .policy-skip-link:focus {
            color: #fff;
            transform: translateY(0);
        }

        :focus-visible {
            outline: 3px solid rgba(91, 92, 226, .55);
            outline-offset: 3px;
        }

        .policy-hero {
            padding: 64px 0 42px;
            border-bottom: 1px solid var(--policy-border);
            background:
                radial-gradient(circle at 90% 15%, rgba(32, 164, 138, .08), transparent 25%),
                linear-gradient(135deg, #fff, #f1f0ff);
        }

        .policy-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
            color: var(--policy-primary);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: .12em;
            text-transform: uppercase;
        }

        .policy-hero h1,
        .policy-card h2 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            letter-spacing: -.04em;
        }

        .policy-hero h1 {
            margin-bottom: 12px;
            font-size: clamp(2.2rem, 5vw, 3.5rem);
        }

        .policy-hero p {
            max-width: 720px;
            margin-bottom: 0;
            color: var(--policy-muted);
            font-size: 17px;
            line-height: 1.75;
        }

        .policy-updated {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 20px;
            color: var(--policy-muted);
            font-size: 13px;
        }

        .policy-main {
            flex: 1;
            padding: 42px 0 76px;
        }

        .policy-layout {
            display: grid;
            grid-template-columns: minmax(210px, 250px) minmax(0, 1fr);
            align-items: start;
            gap: 28px;
        }

        .policy-toc {
            position: sticky;
            top: 96px;
            padding: 21px 18px;
            border: 1px solid var(--policy-border);
            border-radius: 15px;
            background: var(--policy-surface);
        }

        .policy-toc h2 {
            margin: 0 0 13px;
            font-size: 14px;
            font-weight: 800;
        }

        .policy-toc ol {
            display: grid;
            gap: 4px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .policy-toc a {
            display: block;
            padding: 7px 9px;
            border-radius: 8px;
            color: var(--policy-muted);
            font-size: 13px;
            line-height: 1.4;
            text-decoration: none;
        }

        .policy-toc a:hover {
            background: #f3f2ff;
            color: var(--policy-primary);
        }

        .policy-card {
            min-width: 0;
            padding: clamp(24px, 4vw, 48px);
            border: 1px solid var(--policy-border);
            border-radius: 18px;
            background: var(--policy-surface);
            box-shadow: 0 12px 36px rgba(23, 32, 51, .045);
        }

        .policy-intro {
            margin-bottom: 30px;
            color: #4b566b;
            font-size: 17px;
            line-height: 1.8;
        }

        .policy-section {
            scroll-margin-top: 100px;
            padding: 27px 0;
            border-top: 1px solid var(--policy-border);
        }

        .policy-section:first-of-type {
            border-top: 0;
            padding-top: 0;
        }

        .policy-section:last-child {
            padding-bottom: 0;
        }

        .policy-section h2 {
            margin-bottom: 12px;
            font-size: clamp(1.2rem, 2.4vw, 1.5rem);
            letter-spacing: -.025em;
        }

        .policy-section p,
        .policy-section li {
            color: #4b566b;
            font-size: 15px;
            line-height: 1.8;
        }

        .policy-section p:last-child {
            margin-bottom: 0;
        }

        .policy-section ul {
            display: grid;
            gap: 8px;
            margin-bottom: 14px;
            padding-left: 22px;
        }

        .policy-section a {
            color: var(--policy-primary);
            font-weight: 650;
            text-underline-offset: 3px;
        }

        .policy-callout {
            margin-top: 16px;
            padding: 15px 17px;
            border-left: 3px solid var(--policy-primary);
            border-radius: 0 10px 10px 0;
            background: #f5f4ff;
            color: #4b566b;
            font-size: 14px;
            line-height: 1.7;
        }

        @media (max-width: 900px) {
            .policy-layout {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .policy-toc {
                position: static;
            }

            .policy-toc ol {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                column-gap: 12px;
            }
        }

        @media (max-width: 575px) {
            .policy-hero {
                padding: 48px 0 32px;
            }

            .policy-hero p {
                font-size: 15px;
            }

            .policy-main {
                padding: 24px 0 52px;
            }

            .policy-toc {
                padding: 17px 14px;
            }

            .policy-toc ol {
                grid-template-columns: 1fr;
            }

            .policy-card {
                padding: 23px 19px;
                border-radius: 14px;
            }

            .policy-section p,
            .policy-section li {
                font-size: 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html {
                scroll-behavior: auto;
            }
        }
    </style>
</head>
<body>
    <a class="policy-skip-link" href="#privacy-content">Skip to privacy policy</a>

    <?php require __DIR__ . '/includes/header.php'; ?>

    <header class="policy-hero">
        <div class="container">
            <div class="policy-eyebrow">
                <i class="bi bi-shield-check" aria-hidden="true"></i>
                Privacy and data
            </div>
            <h1>Privacy policy</h1>
            <p>
                This policy explains what information this portfolio website
                handles, why it is used, and the choices available to you.
            </p>
            <div class="policy-updated">
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                Last updated: <?= e($policyUpdatedDate) ?>
            </div>
        </div>
    </header>

    <main class="policy-main" id="privacy-content">
        <div class="container">
            <div class="policy-layout">
                <nav class="policy-toc" aria-label="Privacy policy sections">
                    <h2>On this page</h2>
                    <ol>
                        <li><a href="#operator">Who operates this site</a></li>
                        <li><a href="#information">Information handled</a></li>
                        <li><a href="#uses">How information is used</a></li>
                        <li><a href="#ai-assistant">AI assistant</a></li>
                        <li><a href="#cookies-analytics">Sessions and analytics</a></li>
                        <li><a href="#sharing">Service providers</a></li>
                        <li><a href="#retention">Retention and security</a></li>
                        <li><a href="#your-choices">Your choices</a></li>
                        <li><a href="#international">International visitors</a></li>
                        <li><a href="#changes-contact">Updates and contact</a></li>
                    </ol>
                </nav>

                <article class="policy-card">
                    <p class="policy-intro">
                        This notice applies to the public pages and interactive
                        features of <?= e($siteName) ?>. Information you submit
                        is handled by <?= e($ownerName) ?>, the site operator.
                    </p>

                    <section class="policy-section" id="operator">
                        <h2>1. Who operates this site</h2>
                        <p>
                            <?= e($siteName) ?> is a personal portfolio website
                            operated by <?= e($ownerName) ?>. For privacy
                            questions or requests, use the contact details in
                            the <a href="#changes-contact">contact section</a>.
                        </p>
                    </section>

                    <section class="policy-section" id="information">
                        <h2>2. Information handled</h2>
                        <p>Depending on how you use the site, it may handle:</p>
                        <ul>
                            <li>
                                <strong>Contact messages:</strong> your name,
                                email address, subject, and message when you use
                                the contact form.
                            </li>
                            <li>
                                <strong>Newsletter subscriptions:</strong> your
                                email address if you choose to subscribe. The
                                subscription form asks for your consent.
                            </li>
                            <li>
                                <strong>Public contributions:</strong> a display
                                name and the text you submit to blog comments,
                                forum topics, or replies. Approved contributions
                                may be visible to other visitors.
                            </li>
                            <li>
                                <strong>AI assistant conversations:</strong>
                                questions and generated answers are stored with
                                a session-based conversation identifier.
                                Optional feedback about an answer may also be
                                recorded.
                            </li>
                            <li>
                                <strong>Aggregated usage information:</strong>
                                daily page-view totals, page paths, and the
                                hostname of an external referrer when available.
                            </li>
                            <li>
                                <strong>Technical request data:</strong> the
                                hosting environment may process information such
                                as an IP address, browser details, and request
                                time in its ordinary access or security logs.
                            </li>
                        </ul>
                        <p>
                            Please do not include passwords, payment details,
                            confidential business information, or other
                            sensitive information in public forms or AI chats.
                        </p>
                    </section>

                    <section class="policy-section" id="uses">
                        <h2>3. How information is used</h2>
                        <p>Information is used to:</p>
                        <ul>
                            <li>respond to messages and other requests;</li>
                            <li>manage newsletter subscriptions;</li>
                            <li>display and moderate comments and forum posts;</li>
                            <li>provide and maintain the AI assistant;</li>
                            <li>understand aggregate site usage and improve the site; and</li>
                            <li>protect the site against spam, abuse, and technical problems.</li>
                        </ul>
                    </section>

                    <section class="policy-section" id="ai-assistant">
                        <h2>4. AI assistant</h2>
                        <p>
                            If you use the AI assistant, your question, recent
                            conversation context, and relevant public portfolio
                            information may be sent to the AI service configured
                            for this site, currently the OpenAI API. The
                            assistant may also use that service's web-search
                            feature to answer some questions. Successful
                            questions and answers are stored by this site so the
                            conversation can continue and be reviewed for
                            site administration.
                        </p>
                        <p>
                            The AI provider processes information under its own
                            terms and privacy practices. Review those practices
                            before using the assistant if you have concerns.
                            Do not submit sensitive or confidential information
                            to it.
                        </p>
                    </section>

                    <section class="policy-section" id="cookies-analytics">
                        <h2>5. Sessions and analytics</h2>
                        <p>
                            The site uses a necessary session cookie for
                            security tokens, form protections, request limits,
                            and continuity of an AI conversation. It is an
                            HTTP-only session cookie and is normally removed
                            when your browser session ends.
                        </p>
                        <p>
                            The site's analytics feature records aggregate
                            daily page counts and, when available, an external
                            referring hostname. It does not record an individual
                            visitor identifier in the analytics table, and the
                            analytics request is skipped when the browser signals
                            Do Not Track or Global Privacy Control.
                        </p>
                    </section>

                    <section class="policy-section" id="sharing">
                        <h2>6. Service providers</h2>
                        <p>
                            Information may be processed by providers needed to
                            run the site, such as its web/database host and the
                            AI provider when you use the assistant. The site
                            also loads fonts and interface assets from Google
                            Fonts and jsDelivr; those services may receive
                            technical request information from your browser.
                        </p>
                        <p>
                            The site does not currently use an advertising
                            network or sell personal information. Providers
                            process information according to their own terms
                            and privacy practices.
                        </p>
                    </section>

                    <section class="policy-section" id="retention">
                        <h2>7. Retention and security</h2>
                        <p>
                            The application does not currently set an automatic
                            deletion period for contact messages, subscriptions,
                            public contributions, or AI conversations. These
                            records may be kept while they are needed for the
                            purposes described above. Hosting access logs may
                            follow separate retention settings managed by the
                            hosting provider.
                        </p>
                        <p>
                            Reasonable technical measures are used to protect
                            information, but no internet transmission or storage
                            system can be guaranteed completely secure.
                        </p>
                    </section>

                    <section class="policy-section" id="your-choices">
                        <h2>8. Your choices</h2>
                        <p>
                            You can ask the site operator to access, correct, or
                            delete information you have submitted, or to stop
                            using it for a purpose where applicable. You can
                            request removal from the newsletter list; there is
                            currently no self-service unsubscribe feature.
                            Public comments or forum posts can also be reported
                            for moderation.
                        </p>
                        <p>
                            Requests are handled subject to applicable law and
                            legitimate operational or security needs. Include
                            enough detail for the operator to identify the
                            relevant record, but do not send passwords or other
                            sensitive information.
                        </p>
                    </section>

                    <section class="policy-section" id="international">
                        <h2>9. International visitors</h2>
                        <p>
                            The site operator and service providers may process
                            information in countries other than the one where
                            you live. The exact processing location depends on
                            the hosting environment and provider configuration.
                            Privacy protections and legal requirements can
                            differ between countries.
                        </p>
                    </section>

                    <section class="policy-section" id="changes-contact">
                        <h2>10. Updates and contact</h2>
                        <p>
                            This policy may be updated when site features or
                            applicable requirements change. The latest revision
                            date is shown at the top of this page.
                        </p>
                        <p>
                            To ask a privacy question, make a request, or
                            unsubscribe from newsletter updates, contact
                            <?= e($ownerName) ?>:
                            <?php if ($contactEmail !== ''): ?>
                                <a href="mailto:<?= e($contactEmail) ?>"><?= e($contactEmail) ?></a>
                            <?php else: ?>
                                <a href="contact.php">use the contact form</a>
                            <?php endif; ?>.
                        </p>
                    </section>

                    <div class="policy-callout">
                        Privacy practices can depend on your location and on
                        how the website is hosted. Contact the site operator
                        if you need more detail about a specific request.
                    </div>
                </article>
            </div>
        </div>
    </main>

    <?php require __DIR__ . '/includes/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
