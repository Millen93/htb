<?php
require '../config/db.php';
require '../includes/auth.php';
require '../models/User.php';
$config = require '../config/config.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit;
}

$userModel = new User($pdo);
$username = $_SESSION['username'];
$user = $userModel->getByUsername($username);

if (!$user) {
    die('User not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $full_name = $_POST['full_name'] ?? $user['full_name'];
    $email = $_POST['email'] ?? $user['email'];

    header('Location: profile.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
            background-color: #f3f4f6;
        }

        .sidebar {
            flex-shrink: 0;
            background-color: #1e293b;
            color: white;
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
        }

        .profile-card {
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .profile-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .input-field {
            border: 2px solid #cbd5e0;
            padding: 0.5rem;
            border-radius: 0.375rem;
            width: 100%;
        }

        .input-field:focus {
            border-color: #3182ce;
            outline: none;
        }

        .btn-primary {
            background: linear-gradient(90deg, #667eea, #764ba2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: background 0.3s, transform 0.3s;
        }

        .btn-primary:hover {
            background: linear-gradient(90deg, #764ba2, #667eea);
            transform: translateY(-2px);
        }

        .btn-primary:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.5);
        }

        .profile-section {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <?php include '../includes/lecturer/sidebar.php'; ?>
    </div>

    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-800">My Profile</h1>
                    <div class="flex items-center space-x-4">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-full bg-blue-600 flex items-center justify-center text-white">
                                <?= strtoupper(substr($user['full_name'], 0, 1)) ?>
                            </div>
                            <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <div class="p-6 space-y-6">
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded animate-bounce">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            <?php if (isset($success)): ?>
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded animate-bounce">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <!-- Profile Information Card -->
            <div class="profile-section bg-white rounded-xl shadow-md p-6 profile-card">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="p-2 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Profile Information</h2>
                </div>

                <form method="POST" action="profile.php">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                            <input type="text" value="<?= htmlspecialchars($user['username']) ?>" readonly class="input-field bg-gray-50">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                            <input type="text" name="full_name" value="<?= htmlspecialchars($user['full_name']) ?>" required class="input-field">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required class="input-field">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Role</label>
                            <input type="text" value="<?= htmlspecialchars($user['user_role']) ?>" readonly class="input-field bg-gray-50">
                        </div>

                        <div class="col-span-full">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Account Created</label>
                            <input type="text" value="<?= htmlspecialchars($user['created_at']) ?>" readonly class="input-field bg-gray-50">
                        </div>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" name="update_profile" class="btn-primary">
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>

            <!-- Password Change Card -->
            <div class="profile-section bg-white rounded-xl shadow-md p-6 profile-card">
                <div class="flex items-center space-x-3 mb-6">
                    <div class="p-2 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-800">Change Password</h2>
                </div>

                <form method="POST" action="profile.php" class="space-y-4">


                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                        <input type="password" name="new_password" required class="input-field" placeholder="Enter new password">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                        <input type="password" name="confirm_password" required class="input-field" placeholder="Confirm new password">
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit" name="change_password" class="btn-primary bg-gradient-to-r from-green-600 to-green-700 hover:from-green-700 hover:to-green-800">
                            Change Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>