<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Course.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$courseModel = new Course($pdo);

// Fetch courses taught by the lecturer
$courses = $courseModel->getCoursesByLecturer($lecturer_id);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Courses - Lecturer Dashboard</title>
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

<body>

    <div class="sidebar">
        <?php include '../includes/lecturer/sidebar.php'; ?>
    </div>
    <div class="main-content bg-gray-100">
        <div class="flex-1">
            <nav class="bg-white shadow-sm">
                <div class="mx-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-semibold text-gray-800">Your Courses</h1>
                        <div class="flex items-center space-x-4">
                            <span class="text-gray-600">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="p-6">
                <!-- Courses Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
                    <?php foreach ($courses as $course): ?>
                        <div class="bg-white rounded-lg shadow hover:shadow-md transition-shadow">
                            <div class="p-6">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="text-xl font-semibold text-gray-800">
                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                        </h3>
                                        <p class="text-gray-600">
                                            <?php echo htmlspecialchars($course['course_name']); ?>
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <span class="inline-block bg-blue-100 text-blue-800 text-sm px-2 py-1 rounded">
                                            <?php echo $course['credits']; ?> Credits
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 space-y-2">
                                    <div class="flex items-center text-gray-600">
                                        <span class="material-icons text-sm mr-2">people</span>
                                        <span><?php echo $course['enrolled_students']; ?> Students</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <span class="material-icons text-sm mr-2">assignment</span>
                                        <span><?php echo $course['total_assignments']; ?> Assignments</span>
                                    </div>
                                    <div class="flex items-center text-gray-600">
                                        <span class="material-icons text-sm mr-2">upload_file</span>
                                        <span><?php echo $course['total_submissions']; ?> Submissions</span>
                                    </div>
                                </div>

                                <div class="mt-6 flex space-x-2">
                                    <a href="submissions.php?course_id=<?php echo $course['course_id']; ?>"
                                        class="flex-1 bg-blue-500 text-white text-center px-4 py-2 rounded hover:bg-blue-600">
                                        View Submissions
                                    </a>
                                    <a href="assignments.php?course_id=<?php echo $course['course_id']; ?>"
                                        class="flex-1 bg-green-500 text-white text-center px-4 py-2 rounded hover:bg-green-600">
                                        View Assignments
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>


            </div>
        </div>
    </div>
</body>

</html>