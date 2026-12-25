<<<<<<< HEAD
<?php
require_once __DIR__ . '/session_config.php';
=======


<?php
>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
require_once 'functions.php';
require_once __DIR__ . '/connect.php';

$search = trim($_GET['q'] ?? '');
$filter = trim($_GET['filter'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));

$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'level = :filter';
    $params['filter'] = $filter;
}

$whereSql = '';

if (!empty($where)) {
    $whereSql = ' WHERE ' . implode(' AND ', $where);
}

<<<<<<< HEAD
=======

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
$countSql = 'SELECT COUNT(*) FROM courses' . $whereSql;
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalCourses = (int)$countStmt->fetchColumn();

<<<<<<< HEAD
=======

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
$totalPages = max(1, (int)ceil($totalCourses / $perPage));
$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

<<<<<<< HEAD
=======

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
$sql = 'SELECT course_id, title, description, image, alt, level, duration
        FROM courses'
        . $whereSql .
        ' ORDER BY course_id ASC
          LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value, PDO::PARAM_STR);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$rows = $stmt->fetchAll();

<<<<<<< HEAD
$featuredCourses = [];

foreach ($rows as $row) {
=======

$featuredCourses = [];

foreach ($rows as $row) {

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
    $img = $row['image'] ?? '';

    if ($img !== '' && !preg_match('#^https?://#', $img)) {
        $img = 'uploads/' . rawurlencode($img);
    }

    $featuredCourses[] = [
        "id" => $row['course_id'],
        "title" => $row['title'],
        "description" => $row['description'] ?? '',
        "image" => $img,
        "alt" => $row['alt'] ?? '',
        "category" => [
            "Level" => $row['level'],
            "Length" => $row['duration'] . ' weeks'
        ]
    ];
}

<<<<<<< HEAD
=======

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");
$courseSummaries = getCourseSummaries($featuredCourses);
$totalWeeks = getTotalWeeks($featuredCourses);

<<<<<<< HEAD
=======
// Get available levels
>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
$levelStmt = $pdo->query(
    'SELECT DISTINCT level FROM courses ORDER BY level ASC'
);

$levels = $levelStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<<<<<<< HEAD
=======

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

>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Study Lounge | Student Learning Resource Platform</title>
    <link rel="stylesheet" href="index.css">
</head>

<<<<<<< HEAD
<body>

<header class="site-header">
    <a href="#home" class="logo">Study <span>Lounge</span></a>

    <nav>
        <a href="#home">Home</a>
        <a href="#resources">Resources</a>
        <a href="#courses">Courses</a>
        <a href="#media">Media</a>
    </nav>

    <div class="header-actions">
        <?php if (!isset($_SESSION['user_id'])): ?>
            <a href="login.php" class="header-login">Login</a>
            <a href="register.php" class="register-btn">Register</a>
        <?php else: ?>
            <a href="logout.php" class="register-btn">Logout</a>
        <?php endif; ?>
    </div>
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

                <p><a href="add.php">Add a course</a></p>

                <form method="GET" action="index.php" class="course-search">

                    <input
                        type="text"
                        name="q"
                        placeholder="Search courses..."
                        value="<?= htmlspecialchars($search) ?>"
                    >

                    <select name="filter">
                        <option value="">All Levels</option>

                        <?php foreach ($levels as $level): ?>
                            <option value="<?= htmlspecialchars($level) ?>"
                                <?= $filter === $level ? 'selected' : '' ?>>
                                <?= htmlspecialchars($level) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">Search</button>

                    <a href="index.php#courses">Clear</a>

                </form>

                <?php if (!$featuredCourses): ?>
                    <p>No records found.</p>
                <?php endif; ?>

                <div class="course-grid">

                    <?php foreach ($featuredCourses as $index => $course): ?>

                        <article class="course<?= $index === 0 ? ' course-wide' : '' ?>">

                            <?php if ($course["image"] !== ''): ?>
                                <img src="<?= htmlspecialchars($course["image"]) ?>"
                                     alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <?php endif; ?>

                            <p class="level">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                - <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <div class="course-actions">

                                <a href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>

                                <form action="delete.php" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this course?');">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$course['id'] ?>">

                                    <button type="submit">Delete</button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <h3 class="sub-title">Beginner Courses</h3>

                <div class="course-grid">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course">

                            <?php if ($course["image"] !== ''): ?>
                                <img src="<?= htmlspecialchars($course["image"]) ?>"
                                     alt="<?= htmlspecialchars($course["alt"]) ?>">
                            <?php endif; ?>

                            <p class="level">
                                <?= htmlspecialchars($course["category"]["Level"]) ?>
                                - <?= htmlspecialchars($course["category"]["Length"]) ?>
                            </p>

                            <h3><?= htmlspecialchars($course["title"]) ?></h3>
                            <p><?= htmlspecialchars($course["description"]) ?></p>

                            <div class="course-actions">

                                <a href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>

                                <form action="delete.php" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this course?');">

                                    <input type="hidden" name="id"
                                           value="<?= (int)$course['id'] ?>">

                                    <button type="submit">Delete</button>

                                </form>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php if ($page > 1): ?>
                            <a href="?<?= htmlspecialchars(http_build_query([
                                'q' => $search,
                                'filter' => $filter,
                                'page' => $page - 1
                            ])) ?>#courses">Previous</a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <a href="?<?= htmlspecialchars(http_build_query([
                                'q' => $search,
                                'filter' => $filter,
                                'page' => $i
                            ])) ?>#courses"
                               class="<?= $i === $page ? 'current-page' : '' ?>">
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                        <?php if ($page < $totalPages): ?>
                            <a href="?<?= htmlspecialchars(http_build_query([
                                'q' => $search,
                                'filter' => $filter,
                                'page' => $page + 1
                            ])) ?>#courses">Next</a>
                        <?php endif; ?>

                    </div>

                <?php endif; ?>

                <h3 class="sub-title">Course at a Glance</h3>

                <ul class="glance">
                    <?php foreach ($courseSummaries as $summary): ?>
                        <li><?= htmlspecialchars($summary) ?></li>
                    <?php endforeach; ?>
                </ul>

                <p class="total">
                    Total study time: <?= formatDuration($totalWeeks) ?>
                </p>

            </section>

            <section id="media">
                <h2><span>03</span> Video and Audio</h2>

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
        <p>Herald College Kathmandu</p>
        <p><a href="mailto:kritan@gmail.com">kritan@gmail.com</a></p>
    </div>
