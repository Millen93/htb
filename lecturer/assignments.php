<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Assignment.php';
require '../models/Course.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$assignmentModel = new Assignment($pdo);
$courseModel = new Course($pdo);

// Handle assignment deletion
// if (isset($_POST['delete_assignment'])) {
//     $assignment_id = $_POST['assignment_id'];
//     $assignmentModel->delete($assignment_id, $lecturer_id);
// }

// Fetch lecturer's courses for the dropdown
$courses = $courseModel->getCoursesByLecturer($lecturer_id);

// Get selected course filter
$selected_course = isset($_GET['course_id']) ? $_GET['course_id'] : 'all';

// Fetch assignments with course details and submission counts
$assignments = $assignmentModel->getAssignmentsByLecturer($lecturer_id, $selected_course !== 'all' ? $selected_course : null);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignments - Lecturer Dashboard</title>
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
                        <h1 class="text-2xl font-semibold text-gray-800">Assignments</h1>
                      
                    </div>
                </div>
            </nav>

            <div class="p-6">
                <!-- Filters -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="p-4">
                        <form action="" method="GET" class="flex space-x-4">
                            <div class="flex-1">
                                <label for="course_id" class="block text-sm font-medium text-gray-700 mb-1">Filter by Course</label>
                                <select name="course_id" id="course_id"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200"
                                    onchange="this.form.submit()">
                                    <option value="all">All Courses</option>
                                    <?php foreach ($courses as $course): ?>
                                        <option value="<?php echo $course['course_id']; ?>"
                                            <?php echo $selected_course == $course['course_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($course['course_code'] . ' - ' . $course['course_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Assignments List -->
                <div class="bg-white rounded-lg shadow">
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Course
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Assignment
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Due Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Submissions
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                <?php if (empty($assignments)): ?>
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                                            No assignments found
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($assignments as $assignment): ?>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($assignment['course_code']); ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    <?php echo htmlspecialchars($assignment['title']); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php echo htmlspecialchars(substr($assignment['description'], 0, 100)) . '...'; ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <?php echo date('M j, Y', strtotime($assignment['due_date'])); ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php
                                                    $days_left = (strtotime($assignment['due_date']) - time()) / (60 * 60 * 24);
                                                    echo $days_left > 0 ? floor($days_left) . ' days left' : 'Past due';
                                                    ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900">
                                                    <?php echo $assignment['submission_count']; ?> / <?php echo $assignment['total_students']; ?>
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    <?php
                                                    $submission_rate = $assignment['total_students'] > 0
                                                        ? round(($assignment['submission_count'] / $assignment['total_students']) * 100)
                                                        : 0;
                                                    echo $submission_rate . '% submitted';
                                                    ?>
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <?php
                                                $now = time();
                                                $due_date = strtotime($assignment['due_date']);
                                                if ($now < $due_date) {
                                                    echo '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>';
                                                } else {
                                                    echo '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Closed</span>';
                                                }
                                                ?>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                <div class="flex justify-end space-x-2">
                                                    <a href="submissions.php?assignment_id=<?php echo $assignment['assignment_id']; ?>"
                                                        class="text-blue-600 hover:text-blue-900">View Submissions</a>
                                                  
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
    </div>

    <script>
        // Confirm before deleting assignments
        function confirmDelete(assignmentId) {
            if (confirm('Are you sure you want to delete this assignment? This action cannot be undone.')) {
                document.getElementById('delete-form-' + assignmentId).submit();
            }
        }
    </script>
</body>

</html>