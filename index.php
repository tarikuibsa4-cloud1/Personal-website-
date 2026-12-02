
<?php
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/social-links.php';

/* =========================
   SECURITY AND HELPERS
========================= */

/* =========================
   WEBSITE SETTINGS
========================= */

$siteName = getSetting('site_name', 'My Portfolio');
$owner = getSetting('owner_name', 'Your Name');
$profession = getSetting('profession', 'Web Developer');
$heroTitle = getSetting('hero_title', 'Building Digital Experiences That Matter.');
$heroSubtitle = getSetting(
    'hero_subtitle',
    'I create modern, creative, and user-friendly digital solutions.'
);
$aboutText = getSetting(
    'about_text',
    'I am passionate about technology, creativity, and building useful digital experiences.'
);

$email = getSetting('email', 'hello@example.com');
$location = getSetting('location', 'Ethiopia');

$profileImage = imagePath(
    getSetting('profile_image', ''),
    'https://placehold.co/600x700/6957e8/ffffff?text=Your+Photo'
);

$skills = getContents('skill', 12);
$stories = getContents('story', 3);
$projects = getContents('project', 6);
$blogs = getContents('blog', 3);

$year = date('Y');

$socialLinks = getConfiguredSocialLinks();

$homepagePrimaryLinks = [
    'index.php' => ['label' => 'Home', 'icon' => 'bi-house-door', 'tone' => 'violet'],
    'about.php' => ['label' => 'About', 'icon' => 'bi-person', 'tone' => 'blue'],
    'projects.php' => ['label' => 'Projects', 'icon' => 'bi-grid', 'tone' => 'teal'],
    'services.php' => ['label' => 'Services', 'icon' => 'bi-briefcase', 'tone' => 'amber'],
    'stories.php' => ['label' => 'Stories', 'icon' => 'bi-journal-richtext', 'tone' => 'rose'],
    'blog.php' => ['label' => 'Blog', 'icon' => 'bi-pencil-square', 'tone' => 'cyan'],
    'forum.php' => ['label' => 'Forum', 'icon' => 'bi-chat-square-text', 'tone' => 'indigo']
];

$homepageMoreLinks = [
    'skills.php' => ['label' => 'Skills', 'icon' => 'bi-stars', 'tone' => 'violet'],
    'education.php' => ['label' => 'Education', 'icon' => 'bi-mortarboard', 'tone' => 'blue'],
    'experience.php' => ['label' => 'Experience', 'icon' => 'bi-briefcase', 'tone' => 'teal'],
    'certificates.php' => ['label' => 'Certificates', 'icon' => 'bi-award', 'tone' => 'amber'],
    'testimonials.php' => ['label' => 'Testimonials', 'icon' => 'bi-chat-quote', 'tone' => 'rose'],
    'resume.php' => ['label' => 'Resume', 'icon' => 'bi-file-earmark-person', 'tone' => 'cyan'],
    'faq.php' => ['label' => 'FAQ', 'icon' => 'bi-question-circle', 'tone' => 'indigo'],
    'search.php' => ['label' => 'Search', 'icon' => 'bi-search', 'tone' => 'violet'],
    'privacy-policy.php' => ['label' => 'Privacy policy', 'icon' => 'bi-shield-check', 'tone' => 'blue'],
    'terms-and-conditions.php' => ['label' => 'Terms and conditions', 'icon' => 'bi-file-text', 'tone' => 'teal'],
    'sitemap.php' => ['label' => 'Sitemap', 'icon' => 'bi-diagram-3', 'tone' => 'amber']
];

$homepagePageGroups = [
    [
        'title' => 'Portfolio',
        'description' => 'Explore my background, work, and expertise.',
        'icon' => 'bi-person-workspace',
        'pages' => [
            ['Home', 'index.php', 'bi-house-door', 'violet'],
            ['About', 'about.php', 'bi-person', 'blue'],
            ['Projects', 'projects.php', 'bi-grid', 'teal'],
            ['Services', 'services.php', 'bi-briefcase', 'amber'],
            ['Skills', 'skills.php', 'bi-stars', 'rose'],
            ['Education', 'education.php', 'bi-mortarboard', 'cyan'],
            ['Experience', 'experience.php', 'bi-building', 'indigo'],
            ['Certificates', 'certificates.php', 'bi-award', 'violet'],
            ['Resume', 'resume.php', 'bi-file-earmark-person', 'blue']
        ]
    ],
    [
        'title' => 'Stories & community',
        'description' => 'Read updates and join the conversation.',
        'icon' => 'bi-chat-heart',
        'pages' => [
            ['Stories', 'stories.php', 'bi-journal-richtext', 'rose'],
            ['Blog', 'blog.php', 'bi-pencil-square', 'cyan'],
            ['Forum', 'forum.php', 'bi-chat-square-text', 'indigo'],
            ['FAQ', 'faq.php', 'bi-question-circle', 'amber'],
            ['Testimonials', 'testimonials.php', 'bi-chat-quote', 'teal'],
            ['Contact', 'contact.php', 'bi-envelope', 'violet']
        ]
    ],
    [
        'title' => 'Resources & information',
        'description' => 'Search the site and review important information.',
        'icon' => 'bi-compass',
        'pages' => [
            ['Search', 'search.php', 'bi-search', 'blue'],
            ['Privacy policy', 'privacy-policy.php', 'bi-shield-check', 'teal'],
            ['Terms and conditions', 'terms-and-conditions.php', 'bi-file-text', 'amber'],
            ['Sitemap', 'sitemap.php', 'bi-diagram-3', 'rose']
        ]
    ]
];

$homepageCurrentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($owner) ?> | <?= e($profession) ?></title>

    <meta name="description"
          content="<?= e($heroSubtitle) ?>">

    <meta name="theme-color" content="#6957e8">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
          rel="stylesheet">

    <style>
    :root {
        --primary: #5b5ce2;
        --primary-dark: #4647c6;
        --secondary: #20a48a;
        --dark: #151b2b;
        --text: #5f687a;
        --light: #f6f7fa;
        --white: #ffffff;
        --border: #e7eaf0;
        --shadow: 0 18px 48px rgba(22, 31, 54, .08);
        --radius: 20px;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        scroll-behavior: smooth;
        scroll-padding-top: 85px;
    }

    body {
        font-family: 'DM Sans', sans-serif;
        color: var(--dark);
        background: var(--white);
        overflow-x: hidden;
        line-height: 1.7;
    }

    h1, h2, h3, h4, h5, h6 {
        font-family: 'Manrope', sans-serif;
        font-weight: 800;
        line-height: 1.25;
    }

    a {
        text-decoration: none;
    }

    img {
        max-width: 100%;
    }

    .section-padding {
        padding: 100px 0;
    }

    .section-heading {
        max-width: 650px;
        margin: 0 auto 55px;
        text-align: center;
    }

    .section-label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: var(--primary);
        background: rgba(105, 87, 232, .09);
        border-radius: 30px;
        padding: 7px 17px;
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 1.4px;
        margin-bottom: 17px;
    }

    .section-heading h2 {
        font-size: clamp(30px, 4vw, 43px);
        margin-bottom: 15px;
    }

    .section-heading p {
        color: var(--text);
        margin: 0;
    }

    .gradient-text {
        background: linear-gradient(120deg, var(--primary), #a45be8, var(--secondary));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent;
    }

    .btn-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 14px 25px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        color: white;
        font-weight: 700;
        border: none;
        box-shadow: 0 9px 24px rgba(105, 87, 232, .23);
        transition: .3s ease;
    }

    .btn-main:hover {
        color: white;
        transform: translateY(-4px);
        box-shadow: 0 14px 30px rgba(105, 87, 232, .32);
    }

    .btn-outline-main {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 9px;
        padding: 13px 24px;
        border: 1px solid #ded9ff;
        color: var(--primary);
        border-radius: 12px;
        font-weight: 700;
        transition: .3s;
    }

    .btn-outline-main:hover {
        color: white;
        background: var(--primary);
        border-color: var(--primary);
        transform: translateY(-3px);
    }

    /* HERO */

    .hero {
        position: relative;
        min-height: 720px;
        padding: 90px 0 100px;
        display: flex;
        align-items: center;
        background:
            radial-gradient(circle at 5% 15%, rgba(105,87,232,.10), transparent 32%),
            radial-gradient(circle at 90% 85%, rgba(22,184,166,.09), transparent 30%),
            #fbfbff;
        overflow: hidden;
    }

    .hero::before {
        content: '';
        position: absolute;
        width: 400px;
        height: 400px;
        border: 1px solid rgba(105,87,232,.10);
        border-radius: 50%;
        top: -200px;
        right: -100px;
    }

    .hero::after {
        content: '';
        position: absolute;
        width: 250px;
        height: 250px;
        border: 1px solid rgba(22,184,166,.15);
        border-radius: 50%;
        bottom: -130px;
        left: -70px;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-badge {
        display: inline-flex;
        align-items: center;
        gap: 9px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 50px;
        padding: 9px 16px;
        color: #565b70;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 5px 20px rgba(0,0,0,.04);
        margin-bottom: 24px;
    }

    .hero-badge span {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--secondary);
        box-shadow: 0 0 0 5px rgba(22,184,166,.12);
    }

    .hero h1 {
        font-size: clamp(40px, 5.3vw, 66px);
        letter-spacing: -2px;
        margin-bottom: 23px;
    }

    .hero-description {
        max-width: 580px;
        font-size: 17px;
        color: var(--text);
        margin-bottom: 30px;
    }

    .hero-buttons {
        display: flex;
        flex-wrap: wrap;
        gap: 13px;
        margin-bottom: 35px;
    }

    .hero-socials {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .hero-socials span {
        color: var(--text);
        font-size: 13px;
        font-weight: 700;
        margin-right: 5px;
    }

    .social-link {
        width: 44px;
        height: 44px;
        border: 1px solid var(--social-brand);
        border-radius: 50%;
        display: grid;
        place-items: center;
        color: var(--social-brand);
        background: white;
        box-shadow: 0 6px 16px rgba(24, 34, 58, .08);
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease, color .2s ease;
    }

    .social-link:hover {
        background: var(--social-brand);
        color: white;
        border-color: var(--social-brand);
        box-shadow: 0 9px 20px rgba(24, 34, 58, .16);
        transform: translateY(-3px);
    }

    .social-link:focus-visible {
        outline: 3px solid var(--social-brand);
        outline-offset: 3px;
    }

    .social-link i {
        font-size: 19px;
    }

    .hero-visual {
        position: relative;
        max-width: 430px;
        margin: 0 auto;
        padding: 20px;
    }

    .hero-image-frame {
        position: relative;
        z-index: 2;
        height: 490px;
        border-radius: 190px 190px 35px 35px;
        padding: 10px;
        background: linear-gradient(145deg, var(--primary), #b38af5, var(--secondary));
        box-shadow: 0 25px 60px rgba(82, 65, 180, .20);
    }

    .hero-image-frame img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: 180px 180px 27px 27px;
        background: #eee;
    }

    .floating-card {
        position: absolute;
        z-index: 3;
        background: white;
        padding: 15px 18px;
        border-radius: 16px;
        box-shadow: var(--shadow);
        display: flex;
        align-items: center;
        gap: 12px;
        animation: float 4s ease-in-out infinite;
    }

    .floating-card i {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: rgba(105,87,232,.1);
        color: var(--primary);
        display: grid;
        place-items: center;
        font-size: 21px;
    }

    .floating-card strong {
        display: block;
        font-size: 13px;
    }

    .floating-card small {
        color: var(--text);
        font-size: 11px;
    }

    .floating-one {
        top: 100px;
        left: -35px;
    }

    .floating-two {
        bottom: 65px;
        right: -25px;
        animation-delay: 1s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-12px); }
    }

    /* ABOUT */

    .about-section {
        background: white;
    }

    .about-image {
        position: relative;
        padding: 0 20px 20px 0;
    }

    .about-image img {
        width: 100%;
        height: 470px;
        object-fit: cover;
        border-radius: 25px;
        box-shadow: var(--shadow);
    }

    .about-image::after {
        content: '';
        position: absolute;
        width: 75%;
        height: 75%;
        bottom: 0;
        right: 0;
        border: 5px solid var(--primary);
        border-radius: 25px;
        z-index: -1;
    }

    .about-content h2 {
        font-size: clamp(30px, 4vw, 42px);
        margin-bottom: 20px;
    }

    .about-content p {
        color: var(--text);
        margin-bottom: 17px;
        white-space: pre-line;
    }

    .about-info {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin: 25px 0;
    }

    .info-item {
        display: flex;
        align-items: center;
        gap: 12px;
        color: var(--text);
        font-size: 13px;
        overflow-wrap: anywhere;
    }

    .info-item i {
        width: 39px;
        height: 39px;
        border-radius: 12px;
        background: rgba(105,87,232,.1);
        color: var(--primary);
        display: grid;
        place-items: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    /* SKILLS */

    .skills-section {
        background: var(--light);
    }

    .skill-card {
        height: 100%;
        padding: 25px;
        background: white;
        border: 1px solid var(--border);
        border-radius: 17px;
        transition: .3s ease;
    }

    .skill-card:hover {
        transform: translateY(-7px);
        box-shadow: var(--shadow);
        border-color: #d9d1ff;
    }

    .skill-icon {
        width: 48px;
        height: 48px;
        display: grid;
        place-items: center;
        border-radius: 14px;
        background: rgba(105,87,232,.1);
        color: var(--primary);
        font-size: 22px;
        margin-bottom: 18px;
    }

    .skill-card h5 {
        font-size: 16px;
        margin-bottom: 7px;
    }

    .skill-card p {
        font-size: 13px;
        color: var(--text);
        margin: 0;
    }

    /* STORIES */

    .stories-section {
        background: white;
    }

    .stories-carousel {
        padding-bottom: 38px;
    }

    .stories-carousel .carousel-item {
        padding: 8px 0;
    }

    .stories-carousel .carousel-control-prev,
    .stories-carousel .carousel-control-next {
        top: 50%;
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: var(--primary);
        opacity: .85;
        transform: translateY(-50%);
    }

    .stories-carousel .carousel-indicators {
        bottom: 0;
        margin-bottom: 0;
    }

    .stories-carousel .carousel-indicators [data-bs-target] {
        background-color: var(--primary);
    }

    .story-card {
        height: 100%;
        border-radius: var(--radius);
        padding: 30px;
        background: linear-gradient(145deg, #f4f1ff, #fff);
        border: 1px solid #e9e4ff;
        transition: .3s;
    }

    .story-card-image {
        display: block;
        width: 100%;
        height: 220px;
        margin-bottom: 20px;
        border-radius: 14px;
        object-fit: cover;
    }

    .story-card:hover {
        transform: translateY(-7px);
        box-shadow: var(--shadow);
    }

    .story-icon {
        width: 50px;
        height: 50px;
        display: grid;
        place-items: center;
        background: var(--primary);
        color: white;
        border-radius: 15px;
        font-size: 22px;
        margin-bottom: 20px;
    }

    .story-card h4 {
        font-size: 19px;
        margin-bottom: 12px;
    }

    .story-card p {
        color: var(--text);
        font-size: 14px;
        margin-bottom: 18px;
    }

    .text-link {
        color: var(--primary);
        font-weight: 800;
        font-size: 13px;
    }

    /* PROJECTS AND BLOGS */

    .projects-section {
        background: var(--light);
    }

    .content-card {
        height: 100%;
        overflow: hidden;
        border-radius: 20px;
        background: white;
        border: 1px solid var(--border);
        transition: .35s ease;
    }

    .content-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow);
    }

    .content-image {
        position: relative;
        height: 220px;
        overflow: hidden;
        background: #efedff;
    }

    .content-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: .5s;
    }

    .content-card:hover .content-image img {
        transform: scale(1.07);
    }

    .content-placeholder {
        height: 100%;
        display: grid;
        place-items: center;
        color: var(--primary);
        font-size: 55px;
    }

    .content-body {
        padding: 24px;
    }

    .content-meta {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        color: var(--text);
        font-size: 11px;
        margin-bottom: 12px;
    }

    .content-meta i {
        color: var(--primary);
        margin-right: 4px;
    }

    .content-body h4 {
        font-size: 18px;
        margin-bottom: 10px;
    }

    .content-body p {
        color: var(--text);
        font-size: 13px;
        margin-bottom: 17px;
    }

    /* CTA */

    .contact-section {
        background: white;
    }

    .contact-box {
        position: relative;
        overflow: hidden;
        padding: 65px 35px;
        border-radius: 28px;
        text-align: center;
        background: linear-gradient(120deg, #5140c8, #8066ee, #16a99b);
        color: white;
    }

    .contact-box::before,
    .contact-box::after {
        content: '';
        position: absolute;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
    }

    .contact-box::before {
        width: 350px;
        height: 350px;
        top: -230px;
        left: -100px;
    }

    .contact-box::after {
        width: 300px;
        height: 300px;
        bottom: -220px;
        right: -80px;
    }

    .contact-box-content {
        position: relative;
        z-index: 1;
    }

    .contact-box h2 {
        font-size: clamp(28px, 4vw, 42px);
        margin-bottom: 17px;
    }

    .contact-box p {
        max-width: 600px;
        margin: 0 auto 27px;
        color: rgba(255,255,255,.85);
    }

    .contact-box .btn {
        background: white;
        color: var(--primary);
        padding: 14px 26px;
        border-radius: 12px;
        font-weight: 800;
    }

    .contact-box .btn:hover {
        transform: translateY(-4px);
    }

    /* FOOTER */

    .footer {
        background: #151629;
        color: white;
        padding: 55px 0 20px;
    }

    .footer-brand {
        font-family: 'Manrope', sans-serif;
        font-size: 24px;
        font-weight: 800;
        color: white;
    }

    .footer-brand span {
        color: #a99cff;
    }

    .footer p {
        color: #a7a9bd;
        font-size: 13px;
    }

    .footer-links {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .footer-links a {
        color: #c4c5d1;
        font-size: 13px;
        transition: .3s;
    }

    .footer-links a:hover {
        color: white;
    }

    .footer-bottom {
        border-top: 1px solid rgba(255,255,255,.1);
        margin-top: 35px;
        padding-top: 20px;
        text-align: center;
        color: #a7a9bd;
        font-size: 12px;
    }

    /* BACK TO TOP */

    .back-to-top {
        position: fixed;
        right: 25px;
        bottom: 105px;
        width: 42px;
        height: 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: var(--primary);
        color: white;
        z-index: 1000;
        opacity: 0;
        visibility: hidden;
        transition: .3s;
        box-shadow: 0 5px 20px rgba(105,87,232,.25);
    }

    .back-to-top.show {
        opacity: 1;
        visibility: visible;
    }

    /* REVEAL ANIMATION */

    .reveal {
        opacity: 1;
        transform: none;
        transition: .7s ease;
    }

    html.reveal-enabled .reveal {
        opacity: 0;
        transform: translateY(25px);
    }

    html.reveal-enabled .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }

    @media (prefers-reduced-motion: reduce) {
        html.reveal-enabled .reveal {
            opacity: 1;
            transform: none;
        }
    }

    /* RESPONSIVE */

    @media(max-width: 991px) {
        .hero {
            padding-top: 65px;
            text-align: center;
        }

        .hero-description {
            margin-left: auto;
            margin-right: auto;
        }

        .hero-buttons,
        .hero-socials {
            justify-content: center;
        }

        .hero-visual {
            margin-top: 45px;
            max-width: 380px;
        }

        .hero-image-frame {
            height: 430px;
        }

        .section-padding {
            padding: 75px 0;
        }
    }

    @media(max-width: 576px) {
        .hero {
            padding: 55px 0 70px;
        }

        .hero h1 {
            letter-spacing: -1px;
        }

        .hero-description {
            font-size: 15px;
        }

        .hero-image-frame {
            height: 370px;
        }

        .floating-one {
            left: -5px;
        }

        .floating-two {
            right: -5px;
        }

        .about-info {
            grid-template-columns: 1fr;
        }

        .about-image img {
            height: 350px;
        }

        .contact-box {
            padding: 45px 22px;
        }

        .footer-links {
            gap: 13px;
        }

        .back-to-top {
            right: 17px;
            bottom: 90px;
        }
    }

    @media(prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }

    /* Modern layout refinements */

    @media(min-width: 1200px) {
        .container {
            max-width: 1200px;
        }
    }

    .skip-link {
        position: fixed;
        top: 12px;
        left: 12px;
        z-index: 1100;
        padding: 10px 16px;
        border-radius: 10px;
        background: var(--dark);
        color: white;
        transform: translateY(-160%);
        transition: transform .2s ease;
    }

    .skip-link:focus {
        color: white;
        transform: translateY(0);
    }

    :focus-visible {
        outline: 3px solid rgba(91, 92, 226, .55);
        outline-offset: 3px;
    }

    .section-padding {
        padding: 104px 0;
    }

    .section-heading {
        max-width: 720px;
        margin: 0 0 42px;
        text-align: left;
    }

    .section-heading h2 {
        letter-spacing: -.045em;
        font-size: clamp(30px, 3.8vw, 44px);
    }

    .section-heading p {
        max-width: 610px;
        font-size: 16px;
        line-height: 1.75;
    }

    .section-label {
        padding: 7px 13px;
        border: 1px solid rgba(91, 92, 226, .1);
        background: #f2f2ff;
        letter-spacing: 1px;
    }

    .hero {
        min-height: clamp(660px, calc(100svh - 74px), 820px);
        padding: 76px 0 84px;
        background:
            radial-gradient(circle at 5% 12%, rgba(91, 92, 226, .09), transparent 31%),
            radial-gradient(circle at 92% 84%, rgba(32, 164, 138, .08), transparent 29%),
            #fafbfe;
    }

    .hero .row {
        --bs-gutter-x: 4.5rem;
    }

    .hero-content {
        max-width: 680px;
    }

    .hero-badge {
        padding: 9px 14px;
        color: #485267;
        box-shadow: 0 6px 22px rgba(22, 31, 54, .045);
    }

    .hero h1 {
        max-width: 13ch;
        margin-bottom: 22px;
        font-size: clamp(42px, 5.2vw, 70px);
        line-height: 1.06;
        letter-spacing: -.065em;
    }

    .hero-description {
        max-width: 540px;
        font-size: clamp(16px, 1.35vw, 19px);
        line-height: 1.75;
    }

    .btn-main,
    .btn-outline-main {
        min-height: 50px;
        padding: 13px 22px;
        border-radius: 10px;
    }

    .btn-main {
        box-shadow: 0 8px 20px rgba(91, 92, 226, .2);
    }

    .hero-visual {
        max-width: 480px;
        padding: 16px 22px 22px;
    }

    .hero-image-frame {
        height: clamp(420px, 42vw, 560px);
        min-height: 420px;
        padding: 8px;
        border: 1px solid rgba(21, 27, 43, .08);
        border-radius: 28px;
        background: white;
        box-shadow: 0 28px 70px rgba(22, 31, 54, .15);
    }

    .hero-image-frame img {
        border-radius: 21px;
    }

    .floating-card {
        border: 1px solid rgba(231, 234, 240, .9);
        box-shadow: 0 14px 36px rgba(22, 31, 54, .12);
    }

    .about-image {
        padding: 0 22px 22px 0;
    }

    .about-image img {
        height: 500px;
        border-radius: 20px;
    }

    .about-content h2 {
        letter-spacing: -.05em;
    }

    .about-content > p {
        max-width: 650px;
        font-size: 16px;
        line-height: 1.8;
    }

    .info-item {
        min-width: 0;
        font-size: 14px;
    }

    .info-item span {
        overflow-wrap: anywhere;
    }

    .skill-card {
        padding: 27px;
        border-radius: 16px;
    }

    .skill-card:hover,
    .content-card:hover,
    .story-card:hover {
        transform: translateY(-5px);
    }

    .stories-carousel {
        padding-bottom: 42px;
    }

    .story-card {
        padding: 30px;
        border-color: var(--border);
        border-radius: 18px;
        background: white;
    }

    .story-card-image {
        height: 270px;
        border-radius: 12px;
    }

    .content-card {
        display: flex;
        flex-direction: column;
        border-radius: 17px;
    }

    .content-image {
        height: 240px;
    }

    .content-body {
        display: flex;
        flex: 1;
        flex-direction: column;
        align-items: flex-start;
        padding: 25px;
    }

    .content-body p {
        flex: 1;
        font-size: 14px;
        line-height: 1.7;
    }

    .content-body h4 {
        letter-spacing: -.025em;
        line-height: 1.4;
    }

    .text-link {
        display: inline-flex;
        align-items: center;
        gap: 7px;
    }

    .contact-box {
        padding: 72px 36px;
        border-radius: 24px;
        background: linear-gradient(120deg, #4647c6, #6665db 58%, #178f7c);
    }

    .contact-box .btn {
        min-height: 50px;
        padding: 13px 23px;
    }

    @media(max-width: 991px) {
        .section-padding {
            padding: 78px 0;
        }

        .hero {
            min-height: 0;
            padding: 66px 0 76px;
        }

        .hero .row {
            --bs-gutter-x: 1.5rem;
        }

        .hero-visual {
            max-width: 410px;
        }

        .hero-image-frame {
            height: 440px;
            min-height: 0;
        }

        .about-image img {
            height: 430px;
        }
    }

    @media(max-width: 576px) {
        .section-padding {
            padding: 62px 0;
        }

        .section-heading {
            margin-bottom: 30px;
        }

        .section-heading p {
            font-size: 15px;
        }

        .hero {
            padding: 52px 0 62px;
            text-align: center;
        }

        .hero h1,
        .hero-description {
            margin-right: auto;
            margin-left: auto;
        }

        .hero-buttons,
        .hero-socials {
            justify-content: center;
        }

        .hero-image-frame {
            height: 370px;
        }

        .floating-card {
            padding: 11px 12px;
        }

        .floating-card i {
            width: 36px;
            height: 36px;
        }

        .about-image img {
            height: 350px;
        }

        .story-card {
            padding: 22px;
        }

        .story-card-image {
            height: 210px;
        }

        .contact-box {
            padding: 48px 22px;
        }
    }

    :root {
        --sidebar-width: 258px;
        --home-header-height: 76px;
    }

    .home-header {
        position: fixed;
        z-index: 1020;
        top: 0;
        right: 0;
        left: var(--sidebar-width);
        height: var(--home-header-height);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 0 clamp(24px, 4vw, 56px);
        border-bottom: 1px solid var(--border);
        background: rgba(255, 255, 255, .94);
        backdrop-filter: blur(14px);
    }

    .home-header-context {
        min-width: 0;
        color: var(--text);
        font-size: 14px;
    }

    .home-header-context strong {
        color: var(--dark);
        font-weight: 700;
    }

    .home-header-mobile-brand {
        display: none;
    }

    .home-header-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .home-header-action,
    .home-header .dropdown-toggle {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 13px;
        border: 1px solid transparent;
        border-radius: 10px;
        background: transparent;
        color: #566074;
        font: inherit;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: .2s ease;
    }

    .home-header-action:hover,
    .home-header .dropdown-toggle:hover {
        border-color: var(--border);
        background: #f7f8fb;
        color: var(--dark);
    }

    .home-header .dropdown-menu {
        width: min(390px, calc(100vw - 24px));
        max-height: min(70vh, 480px);
        overflow-y: auto;
        margin-top: 9px;
        padding: 10px;
        border: 1px solid #e8ebf2;
        border-radius: 15px;
        box-shadow: 0 18px 42px rgba(22, 31, 54, .14);
    }

    .home-header .dropdown-item {
        margin: 3px 0;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 700;
        transition: color .18s ease, background-color .18s ease, border-color .18s ease;
    }

    .home-header .home-more-link {
        display: inline-flex;
        align-items: center;
        gap: 10px;
    }

    .home-more-link > span {
        flex: 1;
    }

    .home-header .home-more-link.tone-violet { color: #5741bb; background: #f2efff; border-color: #e3dcff; }
    .home-header .home-more-link.tone-blue { color: #2869ad; background: #eef5ff; border-color: #dce9fb; }
    .home-header .home-more-link.tone-teal { color: #087b68; background: #eaf8f4; border-color: #d2eee4; }
    .home-header .home-more-link.tone-amber { color: #996315; background: #fff6e8; border-color: #f4e7cd; }
    .home-header .home-more-link.tone-rose { color: #af436d; background: #fff0f5; border-color: #f5dce7; }
    .home-header .home-more-link.tone-cyan { color: #17778a; background: #ecf9fb; border-color: #d6eef1; }
    .home-header .home-more-link.tone-indigo { color: #4653bb; background: #eef1ff; border-color: #dfe3fb; }

    .home-header .home-more-link:hover,
    .home-header .home-more-link:focus {
        filter: brightness(.97);
        transform: translateX(2px);
    }

    .public-page-directory {
        background:
            radial-gradient(circle at 8% 8%, rgba(105,87,232,.08), transparent 28%),
            linear-gradient(180deg, #f8f9ff 0%, #fff 100%);
    }

    .public-page-group {
        height: 100%;
        padding: 30px;
        border: 1px solid #e8ebf3;
        border-radius: 20px;
        background: rgba(255,255,255,.92);
        box-shadow: 0 16px 38px rgba(22,31,54,.055);
    }

    .public-page-group-heading {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 24px;
    }

    .public-page-group-icon {
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        color: #5741bb;
        background: #f0edff;
        font-size: 19px;
    }

    .public-page-group-heading h3 {
        margin: 0 0 4px;
        color: var(--dark);
        font-size: 19px;
        font-weight: 800;
    }

    .public-page-group-heading p {
        margin: 0;
        color: var(--text);
        font-size: 14px;
        line-height: 1.6;
    }

    .public-page-buttons {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .public-page-button {
        min-height: 68px;
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
        padding: 15px 18px;
        border: 1px solid transparent;
        border-left-width: 4px;
        border-radius: 11px;
        font-size: 15px;
        font-weight: 750;
        line-height: 1.3;
        text-decoration: none;
        transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;
    }

    .public-page-button > i:first-child {
        flex: 0 0 auto;
        font-size: 20px;
    }

    .public-page-button-label {
        flex: 1;
        min-width: 0;
        overflow-wrap: anywhere;
    }

    .public-page-button-arrow {
        flex: 0 0 auto;
        opacity: .65;
        font-size: 13px;
    }

    .public-page-button:nth-child(odd):last-child {
        grid-column: 1 / -1;
        min-height: 78px;
        padding-right: 22px;
        padding-left: 22px;
        font-size: 17px;
    }

    .public-page-button:nth-child(odd):last-child > i:first-child {
        font-size: 23px;
    }

    .public-page-button:nth-child(odd):last-child .public-page-button-arrow {
        font-size: 15px;
    }

    .public-page-button:hover,
    .public-page-button:focus-visible {
        filter: saturate(1.12);
        box-shadow: 0 7px 16px rgba(22,31,54,.09);
        transform: translateY(-2px);
    }

    .public-page-button.tone-violet { color: #5741bb; background: #f2efff; border-color: #e3dcff; border-left-color: #765fe8; }
    .public-page-button.tone-blue { color: #2869ad; background: #eef5ff; border-color: #dce9fb; border-left-color: #4a8fdb; }
    .public-page-button.tone-teal { color: #087b68; background: #eaf8f4; border-color: #d2eee4; border-left-color: #35a878; }
    .public-page-button.tone-amber { color: #996315; background: #fff6e8; border-color: #f4e7cd; border-left-color: #e49a39; }
    .public-page-button.tone-rose { color: #af436d; background: #fff0f5; border-color: #f5dce7; border-left-color: #d96b9d; }
    .public-page-button.tone-cyan { color: #17778a; background: #ecf9fb; border-color: #d6eef1; border-left-color: #35a5ad; }
    .public-page-button.tone-indigo { color: #4653bb; background: #eef1ff; border-color: #dfe3fb; border-left-color: #6574da; }

    @media (max-width: 575px) {
        .public-page-group {
            padding: 20px;
        }

        .public-page-buttons {
            grid-template-columns: 1fr;
        }

        .public-page-button {
            min-height: 62px;
            padding: 13px 15px;
            font-size: 14px;
        }

        .public-page-button:nth-child(odd):last-child {
            min-height: 68px;
            font-size: 15px;
        }
    }

    .home-header-contact {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 9px 16px;
        border-radius: 10px;
        background: var(--primary);
        color: white;
        font-size: 14px;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        transition: .2s ease;
    }

    .home-sidebar {
        position: fixed;
        z-index: 1030;
        top: 0;
        bottom: 0;
        left: 0;
        width: var(--sidebar-width);
        display: flex;
        flex-direction: column;
        padding: 26px 18px 20px;
        border-right: 1px solid var(--border);
        background: #fff;
    }

    .home-sidebar-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 2px 9px 26px;
        color: var(--dark);
        font-family: 'Manrope', sans-serif;
        font-size: 17px;
        font-weight: 800;
        line-height: 1.25;
        overflow-wrap: anywhere;
        text-decoration: none;
    }

    .home-sidebar-brand:hover {
        color: var(--primary);
    }

    .home-sidebar-brand-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: grid;
        place-items: center;
        border-radius: 12px;
        background: #f0efff;
        color: var(--primary);
        font-size: 19px;
    }

    .home-sidebar-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 0 2px 24px;
        padding: 15px 12px;
        border: 1px solid #eef0f5;
        border-radius: 14px;
        background: #fafbfe;
    }

    .home-sidebar-avatar {
        position: relative;
        overflow: hidden;
        width: 42px;
        height: 42px;
        flex: 0 0 42px;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #edecff, #e5f7f3);
        color: var(--primary);
        font-size: 20px;
    }

    .home-sidebar-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .home-sidebar-avatar .home-sidebar-avatar-fallback {
        position: absolute;
        inset: 0;
        display: grid;
        place-items: center;
        border-radius: 13px;
        background: linear-gradient(145deg, #edecff, #e5f7f3);
    }

    .home-sidebar-avatar .home-sidebar-avatar-fallback[hidden] {
        display: none;
    }

    .home-sidebar-profile-copy {
        min-width: 0;
    }

    .home-sidebar-profile-copy strong,
    .home-sidebar-profile-copy span {
        display: block;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .home-sidebar-profile-copy strong {
        color: var(--dark);
        font-size: 13px;
        font-weight: 750;
    }

    .home-sidebar-profile-copy span {
        margin-top: 3px;
        color: var(--text);
        font-size: 11px;
    }

    .home-sidebar-label {
        margin: 0 10px 10px;
        color: #9299a8;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: 1.2px;
        text-transform: uppercase;
    }

    .home-primary-nav {
        display: flex;
        flex-direction: column;
        gap: 5px;
    }

    .home-nav-link {
        min-height: 46px;
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 10px 12px;
        border-radius: 11px;
        color: #697386;
        font-size: 14px;
        font-weight: 650;
        text-decoration: none;
        transition: .18s ease;
    }

    .home-nav-link i {
        width: 20px;
        color: #8992a4;
        font-size: 17px;
        text-align: center;
    }

    .home-nav-link:hover {
        background: #f6f6ff;
        color: var(--primary);
    }

    .home-nav-link:hover i {
        color: var(--primary);
    }

    .home-nav-link.active {
        background: #f0efff;
        color: var(--primary);
        font-weight: 750;
    }

    .home-nav-link.active i {
        color: var(--primary);
    }

    .home-header-action-more,
    .home-header .home-header-action-more.dropdown-toggle {
        color: #5741bb;
        background: #f2efff;
        border-color: #e1d9ff;
    }

    .home-header-action-ai {
        color: #087b68;
        background: #eaf8f4;
        border-color: #d3eee5;
    }

    .home-header-action-more:hover,
    .home-header .home-header-action-more.dropdown-toggle:hover {
        color: #46339f;
        background: #e8e2ff;
        border-color: #d3c8ff;
    }

    .home-header-action-ai:hover {
        color: #056351;
        background: #d9f1e8;
        border-color: #bde5d7;
    }

    .home-nav-link {
        border: 1px solid transparent;
        border-radius: 9px;
        font-weight: 700;
    }

    .home-nav-link.tone-violet,
    .home-nav-link.tone-violet i {
        color: #5741bb;
    }

    .home-nav-link.tone-violet { background: #f2efff; border-color: #e5deff; }
    .home-nav-link.tone-blue,
    .home-nav-link.tone-blue i { color: #2869ad; }
    .home-nav-link.tone-blue { background: #eef5ff; border-color: #dce9fb; }
    .home-nav-link.tone-teal,
    .home-nav-link.tone-teal i { color: #087b68; }
    .home-nav-link.tone-teal { background: #eaf8f4; border-color: #d5eee5; }
    .home-nav-link.tone-amber,
    .home-nav-link.tone-amber i { color: #996315; }
    .home-nav-link.tone-amber { background: #fff6e8; border-color: #f4e7cd; }
    .home-nav-link.tone-rose,
    .home-nav-link.tone-rose i { color: #af436d; }
    .home-nav-link.tone-rose { background: #fff0f5; border-color: #f5dce7; }
    .home-nav-link.tone-cyan,
    .home-nav-link.tone-cyan i { color: #17778a; }
    .home-nav-link.tone-cyan { background: #ecf9fb; border-color: #d6eef1; }
    .home-nav-link.tone-indigo,
    .home-nav-link.tone-indigo i { color: #4653bb; }
    .home-nav-link.tone-indigo { background: #eef1ff; border-color: #dfe3fb; }

    .home-nav-link.tone-violet:hover,
    .home-nav-link.tone-violet.active { background: #e8e2ff; }
    .home-nav-link.tone-blue:hover,
    .home-nav-link.tone-blue.active { background: #e1edff; }
    .home-nav-link.tone-teal:hover,
    .home-nav-link.tone-teal.active { background: #d9f1e8; }
    .home-nav-link.tone-amber:hover,
    .home-nav-link.tone-amber.active { background: #ffefd2; }
    .home-nav-link.tone-rose:hover,
    .home-nav-link.tone-rose.active { background: #ffe4ee; }
    .home-nav-link.tone-cyan:hover,
    .home-nav-link.tone-cyan.active { background: #dcf3f6; }
    .home-nav-link.tone-indigo:hover,
    .home-nav-link.tone-indigo.active { background: #e0e5ff; }

    .home-header-contact,
    .btn-main,
    .btn-outline-main,
    .contact-box .btn {
        min-height: 46px;
        border-radius: 9px;
        font-weight: 750;
        transition: transform .2s ease, box-shadow .2s ease, background-color .2s ease;
    }

    .home-header-contact,
    .btn-main {
        border: 1px solid #5547ce;
        background: linear-gradient(135deg, #6655e8, #5144c9);
        box-shadow: 0 7px 18px rgba(83, 68, 201, .2);
    }

    .home-header-contact:hover,
    .btn-main:hover {
        background: linear-gradient(135deg, #5746d7, #4539b8);
        box-shadow: 0 10px 24px rgba(83, 68, 201, .28);
    }

    .btn-outline-main {
        color: #086c5d;
        background: #e8f7f1;
        border: 1px solid #bfe7d7;
        box-shadow: 0 7px 18px rgba(8, 123, 104, .08);
    }

    .btn-outline-main:hover {
        color: #fff;
        background: #0c8b73;
        border-color: #0c8b73;
        box-shadow: 0 10px 24px rgba(8, 123, 104, .2);
    }

    .text-link {
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 13px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 750;
        text-decoration: none;
        transition: transform .2s ease, background-color .2s ease;
    }

    .text-link:hover {
        transform: translateY(-2px);
    }

    .stories-section .text-link {
        color: #5741bb;
        background: #f2efff;
        border-color: #e3dcff;
    }

    .stories-section .text-link:hover { color: #46339f; background: #e8e2ff; }
    .projects-section .text-link {
        color: #087b68;
        background: #eaf8f4;
        border-color: #d2eee4;
    }

    .projects-section .text-link:hover { color: #056351; background: #d9f1e8; }
    #blogs .text-link {
        color: #2869ad;
        background: #eef5ff;
        border-color: #dce9fb;
    }

    #blogs .text-link:hover { color: #1c548f; background: #e1edff; }

    .home-header .dropdown-item {
        margin: 3px 0;
        border-radius: 7px;
        transition: color .18s ease, background-color .18s ease;
    }

    .home-header .dropdown-item:hover,
    .home-header .dropdown-item:focus {
        color: #5146d8;
        background: #f0efff;
    }

    .contact-box .btn {
        color: #5146c8;
        background: #fff;
        border: 1px solid rgba(255,255,255,.75);
        box-shadow: 0 8px 18px rgba(22,31,54,.12);
    }

    .contact-box .btn:hover {
        color: #37349e;
        background: #f1efff;
        transform: translateY(-2px);
    }

    body.homepage-with-sidebar .site-footer-nav a,
    body.homepage-with-sidebar .site-footer-nav button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 38px;
        padding: 7px 11px;
        border: 1px solid transparent;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: transform .18s ease, background-color .18s ease;
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n+1),
    body.homepage-with-sidebar .site-footer-nav button:nth-child(6n+1) {
        color: #d7ceff;
        background: rgba(118, 95, 232, .2);
        border-color: rgba(174, 159, 255, .22);
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n+2) {
        color: #c4e0ff;
        background: rgba(74, 143, 219, .18);
        border-color: rgba(138, 187, 242, .2);
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n+3) {
        color: #b6f0dc;
        background: rgba(53, 168, 120, .18);
        border-color: rgba(117, 217, 171, .18);
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n+4) {
        color: #ffe0ad;
        background: rgba(228, 154, 57, .17);
        border-color: rgba(245, 193, 111, .18);
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n+5) {
        color: #ffc9df;
        background: rgba(217, 107, 157, .17);
        border-color: rgba(241, 161, 197, .2);
    }

    body.homepage-with-sidebar .site-footer-nav a:nth-child(6n) {
        color: #b8edf2;
        background: rgba(53, 165, 173, .17);
        border-color: rgba(126, 212, 219, .18);
    }

    body.homepage-with-sidebar .site-footer-nav a:hover,
    body.homepage-with-sidebar .site-footer-nav button:hover {
        color: #fff;
        transform: translateY(-2px);
        filter: brightness(1.2);
    }

    .home-sidebar-footer {
        margin-top: auto;
        padding: 16px 10px 0;
        border-top: 1px solid #eef0f5;
        color: var(--text);
        font-size: 12px;
        line-height: 1.6;
    }

    .home-sidebar-footer i {
        margin-right: 6px;
        color: var(--secondary);
    }

    .home-sidebar-footer small {
        display: block;
        margin-top: 6px;
        color: #9299a8;
        font-size: 11px;
    }

    .homepage-with-sidebar #main-content {
        min-width: 0;
        margin-left: var(--sidebar-width);
        padding-top: var(--home-header-height);
    }

    .homepage-with-sidebar .site-footer {
        margin-left: var(--sidebar-width);
    }

    @media(max-width: 1199px) {
        .home-header {
            position: sticky;
            left: auto;
            height: var(--home-header-height);
            padding-right: 24px;
            padding-left: 24px;
        }

        .home-sidebar {
            position: sticky;
            top: var(--home-header-height);
            bottom: auto;
            width: 100%;
            display: block;
            padding: 8px 18px;
            overflow-x: auto;
            border-right: 0;
            border-bottom: 1px solid var(--border);
            scrollbar-width: thin;
        }

        .home-sidebar-brand,
        .home-sidebar-profile,
        .home-sidebar-label,
        .home-sidebar-footer {
            display: none;
        }

        .home-primary-nav {
            width: max-content;
            min-width: 100%;
            flex-direction: row;
            gap: 5px;
        }

        .home-nav-link {
            min-height: 40px;
            gap: 8px;
            padding: 8px 11px;
            white-space: nowrap;
        }

        .homepage-with-sidebar #main-content,
        .homepage-with-sidebar .site-footer {
            margin-left: 0;
        }

        .homepage-with-sidebar #main-content {
            padding-top: 0;
        }
    }

    @media(max-width: 575px) {
        :root {
            --home-header-height: 66px;
        }

        .home-header {
            gap: 10px;
            padding-right: 12px;
            padding-left: 14px;
        }

        .home-header-desktop-context {
            display: none;
        }

        .home-header-mobile-brand {
            display: block;
            max-width: 34vw;
            overflow: hidden;
            color: var(--dark);
            font-size: 13px;
            font-weight: 800;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .home-header-actions {
            gap: 3px;
        }

        .home-header-action,
        .home-header .dropdown-toggle {
            min-height: 38px;
            gap: 5px;
            padding: 7px 8px;
            font-size: 12px;
        }

        .home-header-contact {
            min-height: 38px;
            gap: 5px;
            padding: 7px 10px;
            font-size: 12px;
        }

        .home-sidebar {
            padding-right: 10px;
            padding-left: 10px;
        }

        .home-nav-link {
            min-height: 38px;
            gap: 6px;
            padding: 7px 9px;
            font-size: 12px;
        }

        .home-nav-link i {
            width: auto;
            font-size: 14px;
        }
    }

    /* Refined homepage presentation */
    .hero {
        min-height: calc(100vh - var(--home-header-height));
        padding: 72px 0 82px;
        background:
            radial-gradient(circle at 78% 18%, rgba(124, 106, 255, .28), transparent 24rem),
            radial-gradient(circle at 12% 85%, rgba(34, 211, 168, .12), transparent 22rem),
            linear-gradient(135deg, #17172f 0%, #24204a 58%, #183a43 100%);
    }

    .hero::before {
        border-color: rgba(255,255,255,.10);
    }

    .hero::after {
        border-color: rgba(95,230,196,.18);
    }

    .hero-badge {
        border-color: rgba(255,255,255,.12);
        background: rgba(255,255,255,.08);
        color: rgba(255,255,255,.82);
        box-shadow: none;
        backdrop-filter: blur(10px);
    }

    .hero h1 {
        max-width: 760px;
        color: #fff;
        letter-spacing: -3px;
    }

    .hero-description {
        max-width: 620px;
        color: rgba(255,255,255,.68);
        font-size: 18px;
    }

    .hero-socials span {
        color: rgba(255,255,255,.62);
    }

    .hero-socials .social-link {
        border-color: rgba(255,255,255,.16);
        background: rgba(255,255,255,.08);
        box-shadow: none;
        color: #fff;
        backdrop-filter: blur(8px);
    }

    .hero-socials .social-link:hover {
        background: var(--social-brand);
        border-color: var(--social-brand);
    }

    .hero-visual {
        max-width: 440px;
    }

    .hero-image-frame {
        height: 500px;
        border: 1px solid rgba(255,255,255,.22);
        border-radius: 220px 220px 34px 34px;
        background: linear-gradient(145deg, rgba(255,255,255,.24), rgba(255,255,255,.04));
        box-shadow: 0 35px 80px rgba(6, 10, 31, .38);
        backdrop-filter: blur(10px);
    }

    .hero-image-frame img {
        border-radius: 210px 210px 26px 26px;
        background: #e9ebf3;
    }

    .floating-card {
        border: 1px solid rgba(255,255,255,.14);
        background: rgba(255,255,255,.96);
        backdrop-filter: blur(12px);
    }

    .section-padding {
        padding: 92px 0;
    }

    .about-section,
    #blogs,
    .stories-section,
    .contact-section {
        background: #fff;
    }

    .skills-section,
    .projects-section {
        background:
            linear-gradient(180deg, rgba(248,249,255,.96), rgba(247,248,252,.96)),
            #f7f8fc;
    }

    .about-image img,
    .skill-card,
    .story-card,
    .content-card,
    .public-page-group {
        box-shadow: 0 18px 45px rgba(31, 39, 68, .07);
    }

    .section-heading h2 {
        letter-spacing: -1.5px;
    }

    .story-card {
        border-radius: 22px;
    }

    .content-card {
        border-radius: 22px;
    }

    .content-image {
        height: 235px;
    }

    .contact-box {
        padding: 72px 40px;
        background:
            radial-gradient(circle at 12% 20%, rgba(255,255,255,.12), transparent 15rem),
            linear-gradient(120deg, #5140c8, #7558df 58%, #168f7e);
    }

    @media (max-width: 991px) {
        .hero {
            min-height: auto;
            padding: 64px 0 70px;
            text-align: center;
        }

        .hero h1,
        .hero-description {
            margin-right: auto;
            margin-left: auto;
        }

        .hero-buttons,
        .hero-socials {
            justify-content: center;
        }

        .hero-visual {
            margin-top: 12px;
        }
    }

    @media (max-width: 575px) {
        .hero {
            padding: 48px 0 56px;
        }

        .hero h1 {
            font-size: 40px;
            letter-spacing: -1.8px;
        }

        .hero-description {
            font-size: 16px;
        }

        .hero-buttons {
            flex-direction: column;
        }

        .hero-buttons .btn-main,
        .hero-buttons .btn-outline-main {
            width: 100%;
        }

        .hero-visual {
            padding: 8px 18px 18px;
        }

        .hero-image-frame {
            height: 390px;
        }

        .floating-card {
            padding: 10px 12px;
        }

        .floating-one {
            left: -4px;
        }

        .floating-two {
            right: -4px;
        }

        .section-padding {
            padding: 72px 0;
        }

        .content-image {
            height: 210px;
        }

        .contact-box {
            padding: 54px 20px;
        }
    }

    .hero-content {
        text-align: left;
    }

    .hero-time-greeting {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 16px;
        color: #bcb5ff;
        font-size: 13px;
        font-weight: 750;
        letter-spacing: .3px;
    }

    .hero-time-greeting i {
        color: #75e0bd;
        font-size: 16px;
    }

    .hero h1 {
        text-wrap: balance;
    }

    .hero-description {
        max-width: 590px;
    }

    .hero-metrics {
        display: flex;
        align-items: stretch;
        gap: 10px;
        margin-top: 28px;
    }

    .hero-metric {
        min-width: 112px;
        padding: 12px 14px;
        border: 1px solid rgba(255,255,255,.10);
        border-radius: 12px;
        background: rgba(255,255,255,.055);
        backdrop-filter: blur(8px);
    }

    .hero-metric strong,
    .hero-metric span {
        display: block;
    }

    .hero-metric strong {
        color: #fff;
        font-size: 20px;
        line-height: 1.1;
    }

    .hero-metric span {
        margin-top: 4px;
        color: rgba(255,255,255,.58);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .35px;
        text-transform: uppercase;
    }

    .hero-image-frame::before {
        content: '';
        position: absolute;
        z-index: -1;
        width: 78%;
        height: 78%;
        right: -28px;
        bottom: -28px;
        border: 1px solid rgba(137, 221, 203, .38);
        border-radius: 50%;
    }

    .hero-image-frame::after {
        content: '';
        position: absolute;
        z-index: 4;
        width: 90px;
        height: 90px;
        right: -18px;
        top: 42px;
        border: 18px solid rgba(107, 94, 231, .22);
        border-radius: 50%;
    }

    .about-section {
        position: relative;
    }

    .about-section::before {
        content: '';
        position: absolute;
        width: 320px;
        height: 320px;
        left: -220px;
        top: 18%;
        border-radius: 50%;
        background: rgba(105,87,232,.055);
    }

    .about-image {
        overflow: hidden;
        border-radius: 25px;
    }

    .about-image img {
        transition: transform .6s ease;
    }

    .about-image:hover img {
        transform: scale(1.025);
    }

    .about-info {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    .info-item {
        padding: 10px;
        border: 1px solid #eef0f5;
        border-radius: 12px;
        background: #fbfbfd;
    }

    .skill-card,
    .story-card,
    .content-card {
        border-color: #e7e9f1;
    }

    .skill-card {
        position: relative;
        overflow: hidden;
    }

    .skill-card::after {
        content: '';
        position: absolute;
        width: 90px;
        height: 90px;
        right: -55px;
        top: -55px;
        border-radius: 50%;
        background: rgba(105,87,232,.07);
        transition: transform .35s ease;
    }

    .skill-card:hover::after {
        transform: scale(1.7);
    }

    .content-card {
        transition: transform .35s ease, box-shadow .35s ease, border-color .35s ease;
    }

    .content-card:hover {
        border-color: #dcd6ff;
        box-shadow: 0 24px 55px rgba(31,39,68,.12);
    }

    .public-page-directory {
        border-top: 1px solid #eff1f6;
        border-bottom: 1px solid #eff1f6;
    }

    @media (max-width: 991px) {
        .hero-content {
            text-align: center;
        }

        .hero-metrics {
            justify-content: center;
        }
    }

    @media (max-width: 575px) {
        .hero-metrics {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }

        .hero-metric {
            min-width: 0;
            padding: 10px 7px;
        }

        .hero-metric strong {
            font-size: 17px;
        }

        .hero-metric span {
            font-size: 9px;
        }

        .about-info {
            grid-template-columns: 1fr;
        }
    }
    </style>
</head>

<body class="homepage-with-sidebar">

<?php require __DIR__ . '/includes/loading-screen.php'; ?>

<a class="skip-link" href="#main-content">Skip to content</a>

<header class="home-header">
    <div class="home-header-context">
        <span class="home-header-desktop-context">
            <?= e($owner) ?> <span aria-hidden="true">/</span> <?= e($profession) ?>
        </span>
        <span class="home-header-mobile-brand"><?= e($siteName) ?></span>
    </div>

    <nav class="home-header-actions" aria-label="Secondary navigation">
        <div class="dropdown">
            <button
                class="home-header-action home-header-action-more dropdown-toggle"
                type="button"
                data-bs-toggle="dropdown"
                aria-expanded="false"
            >
                More
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <?php foreach ($homepageMoreLinks as $href => $label): ?>
                    <li>
                        <a class="dropdown-item home-more-link tone-<?= e($label['tone']) ?>" href="<?= e($href) ?>">
                            <i class="bi <?= e($label['icon']) ?>" aria-hidden="true"></i>
                            <span><?= e($label['label']) ?></span>
                            <i class="bi bi-arrow-up-right ms-auto" aria-hidden="true"></i>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>

        <button
            class="home-header-action home-header-action-ai"
            type="button"
            data-open-ai-chat
            aria-controls="aiChatWindow"
        >
            <i class="bi bi-stars" aria-hidden="true"></i>
            <span>AI Chat</span>
        </button>

        <a class="home-header-contact" href="contact.php">
            Contact
            <i class="bi bi-arrow-up-right" aria-hidden="true"></i>
        </a>
    </nav>
</header>

<aside class="home-sidebar" aria-label="Primary navigation">
    <a class="home-sidebar-brand" href="index.php">
        <span class="home-sidebar-brand-icon" aria-hidden="true">
            <i class="bi bi-grid-1x2-fill"></i>
        </span>
        <span><?= e($siteName) ?></span>
    </a>

    <div class="home-sidebar-profile">
        <span class="home-sidebar-avatar" aria-hidden="true">
            <img
                src="<?= e($profileImage) ?>"
                alt=""
                onerror="this.hidden=true;this.nextElementSibling.hidden=false"
            >
            <i class="bi bi-person home-sidebar-avatar-fallback" hidden></i>
        </span>
        <span class="home-sidebar-profile-copy">
            <strong><?= e($owner) ?></strong>
            <span><?= e($profession) ?></span>
        </span>
    </div>

    <p class="home-sidebar-label">Explore</p>

    <nav class="home-primary-nav" aria-label="Main pages">
        <?php foreach ($homepagePrimaryLinks as $href => $link): ?>
            <?php $isActive = $homepageCurrentPage === $href; ?>
            <a
                class="home-nav-link tone-<?= e($link['tone']) ?><?= $isActive ? ' active' : '' ?>"
                href="<?= e($href) ?>"
                <?= $isActive ? 'aria-current="page"' : '' ?>
            >
                <i class="bi <?= e($link['icon']) ?>" aria-hidden="true"></i>
                <span><?= e($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <div class="home-sidebar-footer">
        <i class="bi bi-geo-alt" aria-hidden="true"></i><?= e($location) ?>
        <small>&copy; <?= e($year) ?> <?= e($owner) ?></small>
    </div>
</aside>

<main id="main-content">
<!-- HERO -->
<section class="hero" id="home">

    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">
                <div class="hero-content reveal">

                    <p class="hero-time-greeting">
                        <i class="bi bi-sunrise" aria-hidden="true"></i>
                        <?= e(timeBasedGreeting()) ?>, welcome!
                    </p>

                    <div class="hero-badge">
                        <span></span>
                        <?= e($profession) ?> &middot; <?= e($location) ?>
                    </div>

                    <h1>
                        <?= e($heroTitle) ?>
                    </h1>

                    <p class="hero-description">
                        <?= e($heroSubtitle) ?>
                    </p>

                    <div class="hero-buttons">

                        <a href="#projects" class="btn-main">
                            Explore My Work
                            <i class="bi bi-arrow-right"></i>
                        </a>

                        <a href="#contact" class="btn-outline-main">
                            Contact Me
                            <i class="bi bi-chat-dots"></i>
                        </a>

                    </div>

                    <div class="hero-metrics" aria-label="Portfolio highlights">
                        <div class="hero-metric">
                            <strong><?= count($projects) ?>+</strong>
                            <span>Projects</span>
                        </div>
                        <div class="hero-metric">
                            <strong><?= count($skills) ?>+</strong>
                            <span>Skills</span>
                        </div>
                        <div class="hero-metric">
                            <strong><?= count($blogs) ?>+</strong>
                            <span>Articles</span>
                        </div>
                    </div>

                    <div class="hero-socials">
                        <span>Connect with me:</span>

                        <?php foreach ($socialLinks as $social): ?>
                            <?php if (!empty($social['url'])): ?>
                                <a href="<?= e($social['url']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="social-link social-link-<?= e($social['key']) ?>"
                                   style="--social-brand: <?= e($social['color']) ?>"
                                   aria-label="<?= e($social['label']) ?>">
                                    <i class="bi <?= e($social['icon']) ?>"></i>
                                </a>
                            <?php endif; ?>
                        <?php endforeach; ?>

                    </div>

                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual reveal">

                    <div class="hero-image-frame">
                        <img src="<?= e($profileImage) ?>"
                             alt="<?= e($owner) ?>"
                             onerror="this.src='https://placehold.co/600x700/6957e8/ffffff?text=Your+Photo'">
                    </div>

                    <div class="floating-card floating-one">
                        <i class="bi bi-code-slash"></i>
                        <div>
                            <strong><?= e($profession) ?></strong>
                            <small>Building digital solutions</small>
                        </div>
                    </div>

                    <div class="floating-card floating-two">
                        <i class="bi bi-lightbulb"></i>
                        <div>
                            <strong>Creative Ideas</strong>
                            <small>Turning ideas into reality</small>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- ABOUT -->
<section class="section-padding about-section" id="about">

    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-5">
                <div class="about-image reveal">
                    <img src="<?= e($profileImage) ?>"
                         alt="About <?= e($owner) ?>"
                         loading="lazy"
                         onerror="this.src='https://placehold.co/600x700/6957e8/ffffff?text=Your+Photo'">
                </div>
            </div>

            <div class="col-lg-7">
                <div class="about-content reveal">

                    <span class="section-label">
                        <i class="bi bi-person"></i> About Me
                    </span>

                    <h2>
                        Discover More <span class="gradient-text">About Me</span>
                    </h2>

                    <p><?= e($aboutText) ?></p>

                    <div class="about-info">

                        <div class="info-item">
                            <i class="bi bi-person-badge"></i>
                            <span><?= e($owner) ?></span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-briefcase"></i>
                            <span><?= e($profession) ?></span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-geo-alt"></i>
                            <span><?= e($location) ?></span>
                        </div>

                        <div class="info-item">
                            <i class="bi bi-envelope"></i>
                            <span><?= e($email) ?></span>
                        </div>

                    </div>

                    <a href="about.php" class="btn-main">
                        More About Me
                        <i class="bi bi-arrow-right"></i>
                    </a>

                </div>
            </div>

        </div>
    </div>
</section>


<!-- SKILLS -->
<section class="section-padding skills-section" id="skills">

    <div class="container">

        <div class="section-heading reveal">
            <span class="section-label">
                <i class="bi bi-stars"></i> My Expertise
            </span>

            <h2>Skills & <span class="gradient-text">Technologies</span></h2>

            <p>
                The tools, technologies, and abilities I use to create
                meaningful digital experiences.
            </p>
        </div>

        <div class="row g-4">

            <?php if (!empty($skills)): ?>

                <?php foreach ($skills as $skill): ?>
                    <div class="col-md-6 col-lg-3">
                        <div class="skill-card reveal">

                            <div class="skill-icon">
                                <i class="bi bi-code-square"></i>
                            </div>

                            <h5><?= e($skill['title']) ?></h5>

                            <p>
                                <?= e($skill['excerpt'] ?? 'Professional skill and expertise.') ?>
                            </p>

                        </div>
                    </div>
                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <p class="text-muted">
                        Skills will appear here when published from the admin dashboard.
                    </p>
                </div>

            <?php endif; ?>

        </div>

    </div>
</section>


<!-- STORIES -->
<section class="section-padding stories-section" id="stories">

    <div class="container">

        <div class="section-heading reveal">
            <span class="section-label">
                <i class="bi bi-journal-richtext"></i> My Journey
            </span>

            <h2>Personal <span class="gradient-text">Stories</span></h2>

            <p>
                Experiences, lessons, achievements, and moments
                that are part of my journey.
            </p>
        </div>

        <?php if (!empty($stories)): ?>
            <?php $storyCount = count($stories); ?>
            <div
                id="featuredStoriesCarousel"
                class="carousel slide stories-carousel"
                role="region"
                aria-roledescription="carousel"
                aria-label="Featured stories"
                <?php if ($storyCount > 1): ?>
                    data-bs-ride="carousel"
                    data-bs-interval="6000"
                    data-bs-pause="hover"
                <?php endif; ?>
            >
                <?php if ($storyCount > 1): ?>
                    <div class="carousel-indicators">
                        <?php foreach ($stories as $storyIndex => $story): ?>
                            <button
                                type="button"
                                data-bs-target="#featuredStoriesCarousel"
                                data-bs-slide-to="<?= (int)$storyIndex ?>"
                                class="<?= $storyIndex === 0 ? 'active' : '' ?>"
                                aria-label="Show story <?= (int)$storyIndex + 1 ?>"
                                <?= $storyIndex === 0 ? 'aria-current="true"' : '' ?>
                            ></button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="carousel-inner">
                    <?php foreach ($stories as $storyIndex => $story): ?>
                        <div
                            class="carousel-item <?= $storyIndex === 0 ? 'active' : '' ?>"
                            role="group"
                            aria-roledescription="slide"
                            aria-label="Story <?= (int)$storyIndex + 1 ?> of <?= $storyCount ?>"
                        >
                            <div class="row justify-content-center">
                                <div class="col-10 col-lg-8">
                                    <article class="story-card">
                                        <?php $storyImage = imagePath($story['featured_image'] ?? ''); ?>
                                        <?php if ($storyImage !== ''): ?>
                                            <img
                                                class="story-card-image"
                                                src="<?= e($storyImage) ?>"
                                                alt="<?= e($story['title']) ?>"
                                                loading="lazy"
                                            >
                                        <?php else: ?>
                                            <div class="story-icon" aria-hidden="true">
                                                <i class="bi bi-book-half"></i>
                                            </div>
                                        <?php endif; ?>

                                        <h4><?= e($story['title']) ?></h4>

                                        <p>
                                            <?= e($story['excerpt'] ?? '') ?>
                                        </p>

                                        <a href="stories.php" class="text-link">
                                            Explore Stories
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    </article>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($storyCount > 1): ?>
                    <button
                        class="carousel-control-prev"
                        type="button"
                        data-bs-target="#featuredStoriesCarousel"
                        data-bs-slide="prev"
                        aria-label="Previous story"
                    >
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    </button>
                    <button
                        class="carousel-control-next"
                        type="button"
                        data-bs-target="#featuredStoriesCarousel"
                        data-bs-slide="next"
                        aria-label="Next story"
                    >
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    </button>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center">
                <p class="text-muted">
                    Stories will appear here when published.
                </p>
            </div>
        <?php endif; ?>

    </div>
</section>


<!-- PROJECTS -->
<section class="section-padding projects-section" id="projects">

    <div class="container">

        <div class="section-heading reveal">
            <span class="section-label">
                <i class="bi bi-laptop"></i> Portfolio
            </span>

            <h2>Featured <span class="gradient-text">Projects</span></h2>

            <p>
                A selection of my work, creative ideas, and
                practical solutions.
            </p>
        </div>

        <div class="row g-4">

            <?php if (!empty($projects)): ?>

                <?php foreach ($projects as $project): ?>

                    <?php
                    $projectImage = imagePath($project['featured_image'] ?? '');
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <article class="content-card reveal">

                            <div class="content-image">

                                <?php if (!empty($projectImage)): ?>

                                    <img src="<?= e($projectImage) ?>"
                                         alt="<?= e($project['title']) ?>"
                                         loading="lazy"
                                         onerror="this.style.display='none'">

                                <?php else: ?>

                                    <div class="content-placeholder">
                                        <i class="bi bi-code-slash"></i>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="content-body">

                                <div class="content-meta">
                                    <span>
                                        <i class="bi bi-folder"></i>
                                        Project
                                    </span>

                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        <?= e(date('M Y', strtotime($project['created_at']))) ?>
                                    </span>
                                </div>

                                <h4><?= e($project['title']) ?></h4>

                                <p>
                                    <?= e($project['excerpt'] ?? '') ?>
                                </p>

                                <a href="projects.php" class="text-link">
                                    View Project
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </article>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <p class="text-muted">
                        Projects will appear here when published.
                    </p>
                </div>

            <?php endif; ?>

        </div>

        <div class="text-center mt-5">
            <a href="projects.php" class="btn-outline-main">
                View All Projects
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


<!-- BLOG -->
<section class="section-padding" id="blogs">

    <div class="container">

        <div class="section-heading reveal">
            <span class="section-label">
                <i class="bi bi-pencil-square"></i> Latest Articles
            </span>

            <h2>Latest From <span class="gradient-text">My Blog</span></h2>

            <p>
                Ideas, knowledge, tutorials, and thoughts
                worth sharing.
            </p>
        </div>

        <div class="row g-4">

            <?php if (!empty($blogs)): ?>

                <?php foreach ($blogs as $blog): ?>

                    <?php
                    $blogImage = imagePath($blog['featured_image'] ?? '');
                    ?>

                    <div class="col-md-6 col-lg-4">
                        <article class="content-card reveal">

                            <div class="content-image">

                                <?php if (!empty($blogImage)): ?>

                                    <img src="<?= e($blogImage) ?>"
                                         alt="<?= e($blog['title']) ?>"
                                         loading="lazy"
                                         onerror="this.style.display='none'">

                                <?php else: ?>

                                    <div class="content-placeholder">
                                        <i class="bi bi-journal-text"></i>
                                    </div>

                                <?php endif; ?>

                            </div>

                            <div class="content-body">

                                <div class="content-meta">
                                    <span>
                                        <i class="bi bi-calendar3"></i>
                                        <?= e(date('M d, Y', strtotime($blog['created_at']))) ?>
                                    </span>

                                    <span>
                                        <i class="bi bi-journal"></i>
                                        Blog
                                    </span>
                                </div>

                                <h4><?= e($blog['title']) ?></h4>

                                <p>
                                    <?= e($blog['excerpt'] ?? '') ?>
                                </p>

                                <a href="blog-details.php?slug=<?= urlencode($blog['slug']) ?>"
                                   class="text-link">
                                    Read Article
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>

                        </article>
                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12 text-center">
                    <p class="text-muted">
                        Blog posts will appear here when published.
                    </p>
                </div>

            <?php endif; ?>

        </div>

        <div class="text-center mt-5">
            <a href="blog.php" class="btn-outline-main">
                Explore All Articles
                <i class="bi bi-arrow-right"></i>
            </a>
        </div>

    </div>
</section>


<!-- PUBLIC PAGE DIRECTORY -->
<section class="section-padding public-page-directory" id="all-pages">
    <div class="container">
        <div class="section-heading reveal">
            <span class="section-label">
                <i class="bi bi-grid-3x3-gap"></i> Explore the website
            </span>
            <h2>Find Your <span class="gradient-text">Next Page</span></h2>
            <p>
                Browse all public sections of the portfolio from one place.
                Choose a colorful shortcut to get started.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($homepagePageGroups as $group): ?>
                <div class="col-12">
                    <section class="public-page-group">
                        <div class="public-page-group-heading">
                            <span class="public-page-group-icon" aria-hidden="true">
                                <i class="bi <?= e($group['icon']) ?>"></i>
                            </span>
                            <div>
                                <h3><?= e($group['title']) ?></h3>
                                <p><?= e($group['description']) ?></p>
                            </div>
                        </div>

                        <nav class="public-page-buttons" aria-label="<?= e($group['title']) ?> pages">
                            <?php foreach ($group['pages'] as [$label, $href, $icon, $tone]): ?>
                                <a
                                    class="public-page-button tone-<?= e($tone) ?>"
                                    href="<?= e($href) ?>"
                                    <?= $homepageCurrentPage === $href ? 'aria-current="page"' : '' ?>
                                >
                                    <i class="bi <?= e($icon) ?>" aria-hidden="true"></i>
                                    <span class="public-page-button-label"><?= e($label) ?></span>
                                    <i class="bi bi-arrow-up-right public-page-button-arrow" aria-hidden="true"></i>
                                </a>
                            <?php endforeach; ?>
                        </nav>
                    </section>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>


<?php require __DIR__ . '/includes/newsletter-form.php'; ?>


<!-- CONTACT -->
<section class="section-padding contact-section" id="contact">

    <div class="container">

        <div class="contact-box reveal">
            <div class="contact-box-content">

                <span class="section-label"
                      style="background:rgba(255,255,255,.16);color:white;">
                    <i class="bi bi-chat-heart"></i> Get In Touch
                </span>

                <h2>Have a Project or an Idea?</h2>

                <p>
                    Let's connect, discuss your ideas, and work together
                    to create something meaningful.
                </p>

                <a href="contact.php" class="btn">
                    Contact Me
                    <i class="bi bi-arrow-up-right"></i>
                </a>

            </div>
        </div>

    </div>
</section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>


<!-- BACK TO TOP -->
<a href="#home" class="back-to-top" id="backToTop"
   aria-label="Back to top">
    <i class="bi bi-arrow-up"></i>
</a>


<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    /* Scroll reveal animation */

    if ('IntersectionObserver' in window) {
        document.documentElement.classList.add('reveal-enabled');
        const revealElements = document.querySelectorAll('.reveal');

        const observer = new IntersectionObserver(function (entries) {

            entries.forEach(function (entry) {

                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }

            });

        }, { threshold: 0.12 });

        revealElements.forEach(function (element) {
            observer.observe(element);
        });

    } else {
        revealElements.forEach(function (element) {
            element.classList.add('visible');
        });
    }


    /* Back to top */

    const backToTop = document.getElementById('backToTop');

    window.addEventListener('scroll', function () {

        if (window.scrollY > 400) {
            backToTop.classList.add('show');
        } else {
            backToTop.classList.remove('show');
        }

    });


});
</script>

</body>
</html>