</footer>

</body>
</html>
=======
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

                    <p><a href="add.php">Add a course</a></p>

                    <form method="GET" action="index.php" class="course-search">

                        <input
                            type="text"
                            name="q"
                            placeholder="Search courses..."
                            value="<?= htmlspecialchars($search) ?>"
                        >

                        <select name="filter">
                            <option value="">All Levels</option>

                            <?php foreach ($levels as $level): ?>
                                <option value="<?= htmlspecialchars($level) ?>"
                                    <?= $filter === $level ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($level) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>

                        <button type="submit">Search</button>

                        <a href="index.php#courses">Clear</a>

                    </form>

                    <?php if (!$featuredCourses): ?>
                        <p>No records found.</p>
                    <?php endif; ?>

                    <div class="course-grid">

                        <?php foreach ($featuredCourses as $index => $course): ?>

                            <article class="course<?= $index === 0 ? ' course-wide' : '' ?>">

                                <?php if ($course["image"] !== ''): ?>
                                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                                         alt="<?= htmlspecialchars($course["alt"]) ?>">
                                <?php endif; ?>

                                <p class="level">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    - <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </p>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <div class="course-actions">

                                    <a href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>

                                    <form action="delete.php" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this course?');">

                                        <input type="hidden" name="id"
                                               value="<?= (int)$course['id'] ?>">

                                        <button type="submit">Delete</button>

                                    </form>

                                </div>

                            </article>

                        <?php endforeach; ?>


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

                                <?php if ($course["image"] !== ''): ?>
                                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                                         alt="<?= htmlspecialchars($course["alt"]) ?>">
                                <?php endif; ?>

                                <p class="level">
                                    <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    - <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </p>

                                <h3><?= htmlspecialchars($course["title"]) ?></h3>
                                <p><?= htmlspecialchars($course["description"]) ?></p>

                                <div class="course-actions">

                                    <a href="edit.php?id=<?= (int)$course['id'] ?>">Edit</a>

                                    <form action="delete.php" method="POST"
                                          onsubmit="return confirm('Are you sure you want to delete this course?');">

                                        <input type="hidden" name="id"
                                               value="<?= (int)$course['id'] ?>">

                                        <button type="submit">Delete</button>

                                    </form>

                                </div>

                            </article>

                        <?php endforeach; ?>

                    </div>

                    <?php if ($totalPages > 1): ?>

                        <div class="pagination">

                            <?php if ($page > 1): ?>
                                <a href="?<?= htmlspecialchars(http_build_query([
                                    'q' => $search,
                                    'filter' => $filter,
                                    'page' => $page - 1
                                ])) ?>#courses">Previous</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                                <a href="?<?= htmlspecialchars(http_build_query([
                                    'q' => $search,
                                    'filter' => $filter,
                                    'page' => $i
                                ])) ?>#courses"
                                   class="<?= $i === $page ? 'current-page' : '' ?>">
                                    <?= $i ?>
                                </a>

                            <?php endfor; ?>

                            <?php if ($page < $totalPages): ?>
                                <a href="?<?= htmlspecialchars(http_build_query([
                                    'q' => $search,
                                    'filter' => $filter,
                                    'page' => $page + 1
                                ])) ?>#courses">Next</a>
                            <?php endif; ?>

                        </div>

                    <?php endif; ?>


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

                            <li><?= htmlspecialchars($summary) ?></li>

                            <li><?= $summary ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <p class="total">Total study time: <?= formatDuration($totalWeeks) ?></p>


                </section>

                <section id="media">
                    <h2><span>03</span> Video and Audio</h2>

                    <div class="media-stack">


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

            <p>Herald College Kathmandu</p>
            <p><a href="mailto:kritan@gmail.com">kritan@gmail.com</a></p>

        </div>
    </footer>

</body>

</html>



>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
