<?php


$academic = [
    'average_gpa' => 3.42,
    'top_departments' => [
        'Computer Science' => 3.8,
        'Engineering' => 3.7,
        'Mathematics' => 3.6
    ],
    'faculty_count' => 120,
    'programs_offered' => 45
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Academic Report</title>
    <link href="../../static/vendor/tailwindcss/tailwind.min.css" rel="stylesheet">
</head>

<body class="bg-gray-100">
    <div class="flex">


        <div class="flex-1 p-10">
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Academic Report</h1>
            <div class="bg-white p-6 rounded-lg shadow space-y-4">
                <p>Average GPA: <strong><?php echo $academic['average_gpa']; ?></strong></p>
                <p>Faculty Count: <strong><?php echo $academic['faculty_count']; ?></strong></p>
                <p>Programs Offered: <strong><?php echo $academic['programs_offered']; ?></strong></p>
                <div>
                    <h2 class="font-semibold mb-2">Top Departments</h2>
                    <ul class="list-disc list-inside text-gray-700">
                        <?php foreach ($academic['top_departments'] as $dept => $gpa): ?>
                            <li><?php echo "$dept - GPA: $gpa"; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</body>

</html>