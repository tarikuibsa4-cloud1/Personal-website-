
<?php
// =====================================================
// PERSONAL PORTFOLIO WEBSITE - ABOUT PAGE
// File: about.php
// PHP + MySQL + Bootstrap 5
// Custom CSS and JavaScript are inline
// =====================================================

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

// ---------- HELPER FUNCTIONS ----------

function getAboutContents($pdo, $type, $limit = 20) {
    try {
        $stmt = $pdo->prepare("
            SELECT id, title, slug, excerpt, content, featured_image, created_at
            FROM contents
            WHERE type = ? AND status = 'published'
            ORDER BY created_at DESC
            LIMIT " . (int)$limit
        );

        $stmt->execute([$type]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $ex) {
        return [];
    }
}

// ---------- PERSONAL INFORMATION ----------

$siteName = getSetting('site_name', 'My Portfolio');
$ownerName = getSetting('owner_name', 'Your Name');
$profession = getSetting('profession', 'Web Developer');

$profileImage = imagePath(
    getSetting('profile_image', '')
);

$aboutText = getSetting(
    'about_text',
    'I am passionate about technology, creativity, and building meaningful digital experiences.'
);

$shortBio = getSetting(
    'short_bio',
    'A creative professional passionate about learning, innovation, and technology.'
);

$email = getSetting('email', 'your-email@example.com');
$location = getSetting('location', 'Your Location');

$facebook = getSetting('facebook', '');
$telegram = getSetting('telegram', '');
$linkedin = getSetting('linkedin', '');
$github = getSetting('github', '');

// ---------- ABOUT PAGE CONTENT ----------

$education = getAboutContents($pdo, 'education');
$experience = getAboutContents($pdo, 'experience');
$skills = getAboutContents($pdo, 'skill', 30);
$services = getAboutContents($pdo, 'service');
$certificates = getAboutContents($pdo, 'certificate');
$aboutPosts = getAboutContents($pdo, 'about', 50);

// ---------- INITIALS ----------

$initials = '';

foreach (preg_split('/\s+/', trim($ownerName)) as $word) {
    if ($word !== '') {
        $initials .= strtoupper(substr($word, 0, 1));
    }
}

$initials = substr($initials, 0, 2);

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>About Me | <?= e($siteName) ?></title>

    <meta name="description" content="<?= e($shortBio) ?>">
    <meta name="author" content="<?= e($ownerName) ?>">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        /* =====================================
           GLOBAL DESIGN
        ===================================== */

        :root {
            --primary: #6957e8;
            --primary-dark: #5140c8;
            --secondary: #16b8a6;
            --dark: #151629;
            --text: #626579;
            --light: #f7f8fc;
            --white: #ffffff;
            --border: #e9eaf1;
            --shadow: 0 15px 45px rgba(27,29,65,0.08);
            --radius: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            scroll-padding-top: 90px;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--dark);
            background: white;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
        }

        a {
            text-decoration: none;
        }

        .section-padding {
            padding: 90px 0;
        }

        .section-label {
            color: var(--primary);
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            display: inline-block;
            margin-bottom: 12px;
        }

        .section-title {
            font-size: clamp(30px, 4vw, 43px);
            letter-spacing: -1.5px;
            margin-bottom: 16px;
        }

        .section-description {
            color: var(--text);
            line-height: 1.8;
            max-width: 650px;
        }

        .btn-primary-custom {
            background: var(--primary);
            color: white;
            border: 1px solid var(--primary);
            padding: 14px 26px;
            border-radius: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            transition: 0.3s;
        }

        .btn-primary-custom:hover {
            background: var(--primary-dark);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(105,87,232,0.25);
        }

        .btn-outline-custom {
            border: 1px solid var(--border);
            color: var(--dark);
            padding: 14px 26px;
            border-radius: 12px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            transition: 0.3s;
        }

        .btn-outline-custom:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-3px);
        }


        /* =====================================
           PAGE HERO
        ===================================== */

        .page-hero {
            padding: 95px 0 85px;
            background:
                radial-gradient(circle at 85% 20%, rgba(105,87,232,0.12), transparent 30%),
                radial-gradient(circle at 10% 90%, rgba(22,184,166,0.08), transparent 25%),
                #fbfbff;
            text-align: center;
        }

        .page-hero h1 {
            font-size: clamp(40px, 6vw, 60px);
            letter-spacing: -2px;
            margin-bottom: 18px;
        }

        .page-hero h1 span {
            color: var(--primary);
        }

        .breadcrumb {
            justify-content: center;
            margin-bottom: 0;
        }

        .breadcrumb-item a {
            color: var(--primary);
        }

        .breadcrumb-item.active {
            color: var(--text);
        }


        /* =====================================
           ABOUT PROFILE
        ===================================== */

        .profile-image-wrapper {
            position: relative;
            padding: 20px;
        }

        .profile-image {
            width: 100%;
            height: 470px;
            object-fit: cover;
            border-radius: 25px;
            background: linear-gradient(135deg,#dedaff,#c7f4eb);
            box-shadow: var(--shadow);
        }

        .profile-placeholder {
            height: 470px;
            width: 100%;
            border-radius: 25px;
            background: linear-gradient(135deg,#dedaff,#c7f4eb);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 100px;
            font-weight: 800;
        }

        .profile-decoration {
            position: absolute;
            width: 120px;
            height: 120px;
            background: var(--primary);
            opacity: 0.1;
            border-radius: 25px;
            bottom: 0;
            left: 0;
            z-index: -1;
        }

        .profile-badge {
            position: absolute;
            bottom: 45px;
            right: 0;
            background: white;
            padding: 18px 22px;
            border-radius: 15px;
            box-shadow: var(--shadow);
            font-weight: 800;
        }

        .profile-badge i {
            color: var(--primary);
            margin-right: 7px;
        }

        .about-text {
            color: var(--text);
            line-height: 2;
            font-size: 15px;
        }

        .about-post-card {
            height: 100%;
            padding: 28px;
            border: 1px solid var(--border);
            border-radius: 17px;
            background: var(--white);
            box-shadow: var(--shadow);
        }

        .about-post-card h3 {
            font-size: 21px;
            margin-bottom: 12px;
        }

        .about-content-image {
            display: block;
            width: 100%;
            max-height: 230px;
            margin-bottom: 16px;
            border-radius: 12px;
            object-fit: cover;
        }

        .about-post-image {
            max-height: 360px;
        }

        .about-post-summary,
        .about-post-content {
            color: var(--text);
            line-height: 1.9;
        }

        .about-post-content {
            white-space: normal;
            overflow-wrap: anywhere;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 13px;
            margin-bottom: 19px;
        }

        .info-icon {
            width: 46px;
            height: 46px;
            border-radius: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            background: #efedff;
            font-size: 20px;
            flex-shrink: 0;
        }

        .info-item h6 {
            margin-bottom: 4px;
            font-size: 14px;
        }

        .info-item span {
            color: var(--text);
            font-size: 13px;
            word-break: break-word;
        }


        /* =====================================
           SKILLS
        ===================================== */

        .skills-section {
            background: var(--light);
        }

        .skill-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px 15px;
            text-align: center;
            height: 100%;
            transition: 0.3s;
        }

        .skill-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow);
            border-color: var(--primary);
        }

        .skill-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #efedff;
            color: var(--primary);
            border-radius: 15px;
            font-size: 25px;
        }

        .skill-card h6 {
            font-size: 14px;
            margin: 0;
        }


        /* =====================================
           TIMELINE
        ===================================== */

        .timeline {
            position: relative;
            padding-left: 35px;
        }

        .timeline::before {
            content: "";
            position: absolute;
            left: 9px;
            top: 8px;
            bottom: 10px;
            width: 2px;
            background: #dedafc;
        }

        .timeline-item {
            position: relative;
            background: white;
            border: 1px solid var(--border);
            border-radius: 17px;
            padding: 25px;
            margin-bottom: 22px;
            transition: 0.3s;
        }

        .timeline-item:hover {
            transform: translateX(5px);
            box-shadow: var(--shadow);
        }

        .timeline-item::before {
            content: "";
            position: absolute;
            width: 17px;
            height: 17px;
            border-radius: 50%;
            background: var(--primary);
            border: 4px solid #e8e5ff;
            left: -34px;
            top: 28px;
        }

        .timeline-item h5 {
            font-size: 18px;
            margin-bottom: 8px;
        }

        .timeline-item p {
            color: var(--text);
            line-height: 1.8;
            margin-bottom: 0;
        }

        .timeline-date {
            display: inline-block;
            color: var(--primary);
            background: #efedff;
            padding: 6px 12px;
            border-radius: 50px;
            font-size: 11px;
            font-weight: 800;
            margin-bottom: 12px;
        }


        /* =====================================
           SERVICES
        ===================================== */

        .service-card {
            background: white;
            padding: 30px;
            border: 1px solid var(--border);
            border-radius: 19px;
            height: 100%;
            transition: 0.3s;
        }

        .service-card:hover {
            transform: translateY(-7px);
            box-shadow: var(--shadow);
            border-color: var(--primary);
        }

        .service-icon {
            width: 58px;
            height: 58px;
            border-radius: 16px;
            background: #efedff;
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 22px;
        }

        .service-card h5 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .service-card p {
            color: var(--text);
            line-height: 1.8;
            font-size: 14px;
            margin: 0;
        }


        /* =====================================
           CERTIFICATES
        ===================================== */

        .certificate-card {
            height: 100%;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 25px;
            transition: 0.3s;
            background: white;
        }

        .certificate-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow);
        }

        .certificate-card img {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 12px;
            margin-bottom: 18px;
        }

        .certificate-icon {
            height: 190px;
            background: linear-gradient(135deg,#efedff,#d9f7f0);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 55px;
            margin-bottom: 18px;
        }

        .certificate-card h5 {
            font-size: 17px;
            margin-bottom: 8px;
        }

        .certificate-card p {
            color: var(--text);
            font-size: 13px;
            line-height: 1.7;
        }


        /* =====================================
           CALL TO ACTION
        ===================================== */

        .cta-section {
            background: linear-gradient(120deg,#5140c8,#7969ed);
            padding: 75px 20px;
            text-align: center;
            color: white;
        }

        .cta-section h2 {
            font-size: clamp(30px,4vw,42px);
            margin-bottom: 15px;
        }

        .cta-section p {
            color: rgba(255,255,255,0.8);
            line-height: 1.8;
            max-width: 600px;
            margin: 0 auto 28px;
        }

        .cta-button {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 14px 27px;
            border-radius: 12px;
            background: white;
            color: var(--primary);
            font-weight: 800;
            transition: 0.3s;
        }

        .cta-button:hover {
            color: var(--primary-dark);
            transform: translateY(-4px);
        }


        /* =====================================
           FOOTER
        ===================================== */

        footer {
            background: #10111f;
            color: #b9bbcc;
            padding: 28px 0;
        }

        footer a {
            color: #b9bbcc;
            transition: 0.3s;
        }

        footer a:hover {
            color: white;
        }

        .footer-social {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
        }


        /* =====================================
           BACK TO TOP
        ===================================== */

        #backToTop {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 48px;
            height: 48px;
            border: none;
            border-radius: 13px;
            background: var(--primary);
            color: white;
            font-size: 20px;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            cursor: pointer;
        }


        /* =====================================
           RESPONSIVE DESIGN
        ===================================== */

        @media(max-width:991px) {

            .navbar-nav {
                padding: 15px 0;
            }

            .profile-image,
            .profile-placeholder {
                height: 390px;
            }

            .profile-badge {
                right: 20px;
            }

        }

        @media(max-width:576px) {

            .section-padding {
                padding: 65px 0;
            }

            .page-hero {
                padding: 70px 0 65px;
            }

            .profile-image,
            .profile-placeholder {
                height: 320px;
            }

            .profile-badge {
                bottom: 35px;
                font-size: 13px;
            }

            .timeline {
                padding-left: 28px;
            }

            .timeline-item::before {
                left: -27px;
            }

            .footer-social {
                justify-content: flex-start;
                margin-top: 15px;
            }

        }

    </style>

</head>

<body>


<?php require __DIR__ . '/includes/header.php'; ?>

<!-- =====================================
     PAGE HERO
===================================== -->

<section class="page-hero">

    <div class="container">

        <span class="section-label">Get to Know Me</span>

        <h1>About <span>Me</span></h1>

        <p class="section-description mx-auto mb-4">
            Discover my background, journey, skills, experience,
            and the passion behind my work.
        </p>

        <nav aria-label="breadcrumb">

            <ol class="breadcrumb">

                <li class="breadcrumb-item">
                    <a href="index.php">Home</a>
                </li>

                <li class="breadcrumb-item active">
                    About
                </li>

            </ol>

        </nav>

    </div>

</section>


<!-- =====================================
     PERSONAL PROFILE SECTION
===================================== -->

<section class="section-padding">

    <div class="container">

        <div class="row align-items-center g-5">

            <!-- PROFILE IMAGE -->

            <div class="col-lg-5">

                <div class="profile-image-wrapper">

                    <?php if ($profileImage): ?>

                        <img src="<?= e($profileImage) ?>"
                             alt="<?= e($ownerName) ?>"
                             class="profile-image">

                    <?php else: ?>

                        <div class="profile-placeholder">
                            <?= e($initials) ?>
                        </div>

                    <?php endif; ?>

                    <div class="profile-decoration"></div>

                    <div class="profile-badge">
                        <i class="bi bi-patch-check-fill"></i>
                        <?= e($profession) ?>
                    </div>

                </div>

            </div>


            <!-- PERSONAL INFORMATION -->

            <div class="col-lg-7">

                <span class="section-label">Who I Am</span>

                <h2 class="section-title">
                    Hello! I'm <?= e($ownerName) ?>
                </h2>

                <h5 class="mb-4" style="color:var(--primary);">
                    <?= e($profession) ?>
                </h5>

                <div class="about-text mb-4">
                    <?= nl2br(e($aboutText)) ?>
                </div>

                <div class="row">

                    <div class="col-sm-6">

                        <div class="info-item">

                            <div class="info-icon">
                                <i class="bi bi-person"></i>
                            </div>

                            <div>
                                <h6>Full Name</h6>
                                <span><?= e($ownerName) ?></span>
                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="info-item">

                            <div class="info-icon">
                                <i class="bi bi-briefcase"></i>
                            </div>

                            <div>
                                <h6>Profession</h6>
                                <span><?= e($profession) ?></span>
                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="info-item">

                            <div class="info-icon">
                                <i class="bi bi-envelope"></i>
                            </div>

                            <div>
                                <h6>Email</h6>
                                <span><?= e($email) ?></span>
                            </div>

                        </div>

                    </div>

                    <div class="col-sm-6">

                        <div class="info-item">

                            <div class="info-icon">
                                <i class="bi bi-geo-alt"></i>
                            </div>

                            <div>
                                <h6>Location</h6>
                                <span><?= e($location) ?></span>
                            </div>

                        </div>

                    </div>

                </div>

                <div class="d-flex flex-wrap gap-3 mt-3">

                    <a href="contact.php" class="btn-primary-custom">
                        Hire Me <i class="bi bi-arrow-up-right"></i>
                    </a>

                    <a href="projects.php" class="btn-outline-custom">
                        My Projects <i class="bi bi-folder2-open"></i>
                    </a>

                </div>

            </div>

        </div>

    </div>

</section>


<?php if (!empty($aboutPosts)): ?>

<section class="section-padding" id="about-posts">

    <div class="container">

        <div class="text-center mb-5">
            <span class="section-label">More About Me</span>
            <h2 class="section-title">My Story</h2>
        </div>

        <div class="row g-4">

            <?php foreach ($aboutPosts as $post): ?>

                <div class="col-12">
                    <article class="about-post-card">
                        <?php $postImage = imagePath($post['featured_image'] ?? ''); ?>
                        <?php if ($postImage !== ''): ?>
                            <img
                                class="about-content-image about-post-image"
                                src="<?= e($postImage) ?>"
                                alt="<?= e($post['title']) ?>"
                                loading="lazy"
                            >
                        <?php endif; ?>
                        <h3><?= e($post['title']) ?></h3>

                        <?php if (!empty($post['excerpt'])): ?>
                            <p class="about-post-summary mb-3">
                                <?= e($post['excerpt']) ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($post['content'])): ?>
                            <div class="about-post-content">
                                <?= nl2br(e($post['content'])) ?>
                            </div>
                        <?php endif; ?>
                    </article>
                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     SKILLS SECTION
