<?php
  require_once 'functions.php';

  $featuredCourses = [
    [
      "title" => "HTML and CSS",
      "description" => "Build and style responsive web pages with semantic HTML, Flexbox and Grid.",
      "image" => "https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80",
      "alt" => "Source code displayed on a dark screen",
      "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
      "title" => "Python",
      "description" => "Learn programming logic and problem solving.",
      "image" => "https://images.unsplash.com/photo-1461749280684-dccba630e2f6?auto=format&fit=crop&w=800&q=80",
      "alt" => "Monitor showing lines of code",
      "category" => ["Level" => "Beginner", "Length" => "8 weeks"]
    ],
    [
      "title" => "Databases",
      "description" => "Learn SQL and how data is stored.",
      "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80",
      "alt" => "Rows of servers in a data centre",
      "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
      "title" => "JavaScript",
      "description" => "Make your web pages interactive.",
      "image" => "https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80",
      "alt" => "Laptop with code open in an editor",
      "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
      "title" => "Java",
      "description" => "Build object-oriented applications.",
      "image" => "https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=800&q=80",
      "alt" => "Laptop and coffee on a developer's desk",
      "category" => ["Level" => "Intermediate", "Length" => "10 weeks"]
    ]
  ];

  $beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
  $courseSummaries = getCourseSummaries($featuredCourses);
  $totalWeeks = getTotalWeeks($featuredCourses);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Lounge | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="index.css">
</head>

<body>                        

    <header class="site-header">
        <a href="#home" class="logo">Study <span>Lounge</span></a>

        <nav>
            <a href="#home">Home</a>
            <a href="#resources">Resources</a>
            <a href="#courses">Courses</a>
            <a href="#media">Media</a>
        </nav>
    </header>

    <main>

        <section class="hero" id="home">
            <div class="hero-inner">
                <div class="hero-text">
                    <p class="label">Welcome</p>
                    <h1>Study smarter, not harder.</h1>
                    <p>Notes, courses, video and audio lessons collected in one simple place for students.</p>
                    <a href="#resources" class="btn">Start learning</a>
                </div>

                <figure>
                    <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=900&q=80"
                         alt="Notebook and pen on a study desk">
                    <figcaption>Small steps every day add up.</figcaption>
                </figure>
            </div>
        </section>

        <div class="layout">

            <aside class="sidebar">
                <h2>Announcements</h2>
                <h3>New courses</h3>
                <p>New programming courses are available.</p>
                <h3>Revision reminder</h3>
                <p>Revise your lessons regularly.</p>

                <h2>Study tips</h2>
                <ul class="tips">
                    <li>Make a daily plan.</li>
                    <li>Take regular breaks.</li>
                    <li>Practise what you learn.</li>
                </ul>
            </aside>

            <div class="content">

                <section id="resources">
                    <h2><span>01</span> Learning Resources</h2>

                    <article class="resource">
                        <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=500&q=80"
                             alt="Student programming on a laptop">
                        <div>
                            <h3>Programming</h3>
                            <p>Learn HTML, CSS, Java and PHP with clear examples.</p>
                            <a href="https://www.w3schools.com/">Open resource</a>
                        </div>
                    </article>

                    <article class="resource">
                        <img src="https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=500&q=80"
                             alt="Open books and a notebook on a table">
                        <div>
                            <h3>Study Materials</h3>
                            <p>Find notes, books and revision guides.</p>
                            <a href="https://www.khanacademy.org/">Open resource</a>
                        </div>
                    </article>

                    <article class="resource">
                        <img src="https://images.unsplash.com/photo-1516321497487-e288fb19713f?auto=format&fit=crop&w=500&q=80"
                             alt="Person taking an online lesson on a laptop">
                        <div>
                            <h3>Online Learning</h3>
                            <p>Improve your skills with online courses and tutorials.</p>
                            <a href="https://www.coursera.org/">Open resource</a>
                        </div>
                    </article>
                </section>

                <section id="courses">
                    <h2><span>02</span> Popular Courses</h2>

                    <div class="course-grid">
                        <?php foreach ($featuredCourses as $index => $course): ?>
                            <article class="course<?= $index === 0 ? ' course-wide' : '' ?>">
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                                <p class="level"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></p>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <h3 class="sub-title">Beginner Courses</h3>

                    <div class="course-grid">
                        <?php foreach ($beginnerCourses as $course): ?>
                            <article class="course">
                                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                                <p class="level"><?= $course["category"]["Level"] ?> &middot; <?= $course["category"]["Length"] ?></p>
                                <h3><?= $course["title"] ?></h3>
                                <p><?= $course["description"] ?></p>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <h3 class="sub-title">Course at a Glance</h3>

                    <ul class="glance">
                        <?php foreach ($courseSummaries as $summary): ?>
                            <li><?= $summary ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>
                </section>

                <section id="media">
                    <h2><span>03</span> Video &amp; Audio</h2>

                    <div class="media-stack">
                        <div>
                            <h3>Lesson video</h3>
                            <video controls preload="metadata">
                                <source src="https://www.w3schools.com/html/mov_bbb.mp4" type="video/mp4">
                                Your browser does not support the video element.
                            </video>
                        </div>

                        <div>
                            <h3>Focus music</h3>
                            <audio controls preload="none">
                                <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                                Your browser does not support the audio element.
                            </audio>
                            <p>Calm background music for long study sessions.</p>
                        </div>
                    </div>
                </section>

            </div>

        </div>

    </main>

    <footer class="site-footer">
        <div class="footer-inner">
            <p><strong>Study Lounge</strong></p>
            <p>Created by Kritan Shrestha &middot; Herald College Kathmandu</p>
            <p><a href="mailto:krita@gmail.com">krita@gmail.com</a></p>
        </div>
    </footer>

</body>
</html>