<?php
require '../includes/auth.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit();
}

// Dummy settings data
$settings = [
    'general' => [
        'site_name' => 'University Portal',
        'site_description' => 'Educational Management System',
        'admin_email' => 'admin@university.edu',
        'timezone' => 'UTC',
        'maintenance_mode' => false
    ],
    'academic' => [
        'current_semester' => 'Fall 2024',
        'enrollment_open' => true,
        'max_courses_per_student' => 6,
        'late_enrollment_deadline' => '14', // days
        'course_withdrawal_deadline' => '30' // days
    ],
    'notification' => [
        'email_notifications' => true,
        'sms_notifications' => false,
        'notice_expiry_days' => '30',
        'reminder_frequency' => 'daily'
    ],
    'security' => [
        'session_timeout' => '30', // minutes
        'max_login_attempts' => '5',
        'password_expiry_days' => '90',
        'two_factor_auth' => false,
        'ip_whitelist' => ''
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Admin Dashboard</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            flex-shrink: 0;
            width: 15rem;
            background-color: #1a202c;
            color: white;
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="sidebar">
        <!-- Include Admin Sidebar -->
        <?php include '../includes/admin/sidebar.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">System Settings</h1>
                    <button type="button" id="saveAllSettings"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                        <span class="material-icons mr-2">save</span>
                        Save All Changes
                    </button>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <div class="grid grid-cols-6 gap-6">
                <!-- Settings Navigation -->
                <div class="col-span-6 lg:col-span-1">
                    <div class="bg-white rounded-lg shadow-sm p-4">
                        <nav class="space-y-1">
                            <a href="#general" class="flex items-center px-3 py-2 text-sm font-medium text-indigo-600 rounded-md bg-indigo-50">
                                <span class="material-icons mr-3 text-indigo-500">settings</span>
                                General
                            </a>
                            <a href="#academic" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50">
                                <span class="material-icons mr-3 text-gray-400">school</span>
                                Academic
                            </a>
                            <a href="#notification" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50">
                                <span class="material-icons mr-3 text-gray-400">notifications</span>
                                Notifications
                            </a>
                            <a href="#security" class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 rounded-md hover:bg-gray-50">
                                <span class="material-icons mr-3 text-gray-400">security</span>
                                Security
                            </a>
                        </nav>
                    </div>
                </div>

                <!-- Settings Forms -->
                <div class="col-span-6 lg:col-span-5 space-y-6">
                    <!-- General Settings -->
                    <form id="general" class="bg-white rounded-lg shadow-sm">
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">General Settings</h2>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Site Name</label>
                                    <input type="text" name="site_name" value="<?php echo htmlspecialchars($settings['general']['site_name']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Site Description</label>
                                    <textarea name="site_description" rows="3"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><?php echo htmlspecialchars($settings['general']['site_description']); ?></textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Admin Email</label>
                                    <input type="email" name="admin_email" value="<?php echo htmlspecialchars($settings['general']['admin_email']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Timezone</label>
                                    <select name="timezone" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="UTC" <?php echo $settings['general']['timezone'] === 'UTC' ? 'selected' : ''; ?>>UTC</option>
                                        <option value="EST" <?php echo $settings['general']['timezone'] === 'EST' ? 'selected' : ''; ?>>EST</option>
                                        <option value="PST" <?php echo $settings['general']['timezone'] === 'PST' ? 'selected' : ''; ?>>PST</option>
                                    </select>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="maintenance_mode"
                                        <?php echo $settings['general']['maintenance_mode'] ? 'checked' : ''; ?>
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label class="ml-2 block text-sm text-gray-700">
                                        Enable Maintenance Mode
                                    </label>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Academic Settings -->
                    <form id="academic" class="bg-white rounded-lg shadow-sm">
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Academic Settings</h2>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Current Semester</label>
                                    <input type="text" name="current_semester" value="<?php echo htmlspecialchars($settings['academic']['current_semester']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="enrollment_open"
                                        <?php echo $settings['academic']['enrollment_open'] ? 'checked' : ''; ?>
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label class="ml-2 block text-sm text-gray-700">
                                        Open Enrollment Period
                                    </label>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Maximum Courses per Student</label>
                                    <input type="number" name="max_courses_per_student" value="<?php echo htmlspecialchars($settings['academic']['max_courses_per_student']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Late Enrollment Deadline (days)</label>
                                    <input type="number" name="late_enrollment_deadline" value="<?php echo htmlspecialchars($settings['academic']['late_enrollment_deadline']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Notification Settings -->
                    <form id="notification" class="bg-white rounded-lg shadow-sm">
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Notification Settings</h2>
                            <div class="grid grid-cols-1 gap-6">
                                <div class="flex items-center">
                                    <input type="checkbox" name="email_notifications"
                                        <?php echo $settings['notification']['email_notifications'] ? 'checked' : ''; ?>
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label class="ml-2 block text-sm text-gray-700">
                                        Enable Email Notifications
                                    </label>
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="sms_notifications"
                                        <?php echo $settings['notification']['sms_notifications'] ? 'checked' : ''; ?>
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label class="ml-2 block text-sm text-gray-700">
                                        Enable SMS Notifications
                                    </label>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Notice Expiry (days)</label>
                                    <input type="number" name="notice_expiry_days" value="<?php echo htmlspecialchars($settings['notification']['notice_expiry_days']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Reminder Frequency</label>
                                    <select name="reminder_frequency" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        <option value="daily" <?php echo $settings['notification']['reminder_frequency'] === 'daily' ? 'selected' : ''; ?>>Daily</option>
                                        <option value="weekly" <?php echo $settings['notification']['reminder_frequency'] === 'weekly' ? 'selected' : ''; ?>>Weekly</option>
                                        <option value="monthly" <?php echo $settings['notification']['reminder_frequency'] === 'monthly' ? 'selected' : ''; ?>>Monthly</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>

                    <!-- Security Settings -->
                    <form id="security" class="bg-white rounded-lg shadow-sm">
                        <div class="p-6">
                            <h2 class="text-lg font-medium text-gray-900 mb-4">Security Settings</h2>
                            <div class="grid grid-cols-1 gap-6">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Session Timeout (minutes)</label>
                                    <input type="number" name="session_timeout" value="<?php echo htmlspecialchars($settings['security']['session_timeout']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Maximum Login Attempts</label>
                                    <input type="number" name="max_login_attempts" value="<?php echo htmlspecialchars($settings['security']['max_login_attempts']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">Password Expiry (days)</label>
                                    <input type="number" name="password_expiry_days" value="<?php echo htmlspecialchars($settings['security']['password_expiry_days']); ?>"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </div>
                                <div class="flex items-center">
                                    <input type="checkbox" name="two_factor_auth"
                                        <?php echo $settings['security']['two_factor_auth'] ? 'checked' : ''; ?>
                                        class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                    <label class="ml-2 block text-sm text-gray-700">
                                        Enable Two-Factor Authentication
                                    </label>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700">IP Whitelist (comma-separated)</label>
                                    <textarea name="ip_whitelist" rows="3"
                                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><?php echo htmlspecialchars($settings['security']['ip_whitelist']); ?></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('saveAllSettings').addEventListener('click', function() {
            alert('Saved 👍');
        });
    </script>
</body>

</html>