===================================== -->

<?php if (!empty($skills)): ?>

<section class="skills-section section-padding" id="skills">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">My Expertise</span>

            <h2 class="section-title">Skills & Technologies</h2>

            <p class="section-description mx-auto">
                My technical knowledge and professional abilities
                help me transform ideas into useful solutions.
            </p>

        </div>

        <div class="row g-4 justify-content-center">

            <?php foreach ($skills as $skill): ?>

                <div class="col-6 col-md-4 col-lg-3">

                    <div class="skill-card">

                        <?php $skillImage = imagePath($skill['featured_image'] ?? ''); ?>
                        <?php if ($skillImage !== ''): ?>
                            <img
                                class="about-content-image"
                                src="<?= e($skillImage) ?>"
                                alt="<?= e($skill['title']) ?>"
                                loading="lazy"
                            >
                        <?php else: ?>
                            <div class="skill-icon">
                                <i class="bi bi-code-slash"></i>
                            </div>
                        <?php endif; ?>

                        <h6><?= e($skill['title']) ?></h6>

                        <?php if (!empty($skill['excerpt'])): ?>
                            <small class="text-secondary d-block mt-2">
                                <?= e($skill['excerpt']) ?>
                            </small>
                        <?php endif; ?>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     EDUCATION SECTION
