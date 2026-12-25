<?php
require_once __DIR__ . '/session_config.php';
require_once __DIR__ . '/connect.php';


$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        header('Location: index.php');
        exit;
    }

    $error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Study Lounge</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <header class="site-header">
        <a href="index.php#home" class="logo">Study <span>Lounge</span></a>
        <nav>
            <a href="index.php#home">Home</a>
            <a href="index.php#resources">Resources</a>
            <a href="index.php#courses">Courses</a>
            <a href="index.php#media">Media</a>
        </nav>
        <div class="header-actions">
            <a href="register.php" class="register-btn">Register</a>
        </div>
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
                    <p class="label">Account</p>
                    <h2><span>01</span> Login</h2>
                    <p class="form-intro">Login to your Study Lounge account.</p>

                    <?php if ($error !== ''): ?>
                        <ul class="form-errors">
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        </ul>
                    <?php endif; ?>

                    <form method="POST" class="course-form">
                        <div class="form-field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" required>
                        </div>

                        <div class="form-field">
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" required>
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">Login</button>
                            <a href="register.php">Create an account</a>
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