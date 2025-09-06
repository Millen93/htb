<?php
require '../includes/auth.php';
require '../config/db.php';
require '../models/Message.php';

if (!isAuthenticated() || $_SESSION['user_role'] !== 'student') {
    header('Location: /login.php');
    exit();
}

$chat_users = $_GET['chat_users'];

if (!isset($chat_users[0]) || !isset($chat_users[1])) {
    header('Location: /student/chats.php');
    exit();
}

$chat_sender_id = (int)$chat_users[0];
$chat_receiver_id = (int)$chat_users[1];
$messageModel = new Message($pdo);
$messages = $messageModel->getMessagesBetweenUsers($chat_sender_id, $chat_receiver_id);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $content = $_POST['content'];
    $messageModel->create([
        'sender_id' => $_SESSION['user_id'],
        'receiver_id' => $chat_receiver_id,
        'content' => $content
    ]);
    header("Refresh:0");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat - Admin Dashboard</title>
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

        .chat-bubble {
            max-width: 70%;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .chat-bubble.sent {
            background-color: #e2f7e2;
            align-self: flex-end;
        }

        .chat-bubble.received {
            background-color: #f1f1f1;
            align-self: flex-start;
        }
    </style>
</head>

<body class="bg-gray-100">
    <div class="sidebar">
        <!-- Include Admin Sidebar -->
        <?php include '../includes/student/sidebar.php'; ?>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <nav class="bg-white shadow-sm">
            <div class="mx-6 py-4">
                <div class="flex items-center justify-between">
                    <h1 class="text-2xl font-semibold text-gray-800">Chat</h1>
                    <button onclick="window.location.href='/student/chats.php'"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center">
                        <span class="material-icons mr-2">arrow_back</span>
                        Back to Chats
                    </button>
                </div>
            </div>
        </nav>

        <div class="p-6">
            <!-- Chat Messages -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <div class="flex flex-col space-y-4">
                    <?php foreach ($messages as $message): ?>
                        <div class="chat-bubble <?php echo $message['sender_id'] == $chat_sender_id ? 'sent' : 'received'; ?>">
                            <div class="text-sm text-gray-500 mb-1">
                                <?php echo htmlspecialchars($message['sender_name']); ?>
                                <span class="text-xs text-gray-400 ml-2"><?php echo date('M d, Y H:i', strtotime($message['sent_at'])); ?></span>
                            </div>
                            <div class="text-gray-800">
                                <?php echo htmlspecialchars($message['content']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Send Message Form -->
            <div class="bg-white rounded-lg shadow p-6">
                <form method="POST" action="">
                    <div class="flex items-center space-x-4">
                        <input type="text" name="content" placeholder="Type your message..."
                            class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                            Send
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>