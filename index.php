<?php

require_once 'function.php';

$beginnerCourses = getCoursesByLevel($courses, "Beginner");

$courseSummaries = getCourseSummaries($courses);

$totalStudyTime = getTotalWeeks($courses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Herald College Kathmandu</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="site-header">

        <nav>

            <a href="#" class="logo">
                Herald <span>College</span>
            </a>

            <ul class="navigation">
                <li><a href="#work">Home</a></li>
                <li><a href="#course">Class</a></li>
                <li><a href="#about">Faculty</a></li>
                <li><a href="#teaching">Teaching</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>

        </nav>

    </header>

    <main>

        <div class="content">

            <section id="work">

                <h1>Welcome to Herald College Kathmandu</h1>

                <p>
                    Herald College Kathmandu provides quality education
                    and helps students develop knowledge, creativity,
                    and practical skills for their future careers.
                </p>

                <div class="videos">

                    <figure>

                        <img
                            src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRNYOSuHylORnqRqpGns5JD3QDCdA7YY8rmBkZPGptjDSlUEt4ne2l9IRL-&s=10"
                            alt="Herald College Kathmandu"
                            width="500"
                        >

                        <figcaption>
                            Herald College Kathmandu - Building a Better Future.
                        </figcaption>

                    </figure>

                    <video width="640" height="360" controls>

                        <source src="Video.mp4" type="video/mp4">

                        Your browser does not support the video tag.

                    </video>

                </div>

            </section>

            <section id="course">

                <h2>Our Courses</h2>

                <div class="course-container">

                    <?php foreach ($courses as $course): ?>

                        <article>

                            <h3>
                                <?= $course["title"] ?>
                            </h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <p>
                                Level: <?= $course["category"]["Level"] ?>
                            </p>

                            <p>
                                Length: <?= formatDuration($course["category"]["Length"]) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <section id="beginner-courses">

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article>

                            <h3><?= $course["title"] ?></h3>

                            <p><?= $course["description"] ?></p>

                            <img
                                src="<?= $course["image"] ?>"
                                alt="<?= $course["alt"] ?>"
                            >

                            <p>
                                Level: <?= $course["category"]["Level"] ?>
                            </p>

                            <p>
                                Duration: <?= formatDuration($course["category"]["Length"]) ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>

            <section id="course-summary">

                <h2>Course at a glance</h2>

                <ul>

                    <?php foreach (getCourseSummaries($courses) as $summary): ?>

                        <li><?= $summary ?></li>

                    <?php endforeach; ?>

                </ul>

            </section>

            <section id="study-time">

                <h2>Total Study Time</h2>

                <p>
                    Total study time: <?= formatDuration($totalStudyTime) ?>
                </p>

            </section>

            <section id="about">

                <h2>Our Faculty</h2>

                <p>
                    Our experienced faculty members guide students
                    through practical learning and academic activities.
                </p>

            </section>

            <section id="teaching">

                <h2>Our Teaching Methods</h2>

                <article>

                    <h3>Practical Learning</h3>

                    <p>
                        Students gain practical experience through
                        projects, assignments, and group activities.
                    </p>

                </article>

                <article>

                    <h3>Interactive Classes</h3>

                    <p>
                        Interactive classes encourage students to
                        participate, communicate, and share ideas.
                    </p>

                </article>

            </section>

            <aside>

                <h2>Quick Information</h2>

                <ul>
                    <li>Student Activities</li>
                    <li>College Events</li>
                    <li>Learning Resources</li>
                    <li>Academic Programs</li>
                </ul>

            </aside>

            <section id="contact">

                <h2>Contact Us</h2>

                <p>Email: info@heraldcollege.edu.np</p>

                <p>Location: Kathmandu, Nepal</p>

            </section>

        </div>

    </main>

    <footer>

        <p>
            &copy; 2026 Herald College Kathmandu. All Rights Reserved.
        </p>

    </footer>

</body>

</html>
    