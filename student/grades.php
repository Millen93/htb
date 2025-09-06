<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Grade.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$student_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'] ?? null;
$gradeModel = new Grade($pdo);
$grades = $gradeModel->getGradesByStudent($student_id, $course_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Grades</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <style>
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

        .grade-card {
            animation: fadeIn 0.3s ease-out forwards;
            transition: all 0.2s ease;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .grade-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white shadow-xl">
        <?php include '../includes/student/sidebar.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen">
        <!-- Header -->
        <nav class="bg-white border-b sticky top-0 z-10 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">My Grades</h1>
                </div>
            </div>
        </nav>

        <!-- Grades Container -->
        <div class="max-w-7xl mx-auto px-6 py-8">
            <?php if (count($grades) === 0): ?>
                <div class="text-center text-gray-600">
                    No grades for this course.
                    <a href="/student/grades.php" class="text-blue-600 hover:underline">View all grades</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($grades as $grade): ?>
                        <div class="grade-card bg-white rounded-xl p-6 space-y-3">
                            <div class="flex justify-between items-center">
                                <h3 class="text-lg font-semibold text-gray-900">
                                    <?php echo htmlspecialchars($grade['course_name']); ?>
                                </h3>
                                <span class="px-3 py-1 bg-blue-50 text-blue-800 rounded-full text-sm font-medium">
                                    <?php echo htmlspecialchars($grade['grade']); ?>
                                </span>
                            </div>
                            <div class="border-t pt-3">
                                <p class="text-sm text-gray-600">
                                    Semester: <?php echo htmlspecialchars($grade['semester']); ?>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>