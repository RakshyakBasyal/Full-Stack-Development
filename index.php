<?php
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

// Get search, filter and page values
$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int) ($_GET['page'] ?? 1));

$perPage = 4;

// Build search and filter conditions
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'm.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'm.Level = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';

$fromSql = ' FROM Courses m';

// Count matching courses
$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);

$totalRecords = (int) $count->fetchColumn();

// Calculate pagination
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

// Fetch courses for the current page
$sql = 'SELECT m.CourseID, m.CourseName, m.Description,
               m.ImageURL, m.ImageAlt, m.Level, m.DurationWeeks'
    . $fromSql . $whereSql
    . ' ORDER BY m.CourseID DESC LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();

// Get available course levels for the filter dropdown
$levelStmt = $pdo->query(
    "SELECT DISTINCT Level
     FROM Courses
     WHERE Level IS NOT NULL AND Level <> ''
     ORDER BY Level"
);

$levels = $levelStmt->fetchAll(PDO::FETCH_COLUMN);

// Preserve the existing course summary and beginner course features
$allStmt = $pdo->query(
    'SELECT CourseID, CourseName, Description, ImageURL,
            ImageAlt, Level, DurationWeeks
     FROM Courses
     ORDER BY CourseID DESC'
);

$allRows = $allStmt->fetchAll();

