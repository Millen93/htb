<?php


// Dummy data
$enrollment = [
    'total_students' => 12500,
    'new_enrollments' => 2300,
    'graduation_rate' => 94.2,
    'retention_rate' => 88.5,
    'monthly_trend' => [
        ['month' => 'Jan', 'count' => 10000],
        ['month' => 'Feb', 'count' => 10300],
        ['month' => 'Mar', 'count' => 10800],
        ['month' => 'Apr', 'count' => 11300],
        ['month' => 'May', 'count' => 12000]
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Enrollment Report</title>
    <link href="../../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <script src="../../static/vendor/chartjs/chart.js"></script>
</head>

<body class="bg-gray-100">
    <div class="flex">


        <div class="flex-1 p-10">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Enrollment Report</h1>
            <div class="bg-white p-6 rounded-lg shadow">
                <p class="mb-4 text-gray-700">Total Students: <strong><?php echo number_format($enrollment['total_students']); ?></strong></p>
                <p class="mb-4 text-gray-700">New Enrollments: <strong><?php echo number_format($enrollment['new_enrollments']); ?></strong></p>
                <p class="mb-4 text-gray-700">Graduation Rate: <strong><?php echo $enrollment['graduation_rate']; ?>%</strong></p>
                <p class="mb-4 text-gray-700">Retention Rate: <strong><?php echo $enrollment['retention_rate']; ?>%</strong></p>
                <canvas id="enrollmentChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('enrollmentChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode(array_column($enrollment['monthly_trend'], 'month')); ?>,
                datasets: [{
                    label: 'Monthly Enrollment',
                    data: <?php echo json_encode(array_column($enrollment['monthly_trend'], 'count')); ?>,
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.2)',
                    fill: true,
                    tension: 0.3
                }]
            }
        });
    </script>
</body>

</html>