<?php
require_once 'functions.php';

$featuredCourses = [
    [
        "title" => "Web Development",
        "description" => "Learn HTML, CSS and JavaScript to create modern and responsive websites.",
        "image" => "https://media.geeksforgeeks.org/wp-content/cdn-uploads/20221222184908/web-development1.png",
        "alt" => "Web Development",
        "category" => ["Level" => "Intermediate", "Length" => 6]
    ],
    [
        "title" => "Python Programming",
        "description" => "Understand programming fundamentals, variables, loops, functions and problem solving.",
        "image" => "https://img-c.udemycdn.com/course/480x270/6084199_bf49_2.jpg?w=3840&q=75",
        "alt" => "Programming Programming",
        "category" => ["Level" => "Beginner", "Length" => 5]
    ],
    [
        "title" => "Database Management",
        "description" => "Learn SQL, database design, relationships and how to manage structured data.",
        "image" => "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSDzEDKAtD4uYgws56FgxkgEyxLogk3anhgZccH3yCzqO3RYj1CisMZNOc&s=10",
        "alt" => "Database Management",
        "category" => ["Level" => "Intermediate", "Length" => 8]
    ],
    [
        "title" => "UI/UX Design",
        "description" => "Explore design principles, wireframes, prototypes and user-friendly interfaces.",
        "image" => "https://www.arvato-systems.com/resource/blob/81580/227ae5b7b8abe48c35c64ee2097892a5/arvatosystems-digitalexperiences-ux-ui-design-grafik-en-data.png",
        "alt" => "User interface design on a computer",
        "category" => ["Level" => "Beginner", "Length" => 1]
    ]
];

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

// Demonstration: require_once can safely be called a second time.
require_once 'functions.php';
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

            <section class="main-content">


                <!-- Courses Section -->
                <section id="courses">

                    <header class="section-heading">
                        <h2>Our Courses</h2>
                        <p>Explore our courses and start building new skills.</p>
                    </header>

                    <section class="course-grid">
                        <?php foreach ($featuredCourses as $course): ?>
                            <article class="course-card">
                                <img src="<?= htmlspecialchars($course["image"]) ?>"
                                     alt="<?= htmlspecialchars($course["alt"]) ?>">
                                <section class="card-content">
                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                    <p><?= htmlspecialchars($course["description"]) ?></p>
                                    <span class="difficulty <?= strtolower($course["category"]["Level"]) ?>">
                                        <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    </span>
                                    <span class="course-duration">
                                        <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                    </span>
                                </section>
                            </article>
                        <?php endforeach; ?>
                    </section>

                    <section class="php-feature">
                        <h2>Beginner Courses</h2>
                        <section class="course-grid">
                            <?php foreach ($beginnerCourses as $course): ?>
                                <article class="course-card">
                                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                                         alt="<?= htmlspecialchars($course["alt"]) ?>">
                                    <section class="card-content">
                                        <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                        <p><?= htmlspecialchars($course["description"]) ?></p>
                                        <span class="difficulty beginner">Beginner</span>
                                        <span class="course-duration">
                                            <?= htmlspecialchars(formatDuration($course["category"]["Length"])) ?>
                                        </span>
                                    </section>
                                </article>
                            <?php endforeach; ?>
                        </section>
                    </section>

                    <section class="php-feature">
                        <h2>Course at a glance</h2>
                        <ul class="summary-list">
                            <?php foreach ($courseSummaries as $summary): ?>
                                <li><?= htmlspecialchars($summary) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </section>

                    <p class="total-weeks">
                        Total study time: <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
                    </p>

                </section>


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
