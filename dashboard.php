<?php

session_start();

$theme = $_COOKIE['theme'] ?? 'light';

if ($theme === 'dark') {
    $bgColor = "#000";
    $textColor = "#fff";
} else {
    $bgColor = "#fff";
    $textColor = "#000";
}

$isUserLoggedIn = $_SESSION['logged_in'] ?? false;
$student_id = $_SESSION['student_id'] ?? '';

if (isset($_POST['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!$isUserLoggedIn) {
    $message = "Please login first!";
    header('Refresh:2, url=login.php');
} else {
    $message = "Welcome " . $student_id;
}

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
</head>

<body style="background-color: <?= $bgColor ?>; color: <?= $textColor ?>;">

<h1><?= $message ?></h1>

<form method="POST">
    <button type="submit" name="logout">Logout</button>
</form>

<br>

<a href="preference.php">Change Theme</a>

</body>
</html>
