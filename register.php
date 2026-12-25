<?php
require 'connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = 'That username is already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                'INSERT INTO users (username, password) VALUES (?, ?)'
            );
            $stmt->execute([$username, $hash]);

            header('Location: login.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Study Lounge</title>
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
            <a href="login.php">Login</a>
        </nav>
    </header>

    <main>
        <div class="layout">

            <aside class="sidebar">
                <h2>Create Account</h2>
                <p>Register to access your Study Lounge account.</p>

                <h2>Study Tips</h2>
                <ul class="tips">
                    <li>Make a daily plan.</li>
                    <li>Take regular breaks.</li>
                    <li>Practise what you learn.</li>
                </ul>
            </aside>

            <div class="content">

                <section class="form-section">
                    <p class="label">Account Access</p>
                    <h2><span>01</span> Register</h2>
                    <p class="form-intro">Create your account by entering a username and password.</p>

                    <?php if ($error): ?>
                        <ul class="form-errors">
                            <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                        </ul>
                    <?php endif; ?>

                    <form method="POST" action="register.php" class="course-form">

                        <div class="form-field">
                            <label for="username">Username</label>
                            <input
                                type="text"
                                id="username"
                                name="username"
                                placeholder="Choose a username"
                                value="<?= htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                                required
                            >
                        </div>

                        <div class="form-field">
                            <label for="password">Password</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Choose a password"
                                required
                            >
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn">Register</button>
                            <a href="login.php">Already have an account? Login</a>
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
            <p><a href="mailto:Kritan@gmail.com">Kritan@gmail.com</a></p>
        </div>
    </footer>

</body>
</html>
```