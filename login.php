<?php
require 'db.php';
try{
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['login'])){
	$student_id = $_POST['Student_id'];
	$password = $_POST['Password'];
	$sql = "SELECT * FROM students WHERE student_id=?";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$student_id]);

	$student = $stmt->fetch();

	if ($student) {

            $hashedPassword = $student['password_hash'];
            if (password_verify($password, $hashedPassword)) {
            	session_start();
                $_SESSION['logged_in'] = true;
                $_SESSION['student_id'] = $student['student_id'];  
                header("Location: dashboard.php");
                exit();
            } else {
                echo "Invalid password!";
            }
        } else {
            echo "Invalid Student Id!";
        }
    }
} catch(PDOException $e) {
    die("Unable to connect: " . $e->getMessage());
}

?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
</head>
<body>
	<h1>Login Student</h1>
	<form method="POST">
		<label>Student_id:</label>
		<input type="text" name="Student_id" required><br><br>

		<!-- <label>Name:</label>
		<input type="text" name="name" required><br><br> -->

		<label>Password:</label>
		<input type="password" name="Password" required><br><br>

		<button type="submit" name="login">Login</button>
	</form>
</body>
</html>