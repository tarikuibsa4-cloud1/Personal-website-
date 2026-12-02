<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/social-links.php';

$siteName = getSetting(
    'site_name',
    defined('SITE_NAME') ? SITE_NAME : 'Personal Portfolio'
);
$owner = getSetting('owner_name', $siteName);
$profession = getSetting('profession', 'Professional');
$heroSubtitle = getSetting('hero_subtitle', '');
$email = trim((string)getSetting('email', ''));
$location = trim((string)getSetting('location', ''));
$summary = trim((string)getSetting('about_text', ''));
if ($summary === '') {
    $summary = trim((string)getSetting('hero_subtitle', ''));
}
$profileImage = imagePath(getSetting('profile_image', ''));

$resumeSections = [
    'experience' => [],
    'education' => [],
    'skill' => [],
    'certificate' => [],
];
$resumeError = '';

try {
    $types = array_keys($resumeSections);
    $placeholders = implode(', ', array_fill(0, count($types), '?'));
    $statement = $pdo->prepare(
        "SELECT type, title, excerpt, content, organization, position,
                start_date, end_date, is_current, sort_order, created_at
         FROM contents
         WHERE type IN ({$placeholders})
           AND status = 'published'
           AND (published_at IS NULL OR published_at <= NOW())
           AND (expires_at IS NULL OR expires_at >= NOW())
         ORDER BY type, sort_order ASC, COALESCE(start_date, published_at, created_at) DESC, id DESC"
    );
    $statement->execute($types);

    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $entry) {
        $type = (string)($entry['type'] ?? '');
        if (isset($resumeSections[$type])) {
            $resumeSections[$type][] = $entry;
        }
    }
} catch (PDOException $exception) {
    error_log('Public resume content query error: ' . $exception->getMessage());
    http_response_code(500);
    $resumeError = 'Resume information could not be loaded right now. Please try again later.';
}

$socialLinks = getConfiguredSocialLinks();

$formatResumeDate = static function ($value): string {
    if (!is_string($value) || $value === '') {
        return '';
    }
    $timestamp = strtotime($value);
    return $timestamp === false ? '' : date('M Y', $timestamp);
};

$entryDescription = static function (array $entry): string {
    $description = trim(strip_tags((string)($entry['excerpt'] ?? '')));
    if ($description === '') {
        $description = trim(strip_tags((string)($entry['content'] ?? '')));
    }
    return $description;
};

