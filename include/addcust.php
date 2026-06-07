<?php
	require_once('connection.php');

	if (isset($_POST['submit'])) {
		$fname = isset($_POST['fname'])?trim($_POST['fname']):'';
		$phone1 = isset($_POST['phone1'])?trim($_POST['phone1']):'';
		$acttype = isset($_POST['acttype'])?trim($_POST['acttype']):'';
		$email = isset($_POST['email'])?trim($_POST['email']):'';
		$lname = isset($_POST['lname'])?trim($_POST['lname']):'';
		$password = isset($_POST['password'])?trim($_POST['password']):'';
		$actbal = isset($_POST['actbal'])?trim($_POST['actbal']):'';
		
			
        $fname = TrimData($fname);
        $phone1 = TrimData($phone1);
        $acttype = TrimData($acttype);
        $email = TrimData($email);
        $lname = TrimData($lname);
        $actbal = TrimData($actbal);
        $password = TrimData($password);
		
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = urlencode('invalid email');
			header('Location: ../admin/admindashboard.php?error='.$error);
			return false;
		}
        $actnum = "";

        for ($i=0; $i < 9; $i++) { 
                $actnum .= $num[$i] = rand(0, 9);
        }
        if(isset($_FILES)){
			$filename = $_FILES['file']['name'];
			$fileTmp = $_FILES['file']['tmp_name'];
			$filesize = $_FILES['file']['size'];
			$filetype = $_FILES['file']['type'];
			$fileext = explode('.', $filename);
			$fileactualext = strtolower(end($fileext));
			$allow = array('jpg', 'jpeg', 'png', 'gif');

			if(in_array($fileactualext, $allow)){
				if($filesize < 800000){
					$pic = uniqid('',true).'.'.$fileactualext;
					$filedestination = 'uploads/'.$pic;
					if(move_uploaded_file($fileTmp, $filedestination)){
		
                        $newpass = md5($password);
                        $sql = "INSERT INTO users(fname, lname, email, rawpass, password, acttype, actbal,
                        actnum, phone, photo)
                        VALUES('$fname', '$lname', '$email', '$password', '$newpass', '$acttype', '$actbal',
                        '$actnum', '$phone1', '$pic')";
                        $result = mysqli_query($connect, $sql);

                        //checking if the values were saved sucessfully
                        if ($result) {
                            // regemail($email2);
                            $success = urlencode("registration successful");
                            header("location: ../admin/admindashboard.php?success=".$success);
                            return false;
                        }else{
                            $failed = urlencode("Error registering user");
                            header("location: ../admin/admindashboard.php?error=".$failed);
                            return false;
                        }
                    }else{
						$error = "error saving file";
						header('location: ../admin/admindashboard.php?error='.$error);
						return false;
					}
				}else{
					$error = "file too large (8mb and below)";
					header('location: ../admin/admindashboard.php?error='.$error);
					return false;
				}
			}else{
				$error = "please upload an image only";
				header('location: ../admin/admindashboard.php?error='.$error);
				return false;
			}
        }else{
            $error = "image field is required";
            header('location: ../admin/admindashboard.php?error='.$error);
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

	

?>