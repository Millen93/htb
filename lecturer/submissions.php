<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Submission.php';
require '../models/Course.php';
require '../models/Assignment.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$submissionModel = new Submission($pdo);
$courseModel = new Course($pdo);
$assignmentModel = new Assignment($pdo);

// Handle submission grading
if (isset($_POST['update_grade'])) {
    $submission_id = $_POST['submission_id'];
    $mark_given = $_POST['mark_given'];
    $submissionModel->updateGrade($submission_id, $mark_given, $lecturer_id);
}

// Get filters
$course_id = isset($_GET['course_id']) ? $_GET['course_id'] : 'all';
$assignment_id = isset($_GET['assignment_id']) ? $_GET['assignment_id'] : 'all';
$status = isset($_GET['status']) ? $_GET['status'] : 'all';

// Fetch lecturer's courses for filter
$courses = $courseModel->getCoursesByLecturer($lecturer_id);

// Fetch assignments for filter (based on selected course)
$assignments = $assignmentModel->getAssignmentsByCourse($lecturer_id, $course_id !== 'all' ? $course_id : null);

// Fetch submissions with filters
$submissions = $submissionModel->getSubmissionsByLecturer($lecturer_id, $course_id !== 'all' ? $course_id : null, $assignment_id !== 'all' ? $assignment_id : null, $status);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submissions - Lecturer Dashboard</title>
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
        <div class="flex-1">
            <nav class="bg-white shadow-sm">
                <div class="mx-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-2xl font-semibold text-gray-800">Student Submissions</h1>
                    </div>
                </div>
            </nav>

            <div class="p-6">
                <!-- Filters -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="p-4">
                        <form action="" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-1">Course</label>
                                <select name="course_id" id="course_id" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="all">All Courses</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?php echo $course['course_id']; ?>"
                                            <?php echo $course_id == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_code']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="assignment_id" class="block text-sm font-medium text-gray-700 mb-1">Assignment</label>
                                <select name="assignment_id" id="assignment_id" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="all">All Assignments</option>
                                    <?php foreach ($assignments as $assignment): ?>
                                        <option value="<?php echo $assignment['assignment_id']; ?>"
                                            <?php echo $assignment_id == $assignment['assignment_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($assignment['title']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" id="status" class="w-full rounded-md border-gray-300 shadow-sm">
                                    <option value="all" <?php echo $status == 'all' ? 'selected' : ''; ?>>All Status</option>
                                    <option value="graded" <?php echo $status == 'graded' ? 'selected' : ''; ?>>Graded</option>
                                    <option value="ungraded" <?php echo $status == 'ungraded' ? 'selected' : ''; ?>>Ungraded</option>
                                </select>
                            </div>

                            <div class="flex items-end">
                                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-lg hover:bg-blue-600">
                                    Apply Filters
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Submissions Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Student
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Assignment
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Submission Date
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Grade
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (empty($submissions)): ?>
                                <tr>
                                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                        No submissions found
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($submissions as $submission): ?>
                                    <tr>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($submission['student_name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php echo htmlspecialchars($submission['student_email']); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($submission['course_code']); ?> -
                                                <?php echo htmlspecialchars($submission['assignment_title']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                Due: <?php echo date('M j, Y', strtotime($submission['due_date'])); ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900">
                                                <?php echo date('M j, Y g:i A', strtotime($submission['submitted_at'])); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php
                                                $submitted_date = strtotime($submission['submitted_at']);
                                                $due_date = strtotime($submission['due_date']);
                                                echo $submitted_date <= $due_date ? 'On time' : 'Late';
                                                ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <?php if ($submission['mark_given'] !== null && $submission['mark_given'] !== 0): ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Graded
                                                </span>
                                            <?php else: ?>
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Ungraded
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="px-6 py-4">
                                            <form action="" method="POST" class="flex items-center space-x-2">
                                                <input type="hidden" name="submission_id" value="<?php echo $submission['submission_id']; ?>">
                                                <p class="w-20 rounded-md border-gray-300 shadow-sm">
                                                    <?php if ($submission['mark_given'] !== null) {
                                                        echo htmlspecialchars($submission['mark_given']);
                                                    } else {
                                                        echo "-";
                                                    } ?>
                                                </p>


                                            </form>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex space-x-2">
                                                <a href="view-submission.php?id=<?php echo $submission['submission_id']; ?>"
                                                    class="text-blue-600 hover:text-blue-900">
                                                    View Submission
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Dynamic assignment dropdown based on selected course
        document.getElementById('course_id').addEventListener('change', function() {
            const courseId = this.value;
            const assignmentSelect = document.getElementById('assignment_id');

            // Clear current options
            assignmentSelect.innerHTML = '<option value="all">All Assignments</option>';

            if (courseId !== 'all') {
                // Fetch assignments for selected course
                fetch(`/api/get-assignments.php?course_id=${courseId}`)
                    .then(response => response.json())
                    .then(assignments => {
                        assignments.forEach(assignment => {
                            const option = document.createElement('option');
                            option.value = assignment.assignment_id;
                            option.textContent = assignment.title;
                            assignmentSelect.appendChild(option);
                        });
                    });
            }
        });
    </script>
</body>

</html>