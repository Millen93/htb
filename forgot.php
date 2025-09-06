<?php
require 'includes/auth.php';

if (isAuthenticated()) {
    redirectToDashboard();
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $message = 'If the user exists, an email has been sent with reset instructions.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Guardian University</title>
    <link rel="stylesheet" href="./static/vendor/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="./static/styles/forgot.css">
</head>
<body>
    <div class="forgot-container">
        <div class="forgot-form">
            <div class="forgot-header">
                <h2>Student Portal</h2>
                <p>Enter your user ID and we will email a reset link to you.</p>
            </div>

            <?php if (isset($message)): ?>
                <div class="info-message">
                    <i class="fas fa-info-circle"></i>
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="username">User ID</label>
                    <input type="text" id="username" name="username" 
                           placeholder="Enter your User ID (e.g., GU2024001)" required>
                </div>

                <button type="submit" class="forgot-button">
                    Submit <i class="fas fa-arrow-right" style="margin-left: 8px;"></i>
                </button>
            </form>

            <div class="forgot-password">
                <a href="/login.php"><i class="fas fa-arrow-left" style="margin-left: 8px;"></i> Back to Login</a>
            </div>
        </div>
    </div>
</body>
</html>