===================================== -->

<?php if (!empty($education)): ?>

<section class="section-padding" id="education">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4">

                <span class="section-label">My Background</span>

                <h2 class="section-title">
                    Education
                </h2>

                <p class="section-description">
                    My educational journey and academic achievements
                    have helped build my knowledge and professional skills.
                </p>

            </div>

            <div class="col-lg-8">

                <div class="timeline">

                    <?php foreach ($education as $item): ?>

                        <div class="timeline-item">

                            <?php $educationImage = imagePath($item['featured_image'] ?? ''); ?>
                            <?php if ($educationImage !== ''): ?>
                                <img
                                    class="about-content-image"
                                    src="<?= e($educationImage) ?>"
                                    alt="<?= e($item['title']) ?>"
                                    loading="lazy"
                                >
                            <?php endif; ?>

                            <span class="timeline-date">
                                <?= e(date('Y', strtotime($item['created_at']))) ?>
                            </span>

                            <h5><?= e($item['title']) ?></h5>

                            <p>
                                <?= e($item['excerpt'] ?: strip_tags($item['content'])) ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     EXPERIENCE SECTION
===================================== -->

<?php if (!empty($experience)): ?>

<section class="skills-section section-padding" id="experience">

    <div class="container">

        <div class="row">

            <div class="col-lg-4 mb-4">

                <span class="section-label">Professional Journey</span>

                <h2 class="section-title">
                    Work Experience
                </h2>

                <p class="section-description">
                    My professional experience, responsibilities,
                    and the knowledge I have gained throughout my journey.
                </p>

            </div>

            <div class="col-lg-8">

                <div class="timeline">

                    <?php foreach ($experience as $item): ?>

                        <div class="timeline-item">

                            <?php $experienceImage = imagePath($item['featured_image'] ?? ''); ?>
                            <?php if ($experienceImage !== ''): ?>
                                <img
                                    class="about-content-image"
                                    src="<?= e($experienceImage) ?>"
                                    alt="<?= e($item['title']) ?>"
                                    loading="lazy"
                                >
                            <?php endif; ?>

                            <span class="timeline-date">
                                <?= e(date('M Y', strtotime($item['created_at']))) ?>
                            </span>

                            <h5><?= e($item['title']) ?></h5>

                            <p>
                                <?= e($item['excerpt'] ?: strip_tags($item['content'])) ?>
                            </p>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     SERVICES SECTION
