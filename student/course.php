<?php require '../includes/auth.php';
require '../config/db.php';
require '../models/Course.php';
if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}
$course_id = $_GET['id'] ?? null;
if (!$course_id) {
    header('Location: /student/mycourses.php');
    exit();
}
$courseModel = new Course($pdo);

// Check if the student is enrolled in the course
if (!$courseModel->isStudentEnrolledInCourse($course_id, $_SESSION['user_id'])) {
    echo "Access denied. You are not enrolled in this course.";
    exit();
}

$course = $courseModel->getCourseDetails($course_id);
if (!$course) {
    header('Location: /student/mycourses.php');
    exit();
} ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <link rel="stylesheet" href="./static/vendor/fontawesome/css/all.min.css">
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
            height: 100vh;
            position: fixed;
        }

        .main-content {
            flex: 1;
            margin-left: 15rem;
            overflow-y: auto;
        }

        .course-card {
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .course-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="sidebar"> <!-- Include Sidebar --> <?php include '../includes/student/sidebar.php'; ?> </div> <!-- Main Content -->
    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">Course Details</h1>
                </div>
            </div>
        </nav>
        <div class="p-6">
            <div class="bg-white rounded-xl shadow-lg mb-6 course-card overflow-hidden">
                <div class="p-6">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800 border-b pb-2 border-blue-100"><?php echo htmlspecialchars($course['course_name']); ?></h2>
                    <div class="grid grid-cols-2 gap-4 text-gray-700">
                        <div>
                            <p class="mb-2"><strong class="text-blue-600">Course Code:</strong> <?php echo htmlspecialchars($course['course_code']); ?></p>
                            <p class="mb-2"><strong class="text-blue-600">Credits:</strong> <?php echo htmlspecialchars($course['credits']); ?></p>
                            <p class="mb-2"><strong class="text-blue-600">Lecturer:</strong> <?php echo htmlspecialchars($course['lecturer_name']); ?></p>
                        </div>
                        <div>
                            <p class="mb-2"><strong class="text-blue-600">Assignments:</strong> <?php echo htmlspecialchars($course['assignment_count']); ?></p>
                        </div>
                    </div>
                    <div class="mt-4 bg-blue-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-blue-800 mb-2">Course Description</h3>
                        <p class="text-gray-600"><?php echo htmlspecialchars($course['course_description']); ?></p>
                    </div>
                    <div class="mt-6 flex space-x-4"> <a href="/student/assignments.php?course_id=<?php echo $course['course_id']; ?>" class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 transition">View Assignments</a> <a href="/student/grades.php?course_id=<?php echo $course['course_id']; ?>" class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600 transition">View Grades</a> </div>
                    <div class="mt-4"> <a href="/student/mycourses.php" class="text-blue-600 hover:text-blue-800">Back to My Courses →</a> </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>