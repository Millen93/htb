<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Course.php';
require '../models/Activity.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$courseModel = new Course($pdo);

// Fetch courses being taught by the lecturer
$teaching_courses = $courseModel->getCoursesByLecturer($lecturer_id);

// Fetch upcoming deadlines
$upcoming_deadlines = $courseModel->getUpcomingAssignments($lecturer_id);

// Fetch recent messages
$recent_messages_query = "
    SELECT 
        m.*, 
        u.full_name as student_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.user_id
    WHERE m.receiver_id = :lecturer_id
    ORDER BY m.sent_at DESC
    LIMIT 5
";
$stmt = $pdo->prepare($recent_messages_query);
$stmt->execute(['lecturer_id' => $lecturer_id]);
$recent_messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch announcements
$announcements_query = "
    SELECT 
        n.* 
    FROM notices n
    WHERE n.created_by = :lecturer_id
    ORDER BY n.created_at DESC
    LIMIT 5
";
$stmt = $pdo->prepare($announcements_query);
$stmt->execute(['lecturer_id' => $lecturer_id]);
$announcements = $stmt->fetchAll(PDO::FETCH_ASSOC);

$activity = new Activity($pdo);
$recent_submissions = $activity->getRecentAssignmentSubmissions(2);
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lecturer Dashboard</title>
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
        <?php include '../includes/lecturer/sidebar.php'; ?>
    </div>
    <div class="main-content">
        <!-- Include Lecturer Sidebar -->

        <!-- Main Content -->
        <div class="flex-1">
            <nav class="bg-white shadow-sm">
                <div class="mx-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-semibold text-gray-800">Lecturer Dashboard</h1>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="p-6">
                <!-- Quick Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <span class="material-icons text-blue-500 text-3xl">school</span>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Active Courses</h3>
                                <p class="text-2xl font-semibold"><?php echo count($teaching_courses); ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <span class="material-icons text-green-500 text-3xl">people</span>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Total Students</h3>
                                <p class="text-2xl font-semibold">
                                    <?php
                                    echo array_sum(array_column($teaching_courses, 'enrolled_students'));
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <span class="material-icons text-yellow-500 text-3xl">assignment</span>
                            <div class="ml-4">
                                <h3 class="text-gray-500 text-sm">Pending Grades</h3>
                                <p class="text-2xl font-semibold">
                                    <?php
                                    $total_submissions = array_sum(array_column($upcoming_deadlines, 'submission_count'));
                                    echo $total_submissions;
                                    ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <!-- Today's Schedule -->


                    <!-- Upcoming Deadlines -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200">
                            <h2 class="text-xl font-semibold">Upcoming Deadlines</h2>
                        </div>
                        <div class="p-4">
                            <div class="space-y-4">
                                <?php foreach ($upcoming_deadlines as $deadline): ?>
                                    <div class="flex items-start space-x-4">
                                        <div class="rounded-full bg-red-100 p-2">
                                            <span class="material-icons text-red-600">assignment</span>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-medium"><?php echo htmlspecialchars($deadline['course_code']); ?> -
                                                <?php echo htmlspecialchars($deadline['title']); ?></h3>
                                            <p class="text-sm text-gray-600">
                                                Due: <?php echo date('M j, Y', strtotime($deadline['due_date'])); ?>
                                            </p>
                                            <p class="text-sm text-gray-500">
                                                <?php echo $deadline['submission_count']; ?> submissions received
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Messages -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200">
                            <h2 class="text-xl font-semibold">Recent Messages</h2>
                        </div>
                        <div class="p-4">
                            <div class="space-y-4">
                                <?php foreach ($recent_messages as $message): ?>
                                    <div class="flex items-start space-x-4">
                                        <div class="rounded-full bg-purple-100 p-2">
                                            <span class="material-icons text-purple-600">email</span>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-medium"><?php echo htmlspecialchars($message['student_name']); ?></h3>

                                            <p class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars($message['content']); ?>
                                            </p>
                                            <p class="text-sm text-gray-400">
                                                Received: <?php echo date('M j, Y h:i A', strtotime($message['sent_at'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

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
                                <a href="/lecturer/submissions.php" class="text-indigo-600 hover:text-indigo-900">View all submissions →</a>
                            </div>
                        </div>
                    </div>

                    <!-- Announcements -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-4 border-b border-gray-200">
                            <h2 class="text-xl font-semibold">Announcements</h2>
                        </div>
                        <div class="p-4">
                            <div class="space-y-4">
                                <?php foreach ($announcements as $announcement): ?>
                                    <div class="flex items-start space-x-4">
                                        <div class="rounded-full bg-green-100 p-2">
                                            <span class="material-icons text-green-600">announcement</span>
                                        </div>
                                        <div class="flex-1">
                                            <h3 class="font-medium"><?php echo htmlspecialchars($announcement['title']); ?></h3>
                                            <p class="text-sm text-gray-600">
                                                <?php echo htmlspecialchars($announcement['content']); ?>
                                            </p>
                                            <p class="text-sm text-gray-400">
                                                Posted: <?php echo date('M j, Y h:i A', strtotime($announcement['created_at'])); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>