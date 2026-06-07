<?php	

	require_once('connection.php');
	if (isset($_POST['submit'])) {
		$password = isset($_POST['password'])?trim($_POST['password']):'';
		$con_password = isset($_POST['conpassword'])?trim($_POST['conpassword']):'';
		$email = isset($_POST['email'])?trim($_POST['email']):'';


		if($password == "") {
			$error = urlencode("Please enter your password");
			header('location: ../passwordreset?email='.base64_decode($email).'&error='.$error);
			return false;
		}
		if($password != $con_password) {
			$error = urlencode("password mixmatch");
			header('location: ../passwordreset?email='.base64_decode($email).'&error='.$error);
			return false;
		}

		$password = mysqli_real_escape_string($connect, $password);

		$new_pass = md5($password);
		
		//update the password
		$sql = "UPDATE `users` SET `rawpass` = '$password',`password` = '$new_pass' WHERE `email` = '$email'";
		$result = mysqli_query($connect, $sql);
		
		if($result) {
			regemail($email);
			$success = "password changed";
			header("location: ../login?success=".$success);
			return false;
					
		}else{
			$error = urlencode("error updating password");
			header('location: ../passwordreset?email='.base64_decode($email).'&error='.$error);
			return false;
		}
	}

	function regemail($email){
		$to = $email;
		$subject = "Password Reset";
		
		$mailcontent = "Acmestrust\n\nGood day... \nYour password has changed and details updated... Please kindly log into your account using the changed password.\n\nTeam Acmestrust";
		
		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
		
		$headers .= 'From: Acmestrust <support@acmestrust.com>' . "\r\n";
		
		$sent = mail($to,$subject,$mailcontent,$headers);
		if($sent){
			return false;
		}else{
			return false;
		}
	}

?>