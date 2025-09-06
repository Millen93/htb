<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Submission.php';
require '../vendor/autoload.php'; // Include PHPOffice PHP Spreadsheet

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Writer\Html;

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$lecturer_id = $_SESSION['user_id'];
$submission_id = isset($_GET['id']) ? $_GET['id'] : null;

if (!$submission_id) {
    header('Location: submissions.php');
    exit();
}

$submissionModel = new Submission($pdo);

// Fetch submission details with related information
$submission = $submissionModel->getSubmissionDetails($submission_id, $lecturer_id);

if (!$submission) {
    header('Location: submissions.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Submission - Lecturer Dashboard</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <style>
        body {
            display: flex;
            height: 100vh;
            overflow: hidden;
            font-family: Arial, Calibri, sans-serif;
        }

        .sidebar {
            flex-shrink: 0;
            background-color: #1a202c;
            color: white;
            width: 250px;
            box-shadow: 4px 0 10px rgba(0, 0, 0, 0.05);
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
            background-color: #f5f7fa;
        }

        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 10px 15px rgba(0, 0, 0, 0.07);
        }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35em 0.8em;
            font-size: 0.75rem;
            font-weight: 600;
            line-height: 1;
            border-radius: 9999px;
        }

        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn {
            transition: all 0.2s ease;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.5);
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-secondary {
            background-color: #f3f4f6;
            color: #374151;
        }

        .btn-secondary:hover {
            background-color: #e5e7eb;
        }

        .info-grid {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 0.5rem 1rem;
        }

        .info-grid dt {
            color: #6b7280;
            font-weight: 500;
        }

        .info-grid dd {
            font-weight: 500;
            color: #111827;
        }
    </style>
</head>

