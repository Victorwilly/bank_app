<?php
    session_start();
	require_once('connection.php');
	$email = $_SESSION['email'];

	if (isset($_POST['continue'])) {
		$name = isset($_POST['name'])?trim($_POST['name']):'';
		$amt = isset($_POST['amt'])?trim($_POST['amt']):'';
		$bank = isset($_POST['bank'])?trim($_POST['bank']):'';
		$actnum = isset($_POST['actnum'])?trim($_POST['actnum']):'';
		$address = isset($_POST['address'])?trim($_POST['address']):'';
		// $id = isset($_POST['id'])?trim($_POST['id']):'';
		$actbal = $_POST['actbal'];
		
		if ($amt > $actbal) {
			$error = urlencode('insufficient funds');
			header('Location: ../local_transfer.php?error='.$error);
			return false;
		}

		if ($name == "" ||  $amt == "" || $bank == "" || $actnum == "" || $address == '') {
			$error = urlencode('all fields are required');
			header('Location: ../local_transfer.php?error='.$error);
			return false;
		}else{	
			$name = TrimData($name);
			$amt = TrimData($amt);
			$address = TrimData($address);
			$bank = TrimData($bank);
			$actnum = TrimData($actnum);
		}
		
		$name = mysqli_real_escape_string($connect, $name);
		$amt = mysqli_real_escape_string($connect, $amt);
		$address = mysqli_real_escape_string($connect, $address);
		$bank = mysqli_real_escape_string($connect, $bank);
		$actnum = mysqli_real_escape_string($connect, $actnum);
        $md =  date("Y-m-d h:i:sa");

		$otp = "";

		for ($i=0; $i < 6; $i++) { 
				$otp .= $num[$i] = rand(0, 9);
		}

		$actbal -= $amt;

        $sql2 = "UPDATE `users` SET `actbal` = '$actbal' WHERE `email` = '$email'";
        $result2 = mysqli_query($connect, $sql2);
        if ($result2) {
            $sql = "INSERT INTO withdraw(type, email, name, bank, account, amount, address, createddate)
            VALUES('local_transfer','$email', '$name' ,'$bank', '$actnum', '$amt', '$address', '$md')";
            $result = mysqli_query($connect, $sql);
            if($result){
				$_SESSION['name'] = $name;
				$_SESSION['amt'] = $amt;
				$_SESSION['address'] = $address;
				$_SESSION['md'] = $md;
				$_SESSION['bank'] = $bank;
				$_SESSION['actnum'] = $actnum;
				$_SESSION['genotp'] = $otp;
				regemail($email, $otp);
                $error = urlencode("transfer request sucessful");
                header("location: ../local_transfer.php?success=".$error);
                return false;
            }else{
                $error = urlencode("error completing request");
                header("location: ../local_transfer.php?error=".$error);
                return false;
            }
		}else{
            $error = urlencode("error processing request");
            header("location: ../local_transfer.php?error=".$error);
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

	function regemail($email, $otp){
		$to = $email;
		$subject = "Transaction Initialized";
		
		$mailcontent = "Acmestrust\nGood day...\nYou are getting this mail because you initiated a transfer operation on Acmestrust banking System... Please use the OTP provided below to complete transaction\n\nOTP: ".$otp."";
		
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