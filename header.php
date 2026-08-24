<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>University Enrollment System</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="assets/app.js" defer></script>
</head>
<body>

<header class="main-header">
    <h1>University Enrollment System</h1>
    <nav class="main-nav">
        <a href="index.php">Dashboard</a>
        <a href="students.php">Students</a>
        <a href="courses.php">Courses</a>
        <a href="enrollments.php">Enrollments</a>
    </nav>
</header>

<main class="container">
