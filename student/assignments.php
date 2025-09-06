<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Assignment.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$student_id = $_SESSION['user_id'];
$course_id = $_GET['course_id'] ?? null;
$assignmentModel = new Assignment($pdo);
$assignments = $assignmentModel->getUpcomingAssignments($student_id, $course_id);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Assignments</title>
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

        .assignment-card {
            animation: fadeIn 0.3s ease-out forwards;
        }

        .assignment-card:hover {
            transform: translateY(-2px);
            transition: all 0.2s ease;
        }

        .due-soon {
            background: linear-gradient(45deg, #fff1f2, #fff);
        }

        .overdue {
            background: linear-gradient(45deg, #fef2f2, #fff);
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

        <nav class="bg-white border-b sticky top-0 z-10">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">My Assignments</h1>
                        <p class="text-sm text-gray-500 mt-1">Track your upcoming assignments and deadlines</p>
                    </div>
                   
                </div>
            </div>
        </nav>

        <!-- Assignments Grid -->
        <div class="max-w-7xl mx-auto px-6 py-8">
            <?php if (count($assignments) === 0): ?>
                <div class="text-center text-gray-600">
                    No assignments for this course.
                    <a href="/student/assignments.php" class="text-blue-600 hover:underline">View other assignments</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <?php foreach ($assignments as $assignment):
                        $due_date = strtotime($assignment['due_date']);
                        $days_until_due = ceil(($due_date - time()) / (60 * 60 * 24));
                        $card_class = $days_until_due < 0 ? 'overdue' : ($days_until_due <= 3 ? 'due-soon' : '');
                    ?>
                        <div class="assignment-card bg-white rounded-xl shadow-sm hover:shadow-md transition-all duration-200 <?php echo $card_class; ?>">
                            <div class="p-6">
                                <div class="flex items-start justify-between">
                                    <div>
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            <?php echo htmlspecialchars($assignment['title']); ?>
                                        </h3>
                                        <p class="text-sm text-gray-600 mt-1">
                                            <?php echo htmlspecialchars($assignment['course_name']); ?>
                                        </p>
                                    </div>
                                    <?php if ($days_until_due < 0): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Overdue
                                        </span>
                                    <?php elseif ($days_until_due <= 3): ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Due Soon
                                        </span>
                                    <?php else: ?>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-300 text-green-900">
                                            Upcoming
                                        </span>
                                    <?php endif; ?>
                                </div>

                                <div class="mt-4">
                                    <div class="flex items-center text-sm text-gray-500">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        Deadline: <?php echo date('M d, Y', $due_date); ?>
                                        <span class="ml-2 text-sm">
                                            (<?php echo $days_until_due < 0 ? abs($days_until_due) . ' days ago' : ($days_until_due == 0 ? 'Today' : $days_until_due . ' days left'); ?>)
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-6 flex space-x-3">
                                    <a href="/student/submission.php?assignment_id=<?php echo $assignment['assignment_id']; ?>"
                                        class="flex-1 inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
                                        View Details
                                    </a>

                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>