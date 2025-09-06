<?php

$financial = [
    'revenue' => 12000000,
    'expenses' => 8500000,
    'net_income' => 3500000,
    'monthly' => [
        'Jan' => 1000000,
        'Feb' => 1050000,
        'Mar' => 1100000,
        'Apr' => 1250000
    ]
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Financial Report</title>
    <link href="../../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
    <script src="../../static/vendor/chartjs/chart.js"></script>
</head>

<body class="bg-gray-100">
    <div class="flex">


        <div class="flex-1 p-10">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Financial Report</h1>
            <div class="bg-white p-6 rounded-lg shadow space-y-4">
                <p>Total Revenue: <strong>$<?php echo number_format($financial['revenue']); ?></strong></p>
                <p>Total Expenses: <strong>$<?php echo number_format($financial['expenses']); ?></strong></p>
                <p>Net Income: <strong>$<?php echo number_format($financial['net_income']); ?></strong></p>
                <canvas id="financeChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <script>
        const ctx = document.getElementById('financeChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode(array_keys($financial['monthly'])); ?>,
                datasets: [{
                    label: 'Monthly Revenue',
                    data: <?php echo json_encode(array_values($financial['monthly'])); ?>,
                    backgroundColor: 'rgba(34,197,94,0.6)',
                    borderColor: 'rgba(34,197,94,1)',
                    borderWidth: 1
                }]
            }
        });
    </script>
</body>

</html>