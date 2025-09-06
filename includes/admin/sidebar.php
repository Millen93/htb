<?php
// sidebar.php
$current_url = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<div class="bg-gray-900 text-white w-60 min-h-screen flex-shrink-0">
    <div class="p-4">
        <div class="flex items-center mb-8 justify-center">

            <span class="ml-2 text-lg font-semibold">Admin Panel</span>
        </div>

        <nav class="border-t border-gray-700 mt-auto pt-4">
            <ul class="space-y-2">
                <li>
                    <a href="/admin/index.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/index.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">dashboard</span>
                        Dashboard
                    </a>
                </li>
                <li>
                    <a href="/admin/users.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/users.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">people</span>
                        Users
                    </a>
                </li>
                <li>
                    <a href="/admin/courses.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/courses.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">school</span>
                        Courses
                    </a>
                </li>
                <li>
                    <a href="/admin/enrollments.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/enrollments.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">how_to_reg</span>
                        Enrollments
                    </a>
                </li>
                <li>
                    <a href="/admin/notices/index.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/notices/index.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">campaign</span>
                        Notice Board
                    </a>
                </li>
                <li>
                    <a href="/admin/reports.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/reports.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
                        <span class="material-icons mr-2">analytics</span>
                        Reports
                    </a>
                </li>
                <li>
                    <a href="/admin/chats.php"
                        class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/chats.php' ? 'bg-indigo-600' : 'hover:bg-gray-700'; ?>">
                        <span class="material-icons mr-2">message</span>
                        Chats
                    </a>
                </li>




            </ul>
        </nav>
    </div>



    <div class="p-4 border-t border-gray-700 mt-auto">

        <a href="/admin/profile.php" class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/profile.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
            <span class="material-icons mr-2">person</span>
            Profile
        </a>

        <a href="/admin/settings.php"
            class="flex items-center p-2 rounded-lg <?php echo $current_url === '/admin/settings.php' ? 'bg-indigo-600' : 'hover:bg-gray-800'; ?>">
            <span class="material-icons mr-2">settings</span>
            Settings
        </a>

        <a href="/logout.php" class="flex items-center p-2 rounded-lg hover:bg-gray-800">
            <span class="material-icons mr-2">logout</span>
            Logout
        </a>
    </div>
</div>