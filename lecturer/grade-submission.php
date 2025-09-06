<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Submission.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $submission_id = $data['submission_id'];
    $mark_given = $data['mark_given'];

    // Validate mark_given: must be integer between 1 and 100
    if (!is_numeric($mark_given) || intval($mark_given) != $mark_given || $mark_given < 1 || $mark_given > 100) {
        echo json_encode(['success' => false, 'error' => 'Invalid grade']);
        exit();
    }

    $submissionModel = new Submission($pdo);
    $success = $submissionModel->updateGradeWithInput($submission_id, $mark_given);

    echo json_encode(['success' => $success]);
}

