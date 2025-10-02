<?php
session_start();
// Replace with your actual username and student ID
$correct_username = 'SahilDalal';
$correct_password = '103539251';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    if ($username === $correct_username && $password === $correct_password) {
        $_SESSION['user'] = $username;
        header('Location: welcome.php');
        exit();
    } else {
        header('Location: login.php?error=1');
        exit();
    }
} else {
    header('Location: login.php');
    exit();
}
