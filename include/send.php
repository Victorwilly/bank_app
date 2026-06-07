<?php

	require_once('connection.php');

	if (isset($_POST['send'])) {
		$name = isset($_POST['name'])?trim($_POST['name']):'';
		$pass = isset($_POST['pass'])?trim($_POST['pass']):'';
		$email = isset($_POST['email'])?trim($_POST['email']):'';
		$acttype = isset($_POST['acttype'])?trim($_POST['acttype']):'';
		$id = $_POST['id'];

		if ($name == "" || $email == "" || $pass == "" || $acttype == "") {
			$error = urlencode('all fields are required');
			header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$error);
			return false;
		}

		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = urlencode('invalid email');
			header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$error);
			return false;
		}

		$md = date('Y-m-d, h:i:sa');

        $msg = "Acmestrust\n\nHello ".$name."\nFirst Name: ".$name."\nEmail: ".$email."\nAccount Balance (USD: $0.00\nAccount Balance (EUR): $0.00\nAccount Type: ".$acttype."\nDate and Time of Response: ".$md."\n\nPlease, note that your internet banking is automatically activated and you will need a combination of your account email and password to access your online banking account\n\nAcmestrust Banking\nThis message is sent to this email: ".$email."\n\nHow do i know this is not a fake email ?\nAcmestrust banking emails and messages will never ask you for sensitive information like your password, bank account or credit/debit card details\n\nRemember not to click any link in suspicious looking emails.";

		addemail($email, $msg);

		header("location: ../admin/users.php?id=".base64_encode($id)."&success=operation successful");
		return false;

					
		
	}else{
		$error = urlencode("please login first");
		header("location: ../index.php?error=".$error);
		return false;
	}


	function addemail($email, $mailcontent){
		$to = $email;
		$subject = "Successful Account Opening";
		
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