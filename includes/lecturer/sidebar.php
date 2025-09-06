<?php
// lecturer-sidebar.php
$current_url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<div class="bg-gray-900 text-white w-64 min-h-screen flex-shrink-0">
    <div class="p-4">
        <div class="flex items-center justify-center mb-8">

            <span class="ml-2 text-lg font-semibold">Lecturer Portal</span>
        </div>

        <nav>
            <ul class="space-y-2">
                <li>
                    <a href="/lecturer/index.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/index.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">dashboard</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/lecturer/mycourses.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/mycourses.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">school</span>
                        My Courses
                    </a>
                </li>
                <li>
                    <a href="/lecturer/mystudents.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/mystudents.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">person</span>
                        My Students
                    </a>
                </li>
                <li>
                    <a href="/lecturer/assignments.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/assignments.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">assignment</span>
                        Assignments
                    </a>
                </li>
                <li>
                    <a href="/lecturer/submissions.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/submissions.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">fact_check</span>
                        Submissions
                    </a>
                </li>
                <li>
                    <a href="/lecturer/notices/index.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/notices/index.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">campaign</span>
                        Notice Board
                    </a>
                </li>

                <li>
                    <a href="/lecturer/chats.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/chats.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">message</span>
                        Chats
                    </a>
                </li>


            </ul>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-700 mt-auto">
        <a href="/lecturer/profile.php"
            class="flex items-center p-2 rounded-lg <?php echo $current_url === '/lecturer/profile.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
            <span class="material-icons mr-2">person</span>
            Profile
        </a>
        <a href="/logout.php" class="flex items-center p-2 rounded-lg hover:bg-gray-700">
            <span class="material-icons mr-2">logout</span>
            Logout
        </a>
    </div>
</div>