$courseSummaries = getCourseSummaries($allRows);
$totalWeeks = getTotalWeeks($allRows);
$beginnerCourses = getCoursesByLevel($allRows, 'Beginner');
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="GyanYatra - A learning platform for students.">

    <title>GyanYatra | Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header -->
    <header class="site-header">

        <h1 class="logo">GyanYatra<span>.</span></h1>

        <nav aria-label="Main navigation">
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>

    </header>


    <main>

        <!-- Welcome Section -->
        <section id="home" class="welcome">

            <p class="eyebrow">YOUR JOURNEY TO KNOWLEDGE STARTS HERE</p>

            <h2>Learn, Grow and Achieve.</h2>

            <p>
                Welcome to GyanYatra, a learning platform where students
                can explore courses, access educational resources and
                develop new skills at their own pace.
            </p>

            <a href="#courses" class="primary-link">Explore Our Courses</a>

        </section>


        <!-- Main Content and Sidebar -->
        <section class="content-layout">

            <!-- Main Content -->
            <section class="main-content">

                <!-- Courses Section -->
                <section id="courses">

                    <header class="section-heading">

                        <div style="display: flex; justify-content: space-between; align-items: center;">

                            <h2>Our Courses</h2>

                            <a href="add.php" style="margin-right: 20px;">
                                + Add Course
                            </a>

                        </div>

                        <p>Explore our courses and start building new skills.</p>

                        <form method="get" action="index.php" class="course-search-form">

                            <input
                                type="search"
                                name="q"
                                placeholder="Search courses..."
                                value="<?= htmlspecialchars($search) ?>">

                            <select name="filter">

                                <option value="">All Levels</option>

                                <?php foreach ($levels as $courseLevel): ?>

                                    <option value="<?= htmlspecialchars($courseLevel) ?>"
                                        <?= $filter === $courseLevel ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($courseLevel) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button type="submit">Search</button>

                            <a href="index.php">Reset</a>

                        </form>


                    </header>


                    <section class="course-grid">

                        <?php if (!$rows): ?>
                            <p>No records found.</p>
                        <?php endif; ?>

                        <?php foreach ($rows as $row): ?>

                            <article class="course-card">

                                <?php if (!empty($row['ImageURL'])): ?>

                                    <?php
                                    $imageSrc = str_starts_with($row['ImageURL'], 'http://')
                                        || str_starts_with($row['ImageURL'], 'https://')
                                        ? $row['ImageURL']
                                        : 'uploads/' . basename($row['ImageURL']);
                                    ?>

                                    <img
                                        src="<?= htmlspecialchars($imageSrc) ?>"
                                        alt="<?= htmlspecialchars($row['ImageAlt'] ?? '') ?>">

                                <?php endif; ?>


                                <section class="card-content">

                                    <h3><?= htmlspecialchars($row['CourseName']) ?></h3>

                                    <p><?= htmlspecialchars($row['Description'] ?? '') ?></p>

                                    <span class="difficulty <?= strtolower($row['Level'] ?? '') ?>">
                                        <?= htmlspecialchars($row['Level'] ?? '') ?>
                                    </span>

                                    <span class="course-duration">
                                        <?= htmlspecialchars(formatDuration($row['DurationWeeks'] ?? 0)) ?>
                                    </span><br><br>

                                    <div class="course-actions">
                                        <a class="edit-btn"
                                            href="edit.php?id=<?= (int)$row['CourseID'] ?>">
                                            Edit
                                        </a>

                                        <a class="delete-btn"
                                            href="delete.php?id=<?= (int)$row['CourseID'] ?>">
                                            Delete
                                        </a>
                                    </div>

                                </section>

                            </article>

                        <?php endforeach; ?>

                    </section>

                    <?php if ($totalPages > 1): ?>

                        <nav class="pagination" aria-label="Course pages">

                            <?php if ($page > 1): ?>
                                <a href="?<?= htmlspecialchars(http_build_query([
                                                'q' => $search,
                                                'filter' => $filter,
                                                'page' => $page - 1
                                            ])) ?>">
                                    Previous
                                </a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                <a
                                    href="?<?= htmlspecialchars(http_build_query([
                                                'q' => $search,
                                                'filter' => $filter,
                                                'page' => $i
                                            ])) ?>"
                                    class="<?= $i === $page ? 'active' : '' ?>">
                                    <?= $i ?>
                                </a>

                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="?<?= htmlspecialchars(http_build_query([
                                                'q' => $search,
                                                'filter' => $filter,
                                                'page' => $page + 1
                                            ])) ?>">
                                    Next
                                </a>
                            <?php endif; ?>

                        </nav>

                    <?php endif; ?>


                </section>


                <!-- Beginner Courses -->
                <section class="php-feature">

                    <h2>Beginner Courses</h2>

                    <section class="course-grid">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article class="course-card">

                                <?php if (!empty($course['ImageURL'])): ?>

                                    <?php
                                    $imageSrc = str_starts_with($course['ImageURL'], 'http://')
                                        || str_starts_with($course['ImageURL'], 'https://')
                                        ? $course['ImageURL']
                                        : 'uploads/' . basename($course['ImageURL']);
                                    ?>

                                    <img
                                        src="<?= htmlspecialchars($imageSrc) ?>"
                                        alt="<?= htmlspecialchars($course['ImageAlt'] ?? '') ?>">

                                <?php endif; ?>

                                <section class="card-content">

                                    <h3><?= htmlspecialchars($course['CourseName']) ?></h3>

                                    <p><?= htmlspecialchars($course['Description'] ?? '') ?></p>

                                    <span class="difficulty beginner">Beginner</span>

                                    <span class="course-duration">
                                        <?= htmlspecialchars(formatDuration($course['DurationWeeks'] ?? 0)) ?>
                                    </span>

                                </section>

                            </article>

                        <?php endforeach; ?>

                    </section>

                </section>


                <!-- Course Summary -->
                <section class="php-feature">

                    <h2>Course at a glance</h2>

                    <ul class="summary-list">

                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= htmlspecialchars($summary) ?></li>
                        <?php endforeach; ?>

                    </ul>

                </section>


                <!-- Total Study Time -->
                <p class="total-weeks">
                    Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                </p>

            </section>


            <!-- Sidebar -->
            <aside class="sidebar">

                <!-- Announcements -->
                <section class="sidebar-box">

                    <h2>Announcements</h2>

                    <article>

                        <h3>Weekly Workshop</h3>

                        <p>
                            Week 1 workshop focuses on learning HTML
                            structure and CSS styling.
                        </p>

                    </article>

                    <article>

                        <h3>Keep Practicing</h3>

                        <p>
                            Spend some time every day improving your
                            programming and technical skills.
                        </p>

                    </article>

                </section>


                <!-- Study Tips -->
                <section class="sidebar-box">

                    <h2>Quick Study Tips</h2>

                    <ul>
                        <li>Make a daily study schedule.</li>
                        <li>Take short breaks.</li>
                        <li>Write your own notes.</li>
                        <li>Practice instead of only reading.</li>
                    </ul>

                </section>


                <!-- Useful Websites -->
                <section class="sidebar-box">

                    <h2>Useful Websites</h2>

                    <ul>

                        <li>
                            <a href="https://developer.mozilla.org/"
                                target="_blank" rel="noopener noreferrer">
                                MDN Web Docs
                            </a>
                        </li>

                        <li>
                            <a href="https://www.w3schools.com/"
                                target="_blank" rel="noopener noreferrer">
                                W3Schools
                            </a>
                        </li>

                        <li>
                            <a href="https://www.freecodecamp.org/"
                                target="_blank" rel="noopener noreferrer">
                                freeCodeCamp
                            </a>
                        </li>

                        <li>
                            <a href="https://www.khanacademy.org/"
                                target="_blank" rel="noopener noreferrer">
                                Khan Academy
                            </a>
                        </li>

                    </ul>

                </section>

            </aside>

        </section>
        <!-- End Main Content and Sidebar -->


        <!-- Full Width Content -->
        <section class="full-content">

            <!-- Learning Resources -->
            <section id="resources">

                <header class="section-heading">

                    <h2>Learning Resources</h2>

                    <p>
                        Explore useful materials to support your studies.
                    </p>

                </header>


                <section class="resource-grid">

                    <!-- Resource 1 -->
                    <article class="resource-card">

                        <img
                            src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?q=80&w=1470&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"
                            alt="Computer screen showing programming code">

                        <section class="card-content">

                            <h3>Programming</h3>

                            <p>
                                Understand programming concepts,
                                algorithms and problem solving.
                            </p>

                            <a href="https://www.w3schools.com/"
                                target="_blank" rel="noopener noreferrer">
                                Explore material &rarr;
                            </a>

                        </section>

                    </article>


                    <!-- Resource 2 -->
                    <article class="resource-card">

                        <img
                            src="https://scandiweb.com/blog/wp-content/uploads/2024/02/blog-visuals-12.png"
                            alt="Basics of Web Development">

                        <section class="card-content">

                            <h3>Web Development</h3>

                            <p>
                                Learn the fundamentals of HTML, CSS and
                                building websites from scratch.
                            </p>

                            <a href="https://developer.mozilla.org/en-US/docs/Web"
                                target="_blank" rel="noopener noreferrer">
                                Explore material &rarr;
                            </a>

                        </section>

                    </article>


                    <!-- Resource 3 -->
                    <article class="resource-card">

                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSqxPtZ47VFmnSYcF3oYhkGHVlQkn7didsSV7G8dSKUzFSk02zMeoorrLXo&s=10"
                            alt="Computer Science">

                        <section class="card-content">

                            <h3>Computer Science</h3>

                            <p>
                                Explore computer fundamentals,
                                databases and software concepts.
                            </p>

                            <a href="https://www.geeksforgeeks.org/"
                                target="_blank" rel="noopener noreferrer">
                                Explore material &rarr;
                            </a>

                        </section>

                    </article>

                </section>

            </section>


            <!-- Multimedia Section -->
            <section id="media" class="media-section">

                <header class="section-heading">

                    <h2>Multimedia Learning</h2>

                    <p>
                        Learn through videos and audio resources.
                    </p>

                </header>


                <section class="media-grid">

                    <!-- Video Learning -->
                    <article class="media-card">

                        <h3>Video Learning</h3>

                        <p>
                            Watch an educational video to understand
                            concepts through visual demonstrations.
                        </p>

                        <video controls preload="metadata">

                            <source
                                src="course.mp4"
                                type="video/mp4">

                            Your browser does not support video playback.

                        </video>

                        <p class="media-caption">
                            Sample HTML5 video demonstration.
                        </p>

                    </article>


                    <!-- Audio Learning -->
                    <article class="media-card">

                        <h3>Audio Learning</h3>

                        <p>
                            Listen to audio content as another way
                            of exploring multimedia resources.
                        </p>

                        <audio controls preload="metadata">

                            <source
                                src="course.mp3"
                                type="audio/mpeg">

                            Your browser does not support audio playback.

                        </audio>

                        <p class="media-caption">
                            Sample HTML5 audio demonstration.
                        </p>

                    </article>

                </section>

            </section>

        </section>


        <!-- About Section -->
        <section id="about" class="about-section">

            <h2>About GyanYatra</h2>

            <p>
                GyanYatra is a student-focused learning platform designed
                to make educational courses and resources easier to access.
                Our goal is to encourage independent learning and help
                students develop knowledge and practical skills.
            </p>

        </section>

    </main>


    <!-- Footer -->
    <footer class="site-footer">

        <p>&copy; 2026 GyanYatra. All rights reserved.</p>

        <p>Designed for students, built for learning.</p>

    </footer>

</body>

</html>