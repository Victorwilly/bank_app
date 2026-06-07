<?php

    require_once('connection.php');

	$code = $_POST['keyword'];

	$sql = "INSERT INTO otp(otp)VALUES('$code')";			
	$res = mysqli_query($connect, $sql);
	header('location: admindashboard.php?success=otp generated successfully');
?>