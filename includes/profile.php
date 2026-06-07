<?php
    session_start();
	require_once('connection.php');
    $id = $_SESSION['id'];

	if (isset($_POST['edit1'])) {
		$fname = isset($_POST['fname'])?trim($_POST['fname']):'';
		$lname = isset($_POST['lname'])?trim($_POST['lname']):'';
		$phone1 = isset($_POST['phone1'])?trim($_POST['phone1']):'';
		$phone2 = isset($_POST['phone2'])?trim($_POST['phone2']):'';
			
        $fname = TrimData($fname);
        $lname = TrimData($lname);
        $phone1 = TrimData($phone1);
        $phone2 = TrimData($phone2);
		
        $sql = "UPDATE `users` SET `fname` = '$fname',
        `lname` = '$lname', `phone1` = '$phone1', `phone2` = '$phone2' WHERE `id` = '$id'";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            // regemail($email2);
            $success = urlencode("update successful");
            header("location: ../settings?success=".$success);
            return false;
        }else{
            $failed = urlencode("Error updating details");
            header("location: ../settings?error=".$failed);
            return false;
        }
		
	}elseif(isset($_POST['edit2'])){
        $pwd = isset($_POST['pwd'])?trim($_POST['pwd']):'';
		$pwd2 = isset($_POST['pwd2'])?trim($_POST['pwd2']):'';
			
        $pwd = TrimData($pwd);
        $pwd2 = TrimData($pwd2);
        if($pwd != $pwd2){
            $failed = urlencode("password mixmatch");
            header("location: ../settings?error=".$failed);
            return false;
        }
        $new_pwd = md5($pwd);
		
        $sql = "UPDATE `users` SET `rawpass` = '$pwd2',
        `password` = '$new_pwd' WHERE `id` = '$id'";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            // regemail($email2);
            $success = urlencode("update successful");
            header("location: ../settings?success=".$success);
            return false;
        }else{
            $failed = urlencode("Error updating details");
            header("location: ../settings?error=".$failed);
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
		
		$mailcontent = "Acmestrust\n\nGood day... \nYou are getting this mail because of a request for a virtual card on our site <b>Acmestrust Banking...</b>
                    Be patient and we finalize the details you entered and get back to you...</p>
					<p>We will contact you shortly, thanks...</p>

				</div>
			</div>
		</div>";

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