<body>
    <div class="sidebar">
        <?php include '../includes/lecturer/sidebar.php'; ?>
    </div>
    <div class="main-content">
        <nav class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Submission Details</h1>
                    <div class="flex space-x-3">
                        <a href="submissions.php" class="btn btn-secondary px-4 py-2 rounded-lg">
                            <span class="material-icons text-sm mr-1">arrow_back</span>
                            Back to Submissions
                        </a>

                    </div>
                </div>
            </div>
        </nav>

        <div class="max-w-7xl mx-auto px-6 py-8">
            <!-- Submission Overview -->
            <div class="card bg-white rounded-xl overflow-hidden mb-8">
                <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                    <h2 class="text-lg font-semibold text-blue-800">Overview</h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h3 class="text-gray-900 font-semibold mb-4 pb-2 border-b border-gray-100">Assignment Details</h3>
                            <div class="info-grid">
                                <dt>Course</dt>
                                <dd><?php echo htmlspecialchars($submission['course_code'] . ' - ' . $submission['course_name']); ?></dd>

                                <dt>Assignment</dt>
                                <dd><?php echo htmlspecialchars($submission['assignment_title']); ?></dd>

                                <dt>Due Date</dt>
                                <dd><?php echo date('M j, Y g:i A', strtotime($submission['due_date'])); ?></dd>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-gray-900 font-semibold mb-4 pb-2 border-b border-gray-100">Student Information</h3>
                            <div class="info-grid">
                                <dt>Name</dt>
                                <dd><?php echo htmlspecialchars($submission['student_name']); ?></dd>

                                <dt>Student Number</dt>
                                <dd><?php echo htmlspecialchars($submission['student_number']); ?></dd>

                                <dt>Email</dt>
                                <dd>
                                    <a href="mailto:<?php echo htmlspecialchars($submission['student_email']); ?>" class="text-blue-600 hover:underline">
                                        <?php echo htmlspecialchars($submission['student_email']); ?>
                                    </a>
                                </dd>

                                <dt>Submitted</dt>
                                <dd class="flex items-center">
                                    <span class="text-gray-800 mr-2">
                                        <?php echo date('M j, Y g:i A', strtotime($submission['submitted_at'])); ?>
                                    </span>
                                    <?php
                                    $submitted_date = strtotime($submission['submitted_at']);
                                    $due_date = strtotime($submission['due_date']);
                                    if ($submitted_date <= $due_date) {
                                        echo '<span class="badge badge-success">On Time</span>';
                                    } else {
                                        $hours_late = round(($submitted_date - $due_date) / 3600);
                                        echo '<span class="badge badge-danger">Late by ' . $hours_late . ' hours</span>';
                                    }
                                    ?>
                                </dd>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Submission Content -->
                <div class="lg:col-span-2">
                    <div class="card bg-white rounded-xl overflow-hidden mb-8">
                        <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                            <h2 class="text-lg font-semibold text-blue-800">Submission Content Preview</h2>
                        </div>
                        <div class="p-6">
                            <?php if ($submission['submission_title']): ?>
                                <div class="mb-6">
                                    <h3 class="font-semibold text-gray-800 mb-3">Submission Title</h3>
                                    <div class="prose max-w-none bg-gray-50 p-4 rounded-lg">
                                        <?php echo nl2br(htmlspecialchars($submission['submission_title'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <?php if ($submission['attachment_name']): ?>
                                <div class="mb-6">
                                    <h3 class="font-semibold text-gray-800 mb-3">Attached Files</h3>
                                    <div class="flex items-center p-4 border border-gray-200 rounded-lg bg-gray-50">
                                        <span class="material-icons text-blue-500 mr-3">description</span>
                                        <div class="flex-1">
                                            <div class="font-medium text-gray-900">
                                                <?php echo htmlspecialchars($submission['attachment_name']); ?>
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                <?php
                                                $file_path = '../attachment_uploads/' . $submission['attachment_name'];
                                                if (file_exists($file_path)) {
                                                    echo 'Size: ' . round(filesize($file_path) / 1024, 2) . ' KB';
                                                }
                                                ?>
                                            </div>
                                        </div>
                                        <a href="<?php echo htmlspecialchars('../attachment_uploads/' . $submission['attachment_name']); ?>" class="btn btn-primary rounded-lg py-2 px-4 ml-3" target="_blank">
                                            <span class="material-icons text-sm mr-1">download</span>
                                            Download
                                        </a>
                                    </div>
                                </div>

                                <?php if (pathinfo('../attachment_uploads/' . $submission['attachment_name'], PATHINFO_EXTENSION) === 'xlsx'): ?>
                                    <div class="mt-8">
                                        <h3 class="font-semibold text-gray-800 mb-3">Document Preview</h3>
                                        <div class="overflow-x-auto bg-white p-4 border border-gray-200 rounded-lg">
                                            <?php
                                            $spreadsheet = IOFactory::load('../attachment_uploads/' . $submission['attachment_name']);
                                            $writer = new Html($spreadsheet);
                                            $writer->writeAllSheets();
                                            echo $writer->generateHTMLAll();
                                            ?>
                                        </div>
                                    </div>
                                <?php elseif (pathinfo('../attachment_uploads/' . $submission['attachment_name'], PATHINFO_EXTENSION) === 'docx'): ?>
                                    <div class="mt-8">
                                        <h3 class="font-semibold text-gray-800 mb-3">Word Document Preview</h3>
                                        <div class="bg-white p-4 border border-gray-200 rounded-lg">
                                            <?php
                                            $phpWord = \PhpOffice\PhpWord\IOFactory::load('../attachment_uploads/' . $submission['attachment_name']);
                                            $htmlWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'HTML');
                                            $htmlWriter->save('php://output');
                                            ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="flex items-center justify-center h-32 bg-gray-50 rounded-lg border border-dashed border-gray-300">
                                    <p class="text-gray-500">No attachments submitted</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Grade Information Sidebar -->
                <div class="lg:col-span-1">
                    <div class="card bg-white rounded-xl overflow-hidden mb-8 sticky top-8">
                        <div class="bg-blue-50 px-6 py-4 border-b border-blue-100">
                            <h2 class="text-lg font-semibold text-blue-800">Grading</h2>
                        </div>
                        <div class="p-6">
                            <?php if ($submission['mark_given']): ?>
                                <div class="text-center mb-6">
                                    <div class="font-medium text-gray-500 mb-2">Current Grade</div>
                                    <div class="flex items-center justify-center">
                                        <div class="text-4xl font-bold text-blue-600">
                                            <?php echo $submission['mark_given']; ?>
                                        </div>
                                        <div class="text-gray-400 ml-1">/ 100</div>
                                    </div>
                                    <?php if (isset($submission['graded_at']) && !empty($submission['graded_at'])): ?>
                                        <div class="mt-2 text-sm text-gray-500">
                                            Graded on <?php echo date('M j, Y', strtotime($submission['graded_at'])); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center mb-6 py-4">
                                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gray-100 mb-3">
                                        <span class="material-icons text-gray-400 text-2xl">pending</span>
                                    </div>
                                    <div class="text-gray-500 font-medium">
                                        Not yet graded
                                    </div>
                                </div>
                            <?php endif; ?>

                            <button onclick="gradeSubmission(<?php echo $submission_id; ?>)" class="btn btn-primary w-full py-3 rounded-lg text-center font-medium mb-4">
                                <span class="material-icons text-sm mr-1">edit</span>
                                <?php echo $submission['mark_given'] ? 'Update Grade' : 'Grade Submission'; ?>
                            </button>

                            <div class="mt-6 border-t border-gray-100 pt-6">
                                <h3 class="font-semibold text-gray-800 mb-4">Actions</h3>
                                <a href="mailto:<?php echo htmlspecialchars($submission['student_email']); ?>" class="btn btn-secondary w-full py-2 rounded-lg text-center font-medium mb-3 flex items-center justify-center">
                                    <span class="material-icons text-sm mr-1">email</span>
                                    Email Student
                                </a>
                                <!-- Commented out Plagiarism Check as in the original code -->
                                <!--
                                <button class="btn btn-secondary w-full py-2 rounded-lg text-center font-medium text-gray-700" onclick="runPlagiarismCheck()">
                                    <span class="material-icons text-sm mr-1">search</span>
                                    Run Similarity Check
                                </button>
                                <div id="similarity-results" class="mt-4"></div>
                                -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function gradeSubmission(submissionId) {
            const markGiven = prompt("Enter the grade for this submission (whole number 1-100):");
            if (markGiven !== null) {
                const grade = Number(markGiven);
                if (
                    !Number.isInteger(grade) ||
                    grade < 1 ||
                    grade > 100
                ) {
                    alert("Please enter a whole number between 1 and 100.");
                    return;
                }
                fetch('grade-submission.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            submission_id: submissionId,
                            mark_given: grade
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('Grade updated successfully');
                            location.reload();
                        } else {
                            alert('Failed to update grade');
                        }
                    });
            }
        }
    </script>
</body>

</html>
