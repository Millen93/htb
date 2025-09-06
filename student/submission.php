<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Assignment.php';
require '../models/Submission.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$assignment_id = $_GET['assignment_id'] ?? null;
$student_id = $_SESSION['user_id'];

$assignmentModel = new Assignment($pdo);
$submissionModel = new Submission($pdo);

$assignment = $assignmentModel->read($assignment_id);

// Check if the student is enrolled in the course
if (!$submissionModel->isStudentEnrolledInCourse($assignment_id, $student_id)) {
    echo "Access denied. Assignment doesn't belong to a course you take.";
    exit();
}

if ($assignment) {
    $due_date = strtotime($assignment['due_date']);
    $current_date = time();

    if ($current_date > $due_date) {
        echo '<script>alert("The submission deadline has passed. You cannot submit this assignment."); window.location.href = "/student/assignments.php";</script>';
        exit();
    }
}

$success = null;
$existing_submission = $submissionModel->readByAssignmentAndStudent($assignment_id, $student_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $allowed_extensions = ['docx', 'xlsx'];
    $file = $_FILES['attachment'];
    $file_extension = pathinfo($file['name'], PATHINFO_EXTENSION);

    if (in_array($file_extension, $allowed_extensions)) {
        $upload_dir = '../attachment_uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $new_file_name = uniqid("attachment_", true) . '.' . $file_extension;
        $file_path = $upload_dir . $new_file_name;

        // Check if there's an existing submission
        if ($existing_submission) {
            // Delete the existing attachment
            $existing_file_path = $upload_dir . $existing_submission['attachment_name'];
            if (file_exists($existing_file_path) && !is_dir($existing_file_path)) {
                unlink($existing_file_path);
            }
            // Update the submission with the new attachment
            $data = [
                'assignment_id' => $assignment_id,
                'student_id' => $student_id,
                'submission_title' => $_POST['submission_title'],
                'attachment_name' => $new_file_name,
                'mark_given' => null
            ];
            $submissionModel->update($existing_submission['submission_id'], $data);
            $success = "Your assignment has been resubmitted successfully.";
            
        } else {
            // Create a new submission
            $data = [
                'assignment_id' => $_POST['assignment_id'],
                'student_id' => $student_id,
                'submission_title' => $_POST['submission_title'],
                'attachment_name' => $new_file_name,
                'mark_given' => null
            ];
            $submissionModel->create($data);
            $success = "Your assignment has been submitted successfully.";
        }

        move_uploaded_file($file['tmp_name'], $file_path);
    } else {
        $error = "Invalid file type. Only .docx and .xlsx files are allowed.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assignment Details</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <!-- Add custom font -->
    <link rel="stylesheet" href="../static/vendor/fontawesome/css/all.min.css">

    <style>
        body {
            font-family: sans-serif;
        }

        .due-date-alert {
            transition: all 0.3s ease;
        }

        .file-upload-area {
            border: 2px dashed #d1d5db;
            padding: 20px;
            transition: all 0.2s ease;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
            background-color: #f0f9ff;
        }

        .sidebar-link {
            transition: all 0.2s ease;
        }

        .sidebar-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .file-upload-area input[type="file"] {
            display: none;
        }

        .file-upload-area label {
            cursor: pointer;
        }
    </style>
</head>

<body class="bg-gray-100">
    <!-- Sidebar -->
    <div class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white shadow-xl">
        <?php include '../includes/student/sidebar.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="ml-64 min-h-screen p-6">
        <!-- Header -->
        <nav class="bg-white border-b sticky top-0 z-10 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">
                            <i class="fas fa-book-open mr-2 text-blue-600"></i>
                            <?php echo htmlspecialchars($assignment['title'] ?? ''); ?>
                        </h1>
                    </div>
                    <div>
                        <button onclick="window.location.href='/student/assignments.php'" class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Assignments
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Assignment Details -->
        <div class="max-w-5xl mx-auto px-6 py-8">
            <div class="bg-white rounded-xl shadow p-6 border border-gray-200">
                <div class="flex items-center border-b pb-4 mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center mr-3">
                        <i class="fas fa-clipboard-list text-blue-600"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">Assignment Details</h2>
                </div>

                <div class="">
                    <div class="md:col-span-2 p-4">
                        <h3 class="text-md font-medium text-gray-700 mb-2">Description</h3>
                        <div class="prose prose-blue max-w-none">
                            <p class="text-gray-600 whitespace-pre-line"><?php echo htmlspecialchars($assignment['description'] ?? ''); ?></p>
                        </div>
                    </div>

                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-md font-medium text-gray-700 mb-3">Assignment Information</h3>

                        <?php
                        if ($assignment) {
                            $due_date = strtotime($assignment['due_date']);
                            $current_date = time();
                            $days_left = round(($due_date - $current_date) / (60 * 60 * 24));

                            $alert_class = 'bg-green-100 text-green-800';
                            if ($days_left <= 3 && $days_left > 0) {
                                $alert_class = 'bg-yellow-100 text-yellow-800';
                            } else if ($days_left <= 0) {
                                $alert_class = 'bg-red-100 text-red-800';
                            }
                        ?>
                            <div class="due-date-alert <?php echo $alert_class; ?> px-3 py-2 rounded-md mb-3 flex items-center">
                                <i class="fas fa-calendar-alt mr-2"></i>
                                <span>
                                    Deadline: <strong><?php echo date('M d, Y', $due_date); ?></strong>
                                    <?php if ($days_left > 0): ?>
                                        (<?php echo $days_left; ?> days left)
                                    <?php else: ?>
                                        (Past due)
                                    <?php endif; ?>
                                </span>
                            </div>
                        <?php } else { ?>
                            <p class="text-red-600">Assignment not found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>

            <!-- Submission Form -->
            <div class="bg-white rounded-xl shadow p-6 mt-8 border border-gray-200">
                <div class="flex items-center border-b pb-4 mb-6">
                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center mr-3">
                        <i class="fas fa-paper-plane text-green-600"></i>
                    </div>
                    <h2 class="text-xl font-semibold text-gray-900">
                        <?php if ($existing_submission) {
                            $error = "You have already submitted for this assignment. But you can still re-submit";
                        ?>

                            Re-submit Your Work
                        <?php } else { ?>
                            Submit Your Work
                        <?php } ?>
                    </h2>
                </div>

                <?php if (isset($error)): ?>
                    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            <p><?php echo $error; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($success)): ?>
                    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6 rounded">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            <p><?php echo $success; ?></p>
                        </div>
                    </div>
                <?php endif; ?>

                <form action="/student/submission.php?assignment_id=<?php echo $assignment_id; ?>" method="POST" enctype="multipart/form-data" class="mt-4">
                    <input type="hidden" name="assignment_id" id="assignment_id" value="<?php echo $assignment_id; ?>" class="mt-1 block w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <div class="mb-6">
                        <label for="submission_title" class="block text-sm font-medium text-gray-700 mb-1">Submission Title</label>
                        <input type="text" name="submission_title" id="submission_title" placeholder="Enter a title for your submission" class="mt-1 block w-full rounded-md p-2 border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    </div>

                    <div class="mb-6">
                        <label for="attachment" class="block text-sm font-medium text-gray-700 mb-1">Attachment</label>
                        <div class="file-upload-area rounded-md p-4 text-center">
                            <div class="mb-2 text-gray-400">
                                <i class="fas fa-cloud-upload-alt text-3xl"></i>
                            </div>
                            <p class="text-sm text-gray-600 mb-2">Drag and drop your file here or click to browse</p>
                            <p class="text-xs text-gray-500">Supported formats: .docx, .xlsx</p>
                            <input type="file" name="attachment" id="attachment" accept=".docx, .xlsx" required>
                            <label for="attachment" class="mt-3 inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                                Browse Files
                            </label>
                            <div id="file-name" class="mt-2 text-sm text-gray-600 hidden">
                                <span class="font-medium"></span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6 flex justify-end">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <i class="fas fa-paper-plane mr-2"></i> Submit Assignment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // File upload preview
        document.getElementById('attachment').addEventListener('change', function(e) {
            const fileName = e.target.files[0].name;
            const fileNameDiv = document.getElementById('file-name');
            fileNameDiv.classList.remove('hidden');
            fileNameDiv.querySelector('span').textContent = fileName;
        });
    </script>
</body>

</html>