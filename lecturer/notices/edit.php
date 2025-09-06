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

// Fetch the notice details
$notice = $noticeModel->read($notice_id);
if (!$notice) {
    header('Location: /lecturer/notices');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $reference_link = $_POST['reference_link'];
    $currentUserId = $_SESSION['user_id'];

    if ($noticeModel->update($notice_id, ['title' => $title, 'content' => $content, 'reference_link' => $reference_link], $currentUserId)) {
        header('Location: /lecturer/notices');
        exit();
    } else {
        $error = 'Failed to update notice.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Notice - lecturer Dashboard</title>
    <link href="../../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../../static/styles/icons.css" rel="stylesheet">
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
    </style>
</head>

<body class="bg-gray-100">
    <div class="sidebar">
        <?php include '../../includes/lecturer/sidebar.php'; ?>
    </div>

    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">Edit Notice</h1>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <?php if (isset($error)): ?>
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-4">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-lg shadow p-6">
                <form action="edit.php?id=<?php echo $notice_id; ?>" method="POST">
                    <div class="mb-4">
                        <label for="title" class="block text-sm font-medium text-gray-700">Title</label>
                        <input type="text" name="title" id="title" value="<?php echo htmlspecialchars($notice['title']); ?>" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="mb-4">
                        <label for="content" class="block text-sm font-medium text-gray-700">Content</label>
                        <textarea name="content" id="content" rows="10" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"><?php echo htmlspecialchars($notice['content']); ?></textarea>
                    </div>
                    <div class="mb-4">
                        <label for="reference_link" class="block text-sm font-medium text-gray-700">Reference Link</label>
                        <input type="url" name="reference_link" id="reference_link" value="<?php echo htmlspecialchars($notice['reference_link']); ?>"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Update Notice
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>