<?php
	include 'dbConnect.php';

	session_start();
	echo "<script>console. log('Loging out...' );</script>";

	$_SESSION['email'] = '';
	$_SESSION['userId'] = '';

	session_destroy();

	header("Location: http://localhost:8080/Aurelia/login.php");

?>