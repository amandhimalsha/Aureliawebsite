<?php
include 'dbConnect.php';

session_start();

if (isset($_POST["btnSubmit"])) {
	$email = $_POST["txtEmail"];
	$password = $_POST["txtPassword"];
	echo "<script>console. log('email: " . $email. "' );</script>";
	echo "<script>console. log('password: " . $password. "' );</script>";
	
	$sql = "SELECT id, email, password, role FROM user WHERE email = '$email' AND password = '$password'";
	
	$result = mysqli_query($conn, $sql);

	if (mysqli_num_rows($result) > 0) {
		$_SESSION['email'] = $email;
		$role = '';
		while($row = mysqli_fetch_assoc($result)) {
			$_SESSION['userId'] = $row['id'];
			$_SESSION['role'] = $row['role'];
			$role = $row['role'];
		}
		echo "<script>console. log('role: " . $role. "' );</script>";
		if ($role == 'admin') {
			header("Location: http://localhost:8080/Aurelia/admin.php");
		} else {
			header("Location: http://localhost:8080/Aurelia/");
		}
	} else {
		header("Location: http://localhost:8080/Aurelia/login.php");
	}
}



?>