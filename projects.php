
<?php
session_start();

require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

$siteName = getSetting('site_name', 'My Portfolio');
$ownerName = getSetting('owner_name', 'My Name');

// Fetch published projects
$stmt = $pdo->prepare("
    SELECT c.*, cat.name AS category_name
    FROM contents c
    LEFT JOIN categories cat ON c.category_id = cat.id
    WHERE c.type = 'project'
      AND c.status = 'published'
      AND (c.expires_at IS NULL OR c.expires_at >= NOW())
    ORDER BY c.is_featured DESC, c.sort_order ASC, c.created_at DESC
");

$stmt->execute();
$projects = $stmt->fetchAll();

// Get unique project categories
$categories = [];

foreach ($projects as $project) {
    $category = $project['category_name'] ?: 'Other';

    if (!in_array($category, $categories, true)) {
        $categories[] = $category;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Projects | <?= e($siteName) ?></title>

    <meta name="description" content="Explore my projects, creative work, and technical solutions.">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #635bff;
            --primary-dark: #5148e5;
            --dark: #101426;
            --muted: #778096;
            --light-bg: #f6f7fb;
            --border: #e9eaf2;
            --radius: 20px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            color: var(--dark);
            background: #fff;
            overflow-x: hidden;
        }

        a {
            text-decoration: none;
        }

        /* Hero */

        .projects-hero {
            position: relative;
            padding: 105px 0 90px;
            overflow: hidden;
            background:
                radial-gradient(circle at 10% 20%, rgba(99,91,255,.13), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(0,190,255,.10), transparent 30%),
                #f8f9ff;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            max-width: 760px;
            margin: auto;
        }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            background: rgba(99,91,255,.10);
            padding: 9px 17px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 23px;
        }

        .projects-hero h1 {
            font-family: 'Manrope', sans-serif;
            font-size: clamp(38px, 6vw, 64px);
            font-weight: 800;
            letter-spacing: -2px;
            line-height: 1.13;
            margin-bottom: 22px;
        }

        .projects-hero h1 span {
            color: var(--primary);
        }

        .projects-hero p {
            color: var(--muted);
            font-size: 17px;
            line-height: 1.8;
        }

        /* Projects section */

        .projects-section {
            padding: 85px 0 110px;
        }

        .section-heading {
            margin-bottom: 38px;
        }

        .section-heading h2 {
            font-family: 'Manrope', sans-serif;
            font-weight: 800;
            font-size: 35px;
        }

        .section-heading p {
            color: var(--muted);
        }

        /* Search */

        .search-box {
            position: relative;
            max-width: 390px;
            width: 100%;
        }

        .search-box input {
            width: 100%;
            border: 1px solid var(--border);
            background: #fff;
            border-radius: 30px;
            padding: 14px 45px 14px 20px;
            outline: none;
            transition: .3s;
        }

        .search-box input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(99,91,255,.09);
        }

        .search-box i {
            position: absolute;
            right: 19px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--muted);
        }

        /* Filters */

        .filter-list {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin: 30px 0 40px;
        }

        .filter-btn {
            border: 1px solid var(--border);
            background: white;
            color: #687086;
            padding: 10px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            transition: .3s;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary);
            color: #fff;
            border-color: var(--primary);
        }

        /* Project cards */

        .project-card {
            height: 100%;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
            transition: transform .35s, box-shadow .35s;
            animation: fadeUp .7s ease both;
        }

        .project-card:hover {
            transform: translateY(-9px);
            box-shadow: 0 22px 55px rgba(24,30,65,.11);
        }

        .project-image {
            position: relative;
            height: 235px;
            overflow: hidden;
            background: #edf0fa;
        }

        .project-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .6s;
        }

        .project-card:hover .project-image img {
            transform: scale(1.08);
        }

        .project-category {
            position: absolute;
            top: 17px;
            left: 17px;
            background: rgba(255,255,255,.95);
            color: var(--primary);
            padding: 7px 13px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 700;
        }

        .featured-label {
            position: absolute;
            right: 15px;
            top: 15px;
            background: #fff2d9;
            color: #a66a00;
            padding: 7px 12px;
            border-radius: 30px;
            font-size: 11px;
            font-weight: 700;
        }

        .project-body {
            padding: 25px;
        }

        .project-body h3 {
            font-family: 'Manrope', sans-serif;
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 12px;
        }

        .project-body p {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.8;
            margin-bottom: 20px;
        }

        .project-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 17px;
            border-top: 1px solid var(--border);
        }

        .project-date {
            font-size: 12px;
            color: var(--muted);
        }

        .project-link {
            color: var(--primary);
            font-size: 14px;
            font-weight: 700;
            transition: .3s;
        }

        .project-link:hover {
            color: var(--primary-dark);
        }

        /* Empty state */

        .empty-state {
            text-align: center;
            padding: 70px 20px;
            background: var(--light-bg);
            border-radius: var(--radius);
        }

        .empty-state i {
            font-size: 45px;
            color: var(--primary);
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-weight: 800;
            margin-bottom: 10px;
        }

        .empty-state p {
            color: var(--muted);
        }

        /* Footer */

        footer {
            background: #101426;
            color: #fff;
            padding: 35px 0;
        }

        footer p {
            margin: 0;
            color: #aeb4c5;
            font-size: 14px;
        }

        .footer-social a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: rgba(255,255,255,.09);
            color: #fff;
            margin-left: 7px;
            transition: .3s;
        }

        .footer-social a:hover {
            background: var(--primary);
            transform: translateY(-3px);
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(25px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media(max-width: 768px) {
            .projects-hero {
                padding: 75px 0 65px;
            }

            .projects-section {
                padding: 60px 0 80px;
            }

            .section-heading h2 {
                font-size: 28px;
            }

            .project-image {
                height: 220px;
            }

            .search-box {
                max-width: 100%;
            }
        }
    </style>
</head>

<body>

<?php require __DIR__ . '/includes/header.php'; ?>

<!-- Hero -->
<section class="projects-hero">

    <div class="container">

        <div class="hero-content">

            <div class="hero-label">
                <i class="bi bi-code-slash"></i>
                MY CREATIVE WORK
            </div>

            <h1>
                Projects That Bring
                <span>Ideas to Life.</span>
            </h1>

            <p>
                Explore my portfolio of projects, creative solutions,
                and practical experiences. Each project represents
                an opportunity to learn, create, and solve problems.
            </p>

        </div>

    </div>

</section>


<!-- Projects -->
<section class="projects-section">

    <div class="container">

        <div class="section-heading">

            <div class="row align-items-center g-3">

                <div class="col-lg-7">

                    <h2>My Projects</h2>

                    <p>
                        A collection of my recent work and achievements.
                    </p>

                </div>

                <div class="col-lg-5 d-flex justify-content-lg-end">

                    <div class="search-box">

                        <input type="text" id="projectSearch"
                               placeholder="Search projects..."
                               aria-label="Search projects">

                        <i class="bi bi-search"></i>

                    </div>

                </div>

            </div>

        </div>


        <!-- Category filters -->
        <div class="filter-list">

            <button class="filter-btn active" data-filter="all">
                All Projects
            </button>

            <?php foreach ($categories as $category): ?>

                <button class="filter-btn"
                        data-filter="<?= e(strtolower($category)) ?>">
                    <?= e($category) ?>
                </button>

            <?php endforeach; ?>

        </div>


        <!-- Project cards -->
        <div class="row g-4" id="projectContainer">

            <?php if (!empty($projects)): ?>

                <?php foreach ($projects as $project): ?>

                    <?php
                    $category = $project['category_name'] ?: 'Other';
                    $excerpt = $project['excerpt'] ?: $project['content'];
                    $excerpt = strip_tags($excerpt);
                    ?>

                    <div class="col-lg-4 col-md-6 project-item"
                         data-category="<?= e(strtolower($category)) ?>"
                         data-title="<?= e(strtolower($project['title'])) ?>"
                         data-description="<?= e(strtolower($excerpt)) ?>">

                        <article class="project-card">

                            <div class="project-image">

                                <img src="<?= e(imagePath(
                                    $project['featured_image'] ?? '',
                                    'https://placehold.co/800x550/172033/ffffff?text=Project'
                                )) ?>"
                                     alt="<?= e($project['title']) ?>"
                                     loading="lazy">

                                <span class="project-category">
                                    <?= e($category) ?>
                                </span>

                                <?php if ($project['is_featured']): ?>

                                    <span class="featured-label">
                                        <i class="bi bi-star-fill"></i>
                                        Featured
                                    </span>

                                <?php endif; ?>

                            </div>


                            <div class="project-body">

                                <h3><?= e($project['title']) ?></h3>

                                <p>
                                    <?= e(mb_strimwidth($excerpt, 0, 140, '...')) ?>
                                </p>

                                <div class="project-footer">

                                    <span class="project-date">
                                        <i class="bi bi-calendar3"></i>

                                        <?= e(date('M Y', strtotime($project['created_at']))) ?>
                                    </span>

                                    <a href="projects.php?slug=<?= urlencode($project['slug']) ?>"
                                       class="project-link">

                                        View Project
                                        <i class="bi bi-arrow-up-right"></i>

                                    </a>

                                </div>

                            </div>

                        </article>

                    </div>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="col-12">

                    <div class="empty-state">

                        <i class="bi bi-folder2-open"></i>

                        <h3>No Projects Available</h3>

                        <p>
                            Projects will appear here when they are
                            published from the admin dashboard.
                        </p>

                    </div>

                </div>

            <?php endif; ?>

        </div>


        <div class="empty-state mt-4 d-none" id="noResults">

            <i class="bi bi-search"></i>

            <h3>No Matching Projects</h3>

            <p>Try another search term or select a different category.</p>

        </div>

    </div>

