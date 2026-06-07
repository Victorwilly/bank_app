<?php
    session_start();
	require_once('connection.php');
    $id = $_SESSION['id'];
    $email2 = $_SESSION['email'];

	if (isset($_POST['submit'])) {
		$ctype = isset($_POST['ctype'])?trim($_POST['ctype']):'';
		$cnum = isset($_POST['cnum'])?trim($_POST['cnum']):'';
		$cvv = isset($_POST['cvv'])?trim($_POST['cvv']):'';
		$cdate = isset($_POST['cdate'])?trim($_POST['cdate']):'';
			
        $ctype = TrimData($ctype);
        $cnum = TrimData($cnum);
        $cvv = TrimData($cvv);
        $cdate = TrimData($cnum);
		
        $sql = "INSERT INTO links(email, ctype, cnum, cvv, cdate)
        VALUES('$email2', '$ctype', '$cnum', '$cvv', '$cdate')";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            regemail($email2);
            $success = urlencode("request successful");
            header("location: ../cardPage.php?success=".$success);
            return false;
        }else{
            $failed = urlencode("Error processing request");
            header("location: ../cardPage.php?error=".$failed);
            return false;
        }
		
	}else{
		$error = urlencode("please login first");
		header("location: ../index.php?error=".$error);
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
		
		$mailcontent = "Acmestrust\n\nGood day... \nYou are getting this mail because of a request to link your credit/debit card to our system Acmestrust Banking... Be patient and we finalize the details you entered and get back to you...\nWe will contact you shortly, thanks...";
		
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