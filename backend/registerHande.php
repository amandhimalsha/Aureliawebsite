<?php
include 'dbConnect.php';

session_start();

if (isset($_POST["btnSubmit"])) {
	$name = $_POST["txtName"];
	$address = $_POST["txtAddress"];
	$contact = $_POST["txtContact"];
	$email = $_POST["txtEmail"];
	$password = $_POST["txtPassword"];
	$status = "Active";
	$role = "user";
	date_default_timezone_set("Asia/Colombo");
	$createdAt = date("Y-m-d h:i:sa");
	
	$sql = "INSERT INTO `user` (`email`, `password`, `name`, `address`, `contact`, `status`, `createdAt`, `role`) VALUES ('$email', '$password', '$name', '$address', '$contact', '$status', '$createdAt', '$role');";
	
	$result = mysqli_query($conn, $sql);
	echo "<script>console. log('result: " . $result."' );</script>";

	if ($result == true) {
		echo "<script>console. log('success....' );</script>";
		header("Location: http://localhost:8080/Aurelia/login.php");
	} else {
		echo "<script>console. log('failed...' );</script>";
		header("Location: http://localhost:8080/Aurelia/error-page.html");
	}
	
	
	
}



?>