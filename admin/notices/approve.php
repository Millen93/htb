<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../models/Notice.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit();
}

$noticeModel = new Notice($pdo);

// Get the notice ID from the query string
$notice_id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$notice_id) {
    header('Location: /admin/notices');
    exit();
}

// Fetch the notice details
$notice = $noticeModel->read($notice_id);
if (!$notice) {
    header('Location: /admin/notices');
    exit();
}

// Handle form submission
if ($noticeModel->approveNotice($notice_id)) {

    echo "<h1>Notice approved successfully. <a href='/admin/notices'>Back</a></h1>";
    exit();

} else {

    die("Failed to approve notice");

}
