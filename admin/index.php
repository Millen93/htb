<?php 
require '../includes/auth.php';
require '../config/db.php';
require '../models/Activity.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit();
}

$activity = new Activity($pdo);

// Fetch data using Activity model
$recent_users = $activity->getRecentUserRegistrations();
$recent_submissions = $activity->getRecentAssignmentSubmissions();
$total_students = $activity->getTotalUsersByRole('student');
$total_lecturers = $activity->getTotalUsersByRole('lecturer');
$total_admins = $activity->getTotalUsersByRole('admin');
$total_enrollments = $activity->getTotalEnrollments();
$active_notices = $activity->getActiveNotices();
$active_courses = $activity->getActiveCourses();
$system_usage = $activity->getSystemUsage();

$system_stats = [
    'total_users' => $total_students + $total_lecturers + $total_admins,
    'active_courses' => $active_courses,
    'total_enrollments' => $total_enrollments,
    'active_notices' => $active_notices,
    'cpu_usage' => $system_usage['cpu_usage'],
    'ram_usage' => $system_usage['ram_usage'],
    'disk_usage' => $system_usage['disk_usage']
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
                    <h1 class="text-2xl font-semibold text-gray-800">Admin Dashboard</h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <!-- Statistics Overview -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-blue-500 text-3xl">people</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">Total Users</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['total_users']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-green-500 text-3xl">school</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">Active Courses</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['active_courses']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-purple-500 text-3xl">how_to_reg</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">Total Enrollments</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['total_enrollments']); ?></p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-yellow-500 text-3xl">campaign</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">Active Notices</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['active_notices']); ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-red-500 text-3xl">memory</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">CPU Usage</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['cpu_usage'], 2); ?>%</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-indigo-500 text-3xl">memory</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">RAM Usage</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['ram_usage'], 2); ?> MB</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="flex items-center">
                        <span class="material-icons text-orange-500 text-3xl">storage</span>
                        <div class="ml-4">
                            <h3 class="text-gray-500 text-sm">Disk Usage</h3>
                            <p class="text-2xl font-semibold"><?php echo number_format($system_stats['disk_usage'], 2); ?>%</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Users -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold">Recent User Registrations</h2>
                    </div>
                    <div class="p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left py-2">Name</th>
                                        <th class="text-left py-2">Role</th>
                                        <th class="text-left py-2">Registered</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_users as $user): ?>
                                    <tr class="border-t">
                                        <td class="py-2">
                                            <div>
                                                <div class="font-medium"><?php echo htmlspecialchars($user['full_name']); ?></div>
                                                <div class="text-sm text-gray-500"><?php echo htmlspecialchars($user['email']); ?></div>
                                            </div>
                                        </td>
                                        <td class="py-2">
                                            <span class="px-2 py-1 text-xs rounded-full <?php echo $user['user_role'] === 'student' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'; ?>">
                                                <?php echo ucfirst(htmlspecialchars($user['user_role'])); ?>
                                            </span>
                                        </td>
                                        <td class="py-2 text-gray-500">
                                            <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                        </td>
                                       
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <a href="/admin/users.php" class="text-indigo-600 hover:text-indigo-900">View all users →</a>
                        </div>
                    </div>
                </div>

                <!-- Recent Submissions -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-4 border-b border-gray-200">
                        <h2 class="text-xl font-semibold">Recent Assignment Submissions</h2>
                    </div>
                    <div class="p-4">
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead>
                                    <tr>
                                        <th class="text-left py-2">Title</th>
                                        <th class="text-left py-2">Student</th>
                                        <th class="text-left py-2">Submitted At</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_submissions as $submission): ?>
                                    <tr class="border-t">
                                        <td class="py-2">
                                            <div class="font-medium"><?php echo htmlspecialchars($submission['submission_title']); ?></div>
                                        </td>
                                        <td class="py-2 text-gray-500">
                                            <?php echo htmlspecialchars($submission['student_id']); ?>
                                        </td>
                                        <td class="py-2 text-gray-500">
                                            <?php echo date('M d, Y H:i', strtotime($submission['submitted_at'])); ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="mt-4">
                            <a href="/admin/submissions.php" class="text-indigo-600 hover:text-indigo-900">View all submissions →</a>
                        </div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
</body>
</html>