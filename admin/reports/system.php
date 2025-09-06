<?php

$system = [
    'uptime' => '96.98%',
    'active_users' => 875,
    'downtime_this_month' => '23 mins',
    'errors_logged' => 12
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>System Report</title>
    <link href="../../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="flex">


        <div class="flex-1 p-10">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">System Report</h1>
            <div class="bg-white p-6 rounded-lg shadow space-y-4">
                <p>System Uptime: <strong><?php echo $system['uptime']; ?></strong></p>
                <p>Active Users: <strong><?php echo $system['active_users']; ?></strong></p>
                <p>Downtime This Month: <strong><?php echo $system['downtime_this_month']; ?></strong></p>
                <p>Errors Logged: <strong><?php echo $system['errors_logged']; ?></strong></p>
            </div>
        </div>
    </div>
</body>

</html>