===================================== -->

<?php if (!empty($services)): ?>

<section class="section-padding" id="services">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">What I Can Do</span>

            <h2 class="section-title">My Services</h2>

            <p class="section-description mx-auto">
                Professional services and solutions that I can provide
                to help individuals and businesses achieve their goals.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach ($services as $service): ?>

                <div class="col-md-6 col-lg-4">

                    <div class="service-card">

                        <?php $serviceImage = imagePath($service['featured_image'] ?? ''); ?>
                        <?php if ($serviceImage !== ''): ?>
                            <img
                                class="about-content-image"
                                src="<?= e($serviceImage) ?>"
                                alt="<?= e($service['title']) ?>"
                                loading="lazy"
                            >
                        <?php endif; ?>

                        <div class="service-icon">
                            <i class="bi bi-lightbulb"></i>
                        </div>

                        <h5><?= e($service['title']) ?></h5>

                        <p>
                            <?= e($service['excerpt'] ?: strip_tags($service['content'])) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     CERTIFICATES SECTION
===================================== -->

<?php if (!empty($certificates)): ?>

<section class="skills-section section-padding" id="certificates">

    <div class="container">

        <div class="text-center mb-5">

            <span class="section-label">Achievements</span>

            <h2 class="section-title">Certificates & Awards</h2>

            <p class="section-description mx-auto">
                Professional certificates, completed courses,
                and achievements from my learning journey.
            </p>

        </div>

        <div class="row g-4">

            <?php foreach ($certificates as $certificate): ?>

                <?php $certificateImage = imagePath($certificate['featured_image'] ?? ''); ?>

                <div class="col-md-6 col-lg-4">

                    <div class="certificate-card">

                        <?php if ($certificateImage): ?>

                            <img src="<?= e($certificateImage) ?>"
                                 alt="<?= e($certificate['title']) ?>">

                        <?php else: ?>

                            <div class="certificate-icon">
                                <i class="bi bi-award"></i>
                            </div>

                        <?php endif; ?>

                        <h5><?= e($certificate['title']) ?></h5>

                        <p>
                            <?= e($certificate['excerpt'] ?: strip_tags($certificate['content'])) ?>
                        </p>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<?php endif; ?>