</section>


<?php
$footerSocialLinks = [];

foreach ([
    'github' => 'bi-github',
    'linkedin' => 'bi-linkedin',
    'facebook' => 'bi-facebook',
    'telegram' => 'bi-telegram'
] as $key => $icon) {
    $url = getSetting($key);

    if (!empty($url)) {
        $footerSocialLinks[] = [
            'url' => $url,
            'icon' => $icon,
            'label' => ucfirst($key)
        ];
    }
}

require __DIR__ . '/includes/footer.php';
?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Project category filtering and search

    const filterButtons = document.querySelectorAll('.filter-btn');
    const projectItems = document.querySelectorAll('.project-item');
    const searchInput = document.getElementById('projectSearch');
    const noResults = document.getElementById('noResults');

    let currentFilter = 'all';

    function filterProjects() {

        const searchTerm = searchInput.value.toLowerCase().trim();

        let visibleCount = 0;

        projectItems.forEach(item => {

            const category = item.dataset.category;
            const title = item.dataset.title;
            const description = item.dataset.description;

            const matchesCategory =
                currentFilter === 'all' || category === currentFilter;

            const matchesSearch =
                title.includes(searchTerm) ||
                description.includes(searchTerm);

            const isVisible = matchesCategory && matchesSearch;

            item.classList.toggle('d-none', !isVisible);

            if (isVisible) {
                visibleCount++;
            }

        });

        noResults.classList.toggle('d-none', visibleCount > 0);
    }

    filterButtons.forEach(button => {

        button.addEventListener('click', () => {

            filterButtons.forEach(btn => btn.classList.remove('active'));

            button.classList.add('active');

            currentFilter = button.dataset.filter;

            filterProjects();

        });

    });

    searchInput.addEventListener('input', filterProjects);
</script>

</body>
</html>
