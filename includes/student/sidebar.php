<?php
// sidebar.php
$current_url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<div class="bg-gray-900 text-white w-64 min-h-screen flex-shrink-0">
    <div class="p-4">
        <div class="flex items-center justify-center mb-8">

            <span class="ml-2 text-lg font-semibold">Student Portal</span>
        </div>

        <nav>
            <ul class="space-y-2">
                <li>
                    <a href="/student/home.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/home.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">dashboard</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/student/mycourses.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/mycourses.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">school</span>
                        My Courses
                    </a>
                </li>
                <li>
                    <a href="/student/assignments.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/assignments.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">assignment</span>
                        Assignments
                    </a>
                </li>
                <li>
                    <a href="/student/grades.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/grades.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">grade</span>
                        Grades
                    </a>
                </li>
                <li>
                    <a href="/student/chats.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/chats.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">message</span>
                        Chats
                    </a>
                </li>
                <li>
                    <a href="/student/notices.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/notices.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">notifications</span>
                        Notice Board
                    </a>
                </li>

            </ul>
        </nav>
    </div>

    <div class="p-4 border-t border-gray-700 mt-auto">
        <a href="/student/profile.php"
            class="flex items-center p-2 rounded-lg <?php echo $current_url === '/student/profile.php' ? 'bg-blue-600' : 'hover:bg-gray-700'; ?>">
            <span class="material-icons mr-2">person</span>
            Profile
        </a>
        <a href="/logout.php" class="flex items-center p-2 rounded-lg hover:bg-gray-700">
            <span class="material-icons mr-2">logout</span>
            Logout
        </a>

    </div>
</div>