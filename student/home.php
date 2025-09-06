<?php 
require '../includes/auth.php';
require '../config/db.php';
require '../models/Assignment.php';
require '../models/Notice.php';
require '../models/Message.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$student_id = $_SESSION['user_id'];
$assignmentModel = new Assignment($pdo);
$noticeModel = new Notice($pdo);
$messageModel = new Message($pdo);

$upcoming_assignments = $assignmentModel->getUpcomingAssignments($student_id);
$recent_notices = $noticeModel->getRecentNotices(3);
$recent_messages = $messageModel->getRecentMessages($student_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <!-- Include Sidebar -->
        <?php include '../includes/student/sidebar.php'; ?>

        <!-- Main Content -->
        <div class="flex-1">
            <nav class="bg-white shadow-sm">
                <div class="mx-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-semibold text-gray-800">Dashboard</h1>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Recent Messages -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-4">Recent Messages</h2>
                        <div class="space-y-3">
                            <?php foreach ($recent_messages as $message): ?>
                            <div class="border-b pb-2">
                                <h3 class="font-medium"><?php echo htmlspecialchars($message['content']); ?></h3>
                                <p class="text-gray-600">From: <?php echo htmlspecialchars($message['sender_name']); ?></p>
                                <p class="text-sm text-gray-500">Sent: <?php echo date('M d, Y', strtotime($message['sent_at'])); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4">
                            <a href="/student/chats.php" class="text-blue-600 hover:text-blue-800">View All Messages →</a>
                        </div>
                    </div>

                    <!-- Upcoming Assignments -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-4">Upcoming Assignments</h2>
                        <div class="space-y-3">
                            <?php foreach ($upcoming_assignments as $assignment): ?>
                            <div class="border-b pb-2">
                                <h3 class="font-medium"><?php echo htmlspecialchars($assignment['title']); ?></h3>
                                <p class="text-gray-600">Due: <?php echo date('M d, Y', strtotime($assignment['due_date'])); ?></p>
                                <p class="text-sm">Course: <?php echo htmlspecialchars($assignment['course_name']); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4">
                            <a href="/student/assignments.php" class="text-blue-600 hover:text-blue-800">View All Assignments →</a>
                        </div>
                    </div>

                    <!-- Notices -->
                    <div class="bg-white p-6 rounded-lg shadow">
                        <h2 class="text-xl font-semibold mb-4">Recent Notices</h2>
                        <div class="space-y-3">
                            <?php foreach ($recent_notices as $notice): ?>
                            <div class="border-b pb-2">
                                <h3 class="font-medium"><?php echo htmlspecialchars($notice['title']); ?></h3>
                                <p class="text-sm text-gray-600">Posted: <?php echo date('M d, Y', strtotime($notice['created_at'])); ?></p>
                                <p class="text-gray-700"><?php echo htmlspecialchars(substr($notice['content'], 0, 100)) . '...'; ?></p>
                                <p class="text-sm text-gray-500">By: <?php echo htmlspecialchars($notice['author_name']); ?></p>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-4">
                            <a href="/student/notices.php" class="text-blue-600 hover:text-blue-800">View All Notices →</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>