<<<<<<< HEAD
<?php
require 'auth_check.php';
=======

<?php
>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
require_once __DIR__ . '/connect.php';

$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id < 1) {
    exit('Invalid course ID.');
}

$stmt = $pdo->prepare("SELECT * FROM courses WHERE course_id = ?");
$stmt->execute([$id]);

$course = $stmt->fetch();

if (!$course) {
    exit('Course not found.');
}

$title = $course['title'];
$description = $course['description'] ?? '';
$image = $course['image'] ?? '';
$alt = $course['alt'] ?? '';
$level = $course['level'];
$duration = $course['duration'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $alt = trim($_POST['alt'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    $durationNumber = filter_var($duration, FILTER_VALIDATE_INT);

    if ($title == '') {
        $errors[] = 'Please enter a course title.';
    } elseif (strlen($title) > 100) {
        $errors[] = 'Title must be within 100 characters.';
    }

    if ($level == '') {
        $errors[] = 'Please enter the course level.';
    } elseif (strlen($level) > 50) {
        $errors[] = 'Level must be within 50 characters.';
    }

    if ($durationNumber === false || $durationNumber < 1) {
        $errors[] = 'Please enter a valid duration.';
    }

    if (strlen($alt) > 255) {
        $errors[] = 'Image description must be within 255 characters.';
    }

    $maxSize = 2 * 1024 * 1024;

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    $imageFile = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large. Maximum size is 2 MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
        }
    }

    if (empty($errors)) {

        try {
            $oldImage = $course['image'] ?? '';

            if ($imageFile !== null) {
                $newImage = $imageFile;
            } else {
                $newImage = $oldImage;
            }

            $sql = "UPDATE courses
                    SET title = ?, description = ?, image = ?,
                        alt = ?, level = ?, duration = ?
                    WHERE course_id = ?";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                $title,
                $description ?: null,
                $newImage ?: null,
                $alt ?: null,
                $level,
                $durationNumber,
                $id
            ]);

            // Remove the old image after a successful update
            if ($imageFile !== null && $oldImage !== '') {

                if (!preg_match('#^https?://#', $oldImage)) {

                    $oldImagePath = __DIR__ . '/uploads/' . basename($oldImage);

                    if (is_file($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
            }

            header('Location: index.php#courses');
            exit;

        } catch (PDOException $e) {

            // Remove the new image if the database update fails
            if ($imageFile !== null) {

                $imagePath = __DIR__ . '/uploads/' . $imageFile;

                if (is_file($imagePath)) {
                    unlink($imagePath);
                }
            }

            error_log($e->getMessage());
            $errors[] = 'The course could not be updated. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course | Study Lounge</title>
    <link rel="stylesheet" href="index.css">
<<<<<<< HEAD
    <a href="logout.php">Logout</a>
=======
>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
</head>

<body>

    <header class="site-header">
        <a href="index.php#home" class="logo">Study <span>Lounge</span></a>

        <nav>
            <a href="index.php#home">Home</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#media">Media</a>
            <a href="add.php">Add Course</a>
        </nav>
    </header>

    <main>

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

                <section class="form-section">
                    <p class="label">Course Management</p>
                    <h2><span>01</span> Edit a Course</h2>
                    <p class="form-intro">Make changes to your existing course details.</p>

                    <?php if (!empty($errors)): ?>
                        <ul class="form-errors">
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <form action="edit.php?id=<?= (int)$id ?>"
                          method="POST"
                          enctype="multipart/form-data"
                          class="course-form">

                        <div class="form-field">
                            <label for="title">Course Title</label>
                            <input type="text" id="title" name="title"
                                   value="<?= htmlspecialchars($title) ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="description">Description</label>
                            <textarea id="description" name="description"
                                      rows="4"><?= htmlspecialchars($description) ?></textarea>
                        </div>

                        <div class="form-field">
                            <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
                            <input type="file" id="file" name="file"
                                   accept="image/jpeg,image/png,image/webp">
                        </div>

                        <div class="form-field">
                            <label for="alt">Image Description</label>
                            <input type="text" id="alt" name="alt"
                                   value="<?= htmlspecialchars($alt) ?>">
                        </div>

                        <div class="form-field">
                            <label for="level">Course Level</label>
                            <input type="text" id="level" name="level"
                                   value="<?= htmlspecialchars($level) ?>" required>
                        </div>

                        <div class="form-field">
                            <label for="duration">Duration in weeks</label>
                            <input type="number" id="duration" name="duration"
                                   min="1"
                                   value="<?= htmlspecialchars((string)$duration) ?>" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">Save Changes</button>
                            <a href="index.php#courses">Cancel</a>
                        </div>

                    </form>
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
