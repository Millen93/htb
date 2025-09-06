<?php
require 'includes/auth.php';
require 'models/User.php';

$config = require __DIR__ . '/config/config.php';
require __DIR__ . '/config/db.php';

if (isAuthenticated()) {
    redirectToDashboard();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $salt = $config['salt'];
    $hashed_password = hash('sha256', $password . $salt);

    $userClass = new User($pdo);
    $user = $userClass->getByUsernameAndPassword($username, $hashed_password);

    if ($user) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['user_role'];
        $_SESSION['user_id'] = $user['user_id'];
        redirectToDashboard();
        exit();
    } else {
        $error = 'Invalid username or password';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Guardian University</title>
    <link rel="stylesheet" href="./static/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="./static/styles/login.css">
    <style>
        .notification {
            display: none;
            position: fixed;
            top: 20px;
            right: 20px;
            background-color: rgb(0, 21, 46);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .notification a {
            color: lightblue;
        }
    </style>
</head>

<body>
    <div class="notification" id="notification">Welcome to the Student Portal!<br>
        <p>
            Please don't forget to checkout the
            <a href="/static/downloads/Guardian_University_Student_Portal_Guide.pdf">Portal Guide</a>
        </p>
    </div>
    <div class="login-container">
        <div class="login-form">
            <div class="login-header">
                <h2>Student Portal</h2>
                <p>Please log in with your student credentials.</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="error-message">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Enter your student ID (e.g., GUXXXXXXX)"
                        required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <div class="remember-me">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="login-button">
                    Log In <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>
            </form>

            <div class="forgot-password">
                <a href="/forgot.php">Forgot Password</a> | <a
                    href="/static/downloads/Guardian_University_Student_Portal_Guide.pdf">Help</a>
            </div>
        </div>
    </div>
    <script>
        window.onload = function() {
            var notification = document.getElementById('notification');
            notification.style.display = 'block';
            setTimeout(function() {
                notification.style.display = 'none';
            }, 7000);
        };
    </script>
</body>

</html>