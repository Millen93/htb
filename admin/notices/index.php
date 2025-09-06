<?php
require '../../includes/auth.php';
require '../../config/db.php';
require '../../models/Notice.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'admin') {
    header('Location: /login.php');
    exit();
}

$noticeModel = new Notice($pdo);

$filters = [
    'search' => $_GET['search'] ?? '',
    'author' => $_GET['author'] ?? '',
    'approved' => $_GET['approved'] ?? ''
];

$notices = $noticeModel->getAllNotices(true, $filters);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notice Board - Admin Dashboard</title>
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

        .notification {
            position: fixed;
            top: 1rem;
            right: 1rem;
            background-color: #38a169;
            color: white;
            padding: 1rem;
            border-radius: 0.375rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            display: none;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="sidebar">
        <!-- Include Admin Sidebar -->
        <?php include '../../includes/admin/sidebar.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">Notice Board</h1>
                    <button onclick="window.location.href='/admin/notices/create.php'"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                        <span class="material-icons mr-2">add</span>
                        Create Notice
                    </button>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <!-- Notification -->
            <div id="notification" class="notification">
                Notice created successfully
            </div>
            <!-- Search and Filters -->
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="p-4">
                    <form class="space-y-4" method="GET">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Search</label>
                                <input type="text" name="search" placeholder="Search notices..."
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    value="<?php echo htmlspecialchars($filters['search']); ?>">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Author</label>
                                <select name="author" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">All Authors</option>
                                    <?php foreach ($noticeModel->getAllAuthors() as $author): ?>
                                        <option value="<?php echo htmlspecialchars($author['user_id']); ?>"
                                            <?php echo $filters['author'] == $author['user_id'] ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($author['username']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700">Approval Status</label>
                                <select name="approved" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">All Notices</option>
                                    <option value="1" <?php echo $filters['approved'] === '1' ? 'selected' : ''; ?>>Approved</option>
                                    <option value="0" <?php echo $filters['approved'] === '0' ? 'selected' : ''; ?>>Unapproved</option>
                                </select>
                            </div>
                        </div>
                        <div class="flex justify-end">
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                                Apply Filters
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Notices Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <?php foreach ($notices as $notice): ?>
                    <div class="bg-white rounded-lg shadow-sm hover:shadow-md transition-shadow duration-200">
                        <div class="p-6">
                            <div class="flex justify-between items-start">
                                <h2 class="text-xl font-semibold text-gray-800 mb-2">
                                    <?php echo htmlspecialchars($notice['title']); ?>
                                </h2>
                                <div class="flex space-x-2">
                                    <?php if ($notice['approved']): ?>
                                        <button onclick=""
                                            class="text-gray-600 hover:text-indigo-600">
                                            <span class="material-icons text-sm">edit</span>
                                        </button>
                                        <button onclick="deleteNotice(<?php echo $notice['notice_id']; ?>)"
                                            class="text-gray-600 hover:text-red-600">
                                            <span class="material-icons text-sm">delete</span>
                                        </button>
                                    <?php endif; ?>
                                    <?php if (!$notice['approved']): ?>
                                        <button onclick="window.location.href='/admin/notices/approve.php?id=<?php echo $notice['notice_id']; ?>'"
                                            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                                            Approve
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <p class="text-gray-600 mb-4 line-clamp-3">
                                <?php echo htmlspecialchars($notice['content']); ?>
                            </p>
                            <?php if (!empty($notice['reference_link'])): ?>
                                <a href="<?php echo htmlspecialchars($notice['reference_link']); ?>" target="_blank" class="text-indigo-600 hover:underline">
                                    Reference Link
                                </a>
                            <?php endif; ?>
                            <div class="flex items-center justify-between text-sm text-gray-500">
                                <div class="flex items-center">
                                    <span class="material-icons text-sm mr-1">person</span>
                                    <?php echo htmlspecialchars($notice['author_name']); ?>
                                </div>
                                <div class="flex items-center">
                                    <span class="material-icons text-sm mr-1">schedule</span>
                                    <?php echo date('M d, Y', strtotime($notice['created_at'])); ?>
                                </div>
                            </div>

                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <script>
        function deleteNotice(noticeId) {
           
                // Handle notice deletion
            window.location.href = `#`;
            
        }
        // Show notification if created=true is in the URL
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('created') && urlParams.get('created') === 'true') {
            const notification = document.getElementById('notification');
            notification.style.display = 'block';
            setTimeout(() => {
                notification.style.display = 'none';
            }, 5000); // Hide after 10 seconds
        }
    </script>
</body>

</html>