<!-- =====================================
     CALL TO ACTION
===================================== -->

<section class="cta-section">

    <div class="container">

        <h2>Have a Project in Mind?</h2>

        <p>
            I am always interested in new opportunities,
            creative ideas, and meaningful collaborations.
            Let's discuss how we can work together.
        </p>

        <a href="contact.php" class="cta-button">
            Let's Work Together
            <i class="bi bi-arrow-up-right"></i>
        </a>

    </div>

</section>


<?php
$footerSocialLinks = [
    ['url' => $facebook, 'icon' => 'bi-facebook', 'label' => 'Facebook'],
    ['url' => $telegram, 'icon' => 'bi-telegram', 'label' => 'Telegram'],
    ['url' => $linkedin, 'icon' => 'bi-linkedin', 'label' => 'LinkedIn'],
    ['url' => $github, 'icon' => 'bi-github', 'label' => 'GitHub']
];
require __DIR__ . '/includes/footer.php';
?>


<!-- BACK TO TOP -->

<button id="backToTop" type="button" aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
</button>


<!-- =====================================
     JAVASCRIPT
===================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// Back to top button
const backToTop = document.getElementById('backToTop');

window.addEventListener('scroll', function() {

    if (window.scrollY > 350) {
        backToTop.style.display = 'flex';
    } else {
        backToTop.style.display = 'none';
    }

});

backToTop.addEventListener('click', function() {

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });

});


// Close mobile menu after selecting a link
document.querySelectorAll('.navbar-nav .nav-link').forEach(function(link) {

    link.addEventListener('click', function() {

        const navbar = document.getElementById('siteHeaderNavigation');

        if (navbar.classList.contains('show')) {
            bootstrap.Collapse.getOrCreateInstance(navbar).hide();
        }

    });

});

</script>

</body>
</html>
