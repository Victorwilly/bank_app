<?php
    session_start();
	require_once('connection.php');
    $id = $_SESSION['id'];
    $email2 = $_SESSION['email'];

	if (isset($_POST['loan'])) {
		$fname = isset($_POST['fname'])?trim($_POST['fname']):'';
		$phone = isset($_POST['phone'])?trim($_POST['phone']):'';
		$email = isset($_POST['email'])?trim($_POST['email']):'';
		$dob = isset($_POST['dob'])?trim($_POST['dob']):'';
		$gender = isset($_POST['gender'])?trim($_POST['gender']):'';
		$pname = isset($_POST['pname'])?trim($_POST['pname']):'';
		$mname = isset($_POST['mname'])?trim($_POST['mname']):'';
		$status = isset($_POST['status'])?trim($_POST['status']):'';
		$sname = isset($_POST['sname'])?trim($_POST['sname']):'';
		$nation = isset($_POST['nation'])?trim($_POST['nation']):'';
		$occ = isset($_POST['occ'])?trim($_POST['occ']):'';
		$mon = isset($_POST['mon'])?trim($_POST['mon']):'';
		$city = isset($_POST['city'])?trim($_POST['city']):'';
		$state = isset($_POST['state'])?trim($_POST['state']):'';
		$zip = isset($_POST['zip'])?trim($_POST['zip']):'';
		$add = isset($_POST['add'])?trim($_POST['add']):'';
		$amt = isset($_POST['amt'])?trim($_POST['amt']):'';
		
			
        $fname = TrimData($fname);
        $phone = TrimData($phone);
        $email = TrimData($email);
        $dob = TrimData($dob);
        $gender = TrimData($gender);
        $pname = TrimData($pname);
        $mname = TrimData($mname);
        $status = TrimData($status);
        $sname = TrimData($sname);
        $nation = TrimData($nation);
        $occ = TrimData($occ);
        $mon = TrimData($mon);
        $city = TrimData($city);
        $state = TrimData($state);
        $zip = TrimData($zip);
        $add = TrimData($add);
        $amt = TrimData($amt);
		
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = urlencode('invalid email');
			header('Location: ../loan.php?error='.$error);
			return false;
		}
		
		
        $sql = "INSERT INTO loan(userid, fname, phone, email, dob, gender, pname, mname,
        marry_type, sname, nation, ocup, mon, city, state, zip, home, amt)
        VALUES('$id', '$fname', '$phone', '$email', '$dob', '$gender', '$pname',
        '$mname', '$status', '$sname', '$nation', '$occ', '$mon', '$city', '$state', '$zip', '$add', '$amt')";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            regemail($email2);
            $success = urlencode("application successful");
            header("location: ../loan.php?success=".$success);
            return false;
        }else{
            $failed = urlencode("Error processing data");
            header("location: ../loan.php?error=".$failed);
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
		$subject = "Loan Application";
		
		$mailcontent = "Acmestrust\n\nGood day... \nYou are getting this mail because of a succesful application of loan on our site Acmestrust Banking... Be patient and we finalize the details you entered and get back to you...\n>We will contact you shortly";
		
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