<?php
    session_start();
	require_once('connection.php');
    $email = $_SESSION['email'];

    $genotp = $_SESSION['genotp'];
    $otp1 = $_POST['otp1'];
    $type = $_POST['type'];

    if($genotp == $otp1){ 

        $otp = "";

		for ($i=0; $i < 6; $i++) { 
				$otp .= $num[$i] = rand(0, 9);
		}
        
        if($type == '1'){ 
            $_SESSION['genotp'] = $otp;
            regemail($email, $otp);
        }
        elseif($type == '2'){ 
            $_SESSION['genotp'] = $otp;
            regemail2($email, $otp);
        }

        echo '1';
        return false;
    }else{ 
		
        $sql = "SELECT * FROM otp WHERE otp = '$otp1' AND deleted = 1";
        $result = mysqli_query($connect, $sql);

        if (mysqli_num_rows($result) > 0) {
            $up = "UPDATE `otp` SET `deleted` = 0 WHERE `otp` = '$otp1'";
            mysqli_query($connect, $up);
            echo '1';
            return false;
        }else{
            echo '2';
            return false;
        }
    }







    function regemail($email, $otp){
		$to = $email;
		$subject = "Transaction Authentication";
		
		$mailcontent = "Acmestrust\n\nGood day... \nYou are getting this mail because you have an ongoing transaction on Acmestrust banking System... Please use the token provided below to complete pending transaction\n\nToken: ".$otp."";
		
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
	
	
	function regemail2($email, $otp){
		$to = $email;
		$subject = "Transaction Verification";
		
		$mailcontent = "Acmestrust\n\nGood day... \nYou are getting this mail because you have an ongoing transaction on Acmestrust banking System... Please use the IMF provided below to complete pending transaction\n\nIMF: ".$otp."";
		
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