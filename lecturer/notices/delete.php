<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../models/Notice.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'lecturer') {
    header('Location: /login.php');
    exit();
}

$noticeModel = new Notice($pdo);

// Get the notice ID from the query string
$notice_id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$notice_id) {
    header('Location: /lecturer/notices');
    exit();
}

// Get the current user's ID
$currentUserId = $_SESSION['user_id'];

// Delete the notice
if ($noticeModel->delete($notice_id, $currentUserId)) {
    header('Location: /lecturer/notices');
    exit();
} else {
    $error = 'Failed to delete notice.';
}
