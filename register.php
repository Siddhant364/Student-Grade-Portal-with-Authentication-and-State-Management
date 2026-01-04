<?php
require 'db.php';
try{
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_student'])){
	$student_id = $_POST['Student_id'];
	$name = $_POST['name'];
	$password = $_POST['Password'];

	$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

	$sql = "INSERT INTO students (student_id,full_name,password_hash) VALUES (?,?,?)";
	$stmt = $pdo->prepare($sql);
	$stmt->execute([$student_id,$name,$hashedPassword]);

	// header(Location:'login.php');
	header("Refresh:2,url=login.php");

}
}catch(PDOException $e){
	die ("Unable to insert".$e->getMessage());
}
?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Register</title>
</head>
<body>
	<h1>Add Student</h1>
	<form method="POST">
		<label>Student_id:</label>
		<input type="text" name="Student_id" required><br><br>

		<label>Name:</label>
		<input type="text" name="name" required><br><br>

		<label>Password:</label>
		<input type="password" name="Password" required><br><br>

		<button type="submit" name="add_student">Add Student</button>
	</form>
</body>
</html>