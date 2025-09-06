<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Message.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$messageModel = new Message($pdo);
$chats = $messageModel->getChatsByUserId($_SESSION['user_id']);
$usersWithoutChat = $messageModel->getUsersWithoutChat($_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chats</title>
    <link href="../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <link href="../static/styles/icons.css" rel="stylesheet">
    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .chat-preview {
            transition: all 0.2s ease;
            animation: fadeIn 0.3s ease-out forwards;
        }

        .chat-preview:hover {
            background-color: #f4f4f5;
            transform: translateX(5px);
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
        <nav class="bg-white border-b sticky top-0 z-10 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-bold text-gray-900">Chats</h1>
                    <div class="flex items-center space-x-4">
                        <select id="new-chat-user" class="px-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">Select User</option>
                            <?php foreach ($usersWithoutChat as $user): ?>
                                <option value="<?php echo $user['user_id']; ?>"><?php echo htmlspecialchars($user['username']); ?></option>
                            <?php endforeach; ?>
                        </select>
                        <button onclick="startNewChat()"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200">
                            New Chat
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Chats Container -->
        <div class="p-6">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <div class="divide-y divide-gray-200">
                    <?php foreach ($chats as $chat): ?>
                        <div class="chat-preview cursor-pointer hover:bg-gray-50 transition-colors duration-200 p-4"
                            onclick="window.location.href='/student/chat.php?chat_users[0]=<?php echo $_SESSION['user_id'] ?>&chat_users[1]=<?php echo $chat['chat_user_id']; ?>'">
                            <div class="flex items-center justify-between">
                                <div class="flex-1 min-w-0">
                                    <p class="text-lg font-semibold text-gray-900 truncate">
                                        <?php echo htmlspecialchars($chat['username']); ?>
                                    </p>
                                    <p class="text-sm text-gray-500 truncate">
                                        <?php echo htmlspecialchars(end($chat['messages'])['content']); ?>
                                    </p>
                                </div>
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        function startNewChat() {
            const userId = document.getElementById('new-chat-user').value;
            if (userId) {
                window.location.href = `/student/chat.php?chat_users[0]=${<?php echo $_SESSION['user_id'] ?>}&chat_users[1]=${userId}`;
            }
        }
    </script>
</body>

</html>