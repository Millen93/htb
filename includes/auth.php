<?php
session_start();

function isAuthenticated()
{
    return isset($_SESSION['username']) &&
        !empty($_SESSION['username']) &&
        isset($_SESSION['user_role']) &&
        !empty($_SESSION['user_role']);
}

function redirectToDashboard()
{
    if (isAuthenticated()) {
        $role = $_SESSION['user_role'] ?? null;
        $locations = [
            'admin' => '/admin/index.php',
            'lecturer' => '/lecturer/index.php',
            'student' => '/student/home.php'
        ];
        $location = $locations[$role] ?? '/student/home.php';
        header('Location: ' . $location);
        exit();
    } else {
        header('Location: /login.php');
        exit();
    }
}
?>