$pageDescription = $summary !== ''
    ? function_exists('mb_substr')
        ? mb_substr($summary, 0, 155, 'UTF-8')
        : substr($summary, 0, 155)
    : $owner . ' — ' . $profession . ' resume and professional experience.';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Resume | <?= e($owner) ?> | <?= e($siteName) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="theme-color" content="#f5f6fb">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --resume-ink: #172033;
            --resume-muted: #68758b;
            --resume-border: #e7eaf1;
            --resume-violet: #6555df;
        }

        html { scroll-behavior: smooth; }
        body {
            min-height: 100vh;
            color: var(--resume-ink);
            background: #f5f6fb;
            font-family: 'DM Sans', sans-serif;
        }

        h1, h2, h3, h4 {
            font-family: Manrope, 'DM Sans', sans-serif;
            font-weight: 800;
        }

        .resume-hero {
            padding: 64px 0 42px;
            background:
                radial-gradient(circle at 88% 5%, rgba(32,164,138,.12), transparent 25%),
                radial-gradient(circle at 8% 10%, rgba(101,85,223,.12), transparent 30%),
                #fff;
            border-bottom: 1px solid var(--resume-border);
        }

        .resume-heading {
            display: flex;
            align-items: center;
            gap: 25px;
        }

        .resume-photo,
        .resume-photo-placeholder {
            width: 116px;
            height: 116px;
            flex: 0 0 116px;
            border: 5px solid #fff;
            border-radius: 25px;
            background: #efedff;
            box-shadow: 0 12px 30px rgba(23,32,51,.12);
            object-fit: cover;
        }

        .resume-photo-placeholder {
            display: grid;
            place-items: center;
            color: var(--resume-violet);
            font-size: 42px;
        }

        .resume-kicker {
            margin-bottom: 7px;
            color: var(--resume-violet);
            font-size: .75rem;
            font-weight: 800;
            letter-spacing: .14em;
            text-transform: uppercase;
        }

        .resume-title {
            margin-bottom: 5px;
            font-size: clamp(2rem, 5vw, 3.25rem);
            letter-spacing: -.055em;
        }

        .resume-profession {
            margin: 0;
            color: var(--resume-muted);
            font-size: clamp(1rem, 2vw, 1.2rem);
        }

        .resume-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 23px;
        }

        .resume-button {
            min-height: 45px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 10px 16px;
            border: 1px solid transparent;
            border-radius: 9px;
            font-size: .9rem;
            font-weight: 750;
            text-decoration: none;
            transition: transform .18s ease, box-shadow .18s ease;
        }

        .resume-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 18px rgba(23,32,51,.12);
        }

        .resume-button-primary {
            color: #fff;
            background: linear-gradient(135deg, #7161eb, #5144c9);
            box-shadow: 0 7px 17px rgba(83,68,201,.18);
        }

        .resume-button-primary:hover { color: #fff; }
        .resume-button-light { color: #44516a; background: #fff; border-color: var(--resume-border); }
        .resume-button-light:hover { color: var(--resume-violet); }

        .resume-main { padding: 38px 0 70px; }

        .resume-card {
            margin-bottom: 20px;
            padding: 27px;
            border: 1px solid var(--resume-border);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 10px 28px rgba(23,32,51,.045);
        }

        .resume-section-title {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 21px;
            font-size: 1.2rem;
        }

        .resume-section-icon {
            width: 40px;
            height: 40px;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: #5741bb;
            background: #f2efff;
            font-size: 18px;
        }

        .resume-summary {
            margin: 0;
            color: #4a566b;
            font-size: 1rem;
            line-height: 1.85;
            white-space: pre-line;
        }

        .resume-contact-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .resume-contact-item {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 12px;
            border: 1px solid #edf0f5;
            border-radius: 10px;
            color: #44516a;
            overflow-wrap: anywhere;
            text-decoration: none;
        }

        .resume-contact-item i {
            color: var(--resume-violet);
            font-size: 17px;
        }

        .resume-contact-item:hover { color: var(--resume-violet); background: #faf9ff; }

        .resume-entry {
            position: relative;
            padding: 0 0 22px 24px;
            border-left: 2px solid #e8e4ff;
        }

        .resume-entry:last-child {
            padding-bottom: 0;
            border-left-color: transparent;
        }

        .resume-entry::before {
            position: absolute;
            top: 4px;
            left: -7px;
            width: 12px;
            height: 12px;
            border: 3px solid #fff;
            border-radius: 50%;
            background: var(--resume-violet);
            box-shadow: 0 0 0 2px #dcd6ff;
            content: "";
        }

        .resume-entry-heading {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 5px 16px;
        }

        .resume-entry h3 {
            margin: 0;
            font-size: 1rem;
        }

        .resume-entry-date {
            color: var(--resume-violet);
            font-size: .78rem;
            font-weight: 750;
        }

        .resume-entry-meta {
            margin: 5px 0 8px;
            color: var(--resume-muted);
            font-size: .88rem;
            font-weight: 650;
        }

        .resume-entry-description {
            margin: 0;
            color: #566176;
            font-size: .9rem;
            line-height: 1.75;
            white-space: pre-line;
        }

        .resume-skills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .resume-skill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 14px;
            border: 1px solid #e3dcff;
            border-radius: 9px;
            color: #5741bb;
            background: #f5f2ff;
            font-size: .88rem;
            font-weight: 700;
        }

        .resume-skill:nth-child(4n+2) { color: #2869ad; background: #eef5ff; border-color: #dce9fb; }
        .resume-skill:nth-child(4n+3) { color: #087b68; background: #eaf8f4; border-color: #d2eee4; }
        .resume-skill:nth-child(4n) { color: #996315; background: #fff6e8; border-color: #f4e7cd; }

        .resume-empty {
            margin: 0;
            padding: 16px;
            border: 1px dashed #dfe3eb;
            border-radius: 10px;
            color: var(--resume-muted);
            background: #fafbfe;
            font-size: .9rem;
        }

        .resume-footer {
            padding-top: 14px;
            color: #7e899c;
            font-size: .85rem;
            text-align: center;
        }

        @media (max-width: 575px) {
            .resume-hero { padding: 42px 0 32px; }
            .resume-heading { align-items: flex-start; gap: 16px; }
            .resume-photo, .resume-photo-placeholder {
                width: 82px;
                height: 82px;
                flex-basis: 82px;
                border-radius: 18px;
            }
            .resume-photo-placeholder { font-size: 30px; }
            .resume-card { padding: 20px; }
            .resume-contact-list { grid-template-columns: 1fr; }
        }

        @media print {
            @page { margin: 14mm; }
            body { background: #fff; font-size: 10pt; }
            .site-header, .resume-actions, .site-footer, #aiToggle, #aiChatWindow {
                display: none !important;
            }
            .resume-hero { padding: 0 0 18px; background: #fff; }
            .resume-main { padding: 18px 0 0; }
            .resume-card {
                margin-bottom: 12px;
                padding: 17px;
                box-shadow: none;
                break-inside: avoid;
            }
            a { color: inherit !important; text-decoration: none !important; }
        }
    </style>
</head>
<body>
<?php require __DIR__ . '/includes/header.php'; ?>

<header class="resume-hero">
    <div class="container">
        <div class="resume-heading">
            <?php if ($profileImage !== ''): ?>
                <img class="resume-photo" src="<?= e($profileImage) ?>" alt="<?= e($owner) ?>" onerror="this.hidden=true">
            <?php else: ?>
                <span class="resume-photo-placeholder" aria-hidden="true">
                    <i class="bi bi-person"></i>
                </span>
            <?php endif; ?>
            <div>
                <div class="resume-kicker">Curriculum vitae</div>
                <h1 class="resume-title"><?= e($owner) ?></h1>
                <p class="resume-profession"><?= e($profession) ?></p>
            </div>
        </div>
        <div class="resume-actions">
            <button class="resume-button resume-button-primary" type="button" onclick="window.print()">
                <i class="bi bi-printer" aria-hidden="true"></i>Print / Save as PDF
            </button>
            <a class="resume-button resume-button-light" href="contact.php">
                <i class="bi bi-envelope" aria-hidden="true"></i>Contact me
            </a>
        </div>
    </div>
</header>

<main class="resume-main">
    <div class="container">
        <?php if ($resumeError !== ''): ?>
            <div class="alert alert-danger" role="alert"><?= e($resumeError) ?></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-8">
                <section class="resume-card" aria-labelledby="resume-summary-title">
                    <h2 class="resume-section-title" id="resume-summary-title">
                        <span class="resume-section-icon"><i class="bi bi-person-lines-fill" aria-hidden="true"></i></span>
                        Professional profile
                    </h2>
                    <?php if ($summary !== ''): ?>
                        <p class="resume-summary"><?= e($summary) ?></p>
                    <?php else: ?>
                        <p class="resume-empty">A professional summary has not been added yet.</p>
                    <?php endif; ?>
                </section>

                <section class="resume-card" aria-labelledby="resume-experience-title">
                    <h2 class="resume-section-title" id="resume-experience-title">
                        <span class="resume-section-icon"><i class="bi bi-briefcase" aria-hidden="true"></i></span>
                        Work experience
                    </h2>
                    <?php if ($resumeSections['experience']): ?>
                        <?php foreach ($resumeSections['experience'] as $entry): ?>
                            <?php
                            $start = $formatResumeDate($entry['start_date'] ?? null);
                            $end = !empty($entry['is_current'])
                                ? 'Present'
                                : $formatResumeDate($entry['end_date'] ?? null);
                            $dateRange = $start !== '' && $end !== ''
                                ? $start . ' – ' . $end
                                : ($start !== '' ? $start : $end);
                            $meta = trim((string)($entry['position'] ?? ''));
                            $organization = trim((string)($entry['organization'] ?? ''));
                            if ($meta !== '' && $organization !== '') {
                                $meta .= ' · ';
                            }
                            $meta .= $organization;
                            $description = $entryDescription($entry);
                            ?>
                            <article class="resume-entry">
                                <div class="resume-entry-heading">
                                    <h3><?= e($entry['title']) ?></h3>
                                    <?php if ($dateRange !== ''): ?>
                                        <span class="resume-entry-date"><?= e($dateRange) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($meta !== ''): ?><p class="resume-entry-meta"><?= e($meta) ?></p><?php endif; ?>
                                <?php if ($description !== ''): ?><p class="resume-entry-description"><?= e($description) ?></p><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="resume-empty">No published work experience is available yet.</p>
                    <?php endif; ?>
                </section>

                <section class="resume-card" aria-labelledby="resume-education-title">
                    <h2 class="resume-section-title" id="resume-education-title">
                        <span class="resume-section-icon"><i class="bi bi-mortarboard" aria-hidden="true"></i></span>
                        Education
                    </h2>
                    <?php if ($resumeSections['education']): ?>
                        <?php foreach ($resumeSections['education'] as $entry): ?>
                            <?php
                            $start = $formatResumeDate($entry['start_date'] ?? null);
                            $end = !empty($entry['is_current'])
                                ? 'Present'
                                : $formatResumeDate($entry['end_date'] ?? null);
                            $dateRange = $start !== '' && $end !== ''
                                ? $start . ' – ' . $end
                                : ($start !== '' ? $start : $end);
                            $meta = trim((string)($entry['position'] ?? ''));
                            $organization = trim((string)($entry['organization'] ?? ''));
                            if ($meta !== '' && $organization !== '') {
                                $meta .= ' · ';
                            }
                            $meta .= $organization;
                            $description = $entryDescription($entry);
                            ?>
                            <article class="resume-entry">
                                <div class="resume-entry-heading">
                                    <h3><?= e($entry['title']) ?></h3>
                                    <?php if ($dateRange !== ''): ?>
                                        <span class="resume-entry-date"><?= e($dateRange) ?></span>
                                    <?php endif; ?>
                                </div>
                                <?php if ($meta !== ''): ?><p class="resume-entry-meta"><?= e($meta) ?></p><?php endif; ?>
                                <?php if ($description !== ''): ?><p class="resume-entry-description"><?= e($description) ?></p><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="resume-empty">No published education entries are available yet.</p>
                    <?php endif; ?>
                </section>
            </div>

            <aside class="col-lg-4">
                <section class="resume-card" aria-labelledby="resume-contact-title">
                    <h2 class="resume-section-title" id="resume-contact-title">
                        <span class="resume-section-icon"><i class="bi bi-send" aria-hidden="true"></i></span>
                        Contact
                    </h2>
                    <div class="resume-contact-list">
                        <?php if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)): ?>
                            <a class="resume-contact-item" href="mailto:<?= e($email) ?>">
                                <i class="bi bi-envelope" aria-hidden="true"></i><span><?= e($email) ?></span>
                            </a>
                        <?php endif; ?>
                        <?php if ($location !== ''): ?>
                            <div class="resume-contact-item">
                                <i class="bi bi-geo-alt" aria-hidden="true"></i><span><?= e($location) ?></span>
                            </div>
                        <?php endif; ?>
                        <?php foreach ($socialLinks as $social): ?>
                            <a class="resume-contact-item" href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer">
                                <i class="bi <?= e($social['icon']) ?>" aria-hidden="true"></i><span><?= e($social['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                        <?php if ($email === '' && $location === '' && !$socialLinks): ?>
                            <p class="resume-empty">Contact details have not been added yet.</p>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="resume-card" aria-labelledby="resume-skills-title">
                    <h2 class="resume-section-title" id="resume-skills-title">
                        <span class="resume-section-icon"><i class="bi bi-stars" aria-hidden="true"></i></span>
                        Skills
                    </h2>
                    <?php if ($resumeSections['skill']): ?>
                        <div class="resume-skills">
                            <?php foreach ($resumeSections['skill'] as $skill): ?>
                                <span class="resume-skill">
                                    <i class="bi bi-check2-circle" aria-hidden="true"></i><?= e($skill['title']) ?>
                                </span>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="resume-empty">No published skills are available yet.</p>
                    <?php endif; ?>
                </section>

                <section class="resume-card" aria-labelledby="resume-certificates-title">
                    <h2 class="resume-section-title" id="resume-certificates-title">
                        <span class="resume-section-icon"><i class="bi bi-award" aria-hidden="true"></i></span>
                        Certifications
                    </h2>
                    <?php if ($resumeSections['certificate']): ?>
                        <?php foreach ($resumeSections['certificate'] as $entry): ?>
                            <?php
                            $dateRange = $formatResumeDate($entry['start_date'] ?? null);
                            $meta = trim((string)($entry['organization'] ?? ''));
                            $description = $entryDescription($entry);
                            ?>
                            <article class="resume-entry">
                                <div class="resume-entry-heading">
                                    <h3><?= e($entry['title']) ?></h3>
                                    <?php if ($dateRange !== ''): ?><span class="resume-entry-date"><?= e($dateRange) ?></span><?php endif; ?>
                                </div>
                                <?php if ($meta !== ''): ?><p class="resume-entry-meta"><?= e($meta) ?></p><?php endif; ?>
                                <?php if ($description !== ''): ?><p class="resume-entry-description"><?= e($description) ?></p><?php endif; ?>
                            </article>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="resume-empty">No published certifications are available yet.</p>
                    <?php endif; ?>
                </section>
            </aside>
        </div>

        <p class="resume-footer mb-0">
            Updated <?= e(date('F Y')) ?> · <a href="index.php">Back to portfolio</a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
