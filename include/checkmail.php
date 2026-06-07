<?php

	require_once('connection.php');
	
	if (isset($_POST['submit'])) {
		$email = isset($_POST['email'])?trim($_POST['email']):'';

		if($email == "") {
			$error = urlencode("all fields are required");
			header('location ../admin/adminlogin.php?error='.$error);
			return false;
		}
		$sql = "SELECT * FROM admin WHERE email = '$email'";
		$result = mysqli_query($connect, $sql);

		if(mysqli_num_rows($result) > 0) {
			$success = "Enter your new password";
			header("location: ../admin/new_pass.php?success=".$success.'&email='.$email);
			return false;
		}else{
			$failed = "Email does not exist";
			header("location: ../admin/adminlogin.php?failed=".$failed);
			return false;
		}
		
	}

?>