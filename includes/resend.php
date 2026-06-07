<?php
    session_start();
    $email = $_SESSION['email'];

    $otp = "";

    for ($i=0; $i < 6; $i++) { 
            $otp .= $num[$i] = rand(0, 9);
    }

    // regemail($email, $otp);
    $_SESSION['otp'] = $otp;

    // regemail($email, $otp);
    if(isset($_SESSION['otp'])){
        $success = urlencode("please check your mail");
        header("location: ../otp?success=".$success);
        return false;
    }

    function regemail($email, $otp){
		$to = $email;
		$subject = "Transaction Initialized";
		
		$mailcontent = "Acmestrust\n\nGood day...\nYou are getting this mail because you initiated a transfer operation on Acmestrust Banking System...Please enter OTP below to complete transaction\n\nOTP:".$otp."";

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
		
		$headers .= 'From: <support@acmestrust.com>' . "\r\n";
		
		$sent = mail($to,$subject,$mailcontent,$headers);
		if($sent){
			return false;
		}else{
			return false;
		}
	}







?>