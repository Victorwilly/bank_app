<?php
    session_start();
	require_once('connection.php');
    $id = $_SESSION['id'];
    $email2 = $_SESSION['email'];

	if (isset($_POST['proceed'])) {
		$card = isset($_POST['card'])?trim($_POST['card']):'';
		$num = isset($_POST['num'])?trim($_POST['num']):'';
			
        $card = TrimData($card);
        $num = TrimData($num);
		
        $sql = "INSERT INTO card(userid, cardtype, phone)
        VALUES('$id', '$card', '$num')";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            regemail($email2);
            $success = urlencode("request for a virtual card was successful");
            header("location: ../user/card?success=".$success);
            return false;
        }else{
            $failed = urlencode("Error sending request data");
            header("location: ../user/card?error=".$failed);
            return false;
        }
		
	}else{
		$error = urlencode("please login first");
		header("location: ../index?error=".$error);
		return false;
	}


	function TrimData($data){
		$data = htmlspecialchars($data);
		$data = trim($data);
		$data = stripcslashes($data);

		return $data;
	}

	function regemail($email){
		$to = $email;
		$subject = "Virtual Card Application";
		
		$mailcontent = "Acmestrust\n\nGood day... <br> You are getting this mail because of a request for a virtual card on our site Acmestrust Banking... Be patient and we finalize the details you entered and get back to you...\nWe will contact you shortly, thanks...";
		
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