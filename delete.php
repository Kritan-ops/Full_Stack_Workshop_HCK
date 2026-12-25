<<<<<<< HEAD
<?php
require 'auth_check.php';
=======

<?php
>>>>>>> 49f083dd9e404a34a63b05e74903512ac346659b
require_once __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id && $id > 0) {
        try {
            $stmt = $pdo->prepare("SELECT image FROM courses WHERE course_id = ?");
            $stmt->execute([$id]);
            $course = $stmt->fetch();

            if ($course) {
                $stmt = $pdo->prepare("DELETE FROM courses WHERE course_id = ?");
                $stmt->execute([$id]);

                if ($stmt->rowCount() > 0) {
                    $oldImage = $course['image'] ?? '';

                    if ($oldImage !== '' && !preg_match('#^https?://#', $oldImage)) {
                        $imagePath = __DIR__ . '/uploads/' . basename($oldImage);

                        if (is_file($imagePath)) {
                            unlink($imagePath);
                        }
                    }
                }
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
        }
    }
}

header('Location: index.php#courses');
exit;
