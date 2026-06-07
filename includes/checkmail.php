<?php
    require_once '../SwiftMailer/vendor/autoload.php';
	require_once('connection.php');
	$error = array();
	if (isset($_POST['submit'])) {
		$email = isset($_POST['email'])?trim($_POST['email']):'';

		if($email == "") {
			$error = "please check your network";
            header("location: ../forgot-password?error=".$error);
            return false;
		}
		if(empty($error)) {
			$sql = "SELECT * FROM users WHERE email = '$email'";
			$result = mysqli_query($connect, $sql);

			if(mysqli_num_rows($result) > 0) {
                $data = mysqli_fetch_array($result);
                
                
                $to = $email;
                $subject = "Password Recovery";
                
                $mailcontent = "Acmestrust Banking\n\nwe got a request to reset your password, if this was you, click the link below\nhttps://www.acmestrust.com/passwordreset?email=".base64_encode($email)."\nTo reset password or ignore and nothing will happen to your account.";
                
                $headers = "MIME-Version: 1.0" . "\r\n";
                $headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
                
                $headers .= 'From: Acmestrust <support@acmestrust.com>' . "\r\n";
                
                $sent = mail($to,$subject,$mailcontent,$headers);
                if($sent){
                    $success = "check your mail";
                    header("location: ../forgot-password?success=".$success);
                    return false;
                }else{
                    $error = "please check your network";
                    header("location: ../forgot-password?error=".$error);
                    return false;
                }

    		}else{
    			$error = "email does not exists";
                header("location: ../forgot-password?error=".$error);
                return false;
    		}
	}
}

?>