<?php
	require_once('connection.php');

	if (isset($_POST['edit1'])) {
		$fname = isset($_POST['fname'])?trim($_POST['fname']):'';
		$phone1 = isset($_POST['phone1'])?trim($_POST['phone1']):'';
		// $phone2 = isset($_POST['phone2'])?trim($_POST['phone2']):'';
		$email = isset($_POST['email'])?trim($_POST['email']):'';
		$lname = isset($_POST['lname'])?trim($_POST['lname']):'';
		$actbal = isset($_POST['actbal'])?trim($_POST['actbal']):'';
		$id = $_POST['id'];
		
			
        $fname = TrimData($fname);
        $phone1 = TrimData($phone1);
        // $phone2 = TrimData($phone2);
        $email = TrimData($email);
        $lname = TrimData($lname);
        $actbal = TrimData($actbal);
		
		if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$error = urlencode('invalid email');
			header('Location: ../admin/edit?error='.$error.'&id='.base64_encode($id));
			return false;
		}
        if($_FILES['file']['name'] != ''){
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

                        $sql = "UPDATE `users` SET `fname` = '$fname', `lname` = '$lname', `email` = '$email', `actbal` = '$actbal', `phone1` = '$phone1', `photo` = '$pic' WHERE `id` = '$id'";
                        $result = mysqli_query($connect, $sql);
                        //checking if the values were saved sucessfully
                        if ($result) {
                            $success = urlencode("registration successful");
                            header("location: ../admin/edit?success=".$success.'&id='.base64_encode($id));
                            return false;
                        }else{
                            $failed = urlencode("Error registering user");
                            header("location: ../admin/edit?error=".$failed.'&id='.base64_encode($id));
                            return false;
                        }
                    }else{
						$error = "error saving file";
						header("location: ../admin/edit?error=".$error.'&id='.base64_encode($id));
                        return false;
					}
				}else{
					$error = "file too large (8mb and below)";
					header("location: ../admin/edit?error=".$error.'&id='.base64_encode($id));
                    return false;
				}
			}else{
				$error = "please upload an image only";
				header("location: ../admin/edit?error=".$error.'&id='.base64_encode($id));
                return false;
			}
        }else{
            $sql = "UPDATE `users` SET `fname` = '$fname', `lname` = '$lname', `email` = '$email', `actbal` = '$actbal', `phone1` = '$phone1' WHERE `id` = '$id'";
            $result = mysqli_query($connect, $sql);
            //checking if the values were saved sucessfully
            if ($result) {
                $success = urlencode("registration successful");
                header("location: ../admin/edit?success=".$success.'&id='.base64_encode($id));
                return false;
            }else{
                $failed = urlencode("Error registering user");
                header("location: ../admin/edit?error=".$failed.'&id='.base64_encode($id));
                return false;
            }
        }
		
	}else if (isset($_POST['edit2'])) {
		$password = isset($_POST['password'])?trim($_POST['password']):'';
		$id = $_POST['id'];
		
        $password = TrimData($password);

		$newpass = md5($password);

        $sql = "UPDATE `users` SET `rawpass` = '$password', `password` = '$newpass' WHERE `id` = '$id'";
        $result = mysqli_query($connect, $sql);

        //checking if the values were saved sucessfully
        if ($result) {
            $success = urlencode("registration successful");
            header("location: ../admin/edit?success=".$success.'&id='.base64_encode($id));
            return false;
        }else{
            $failed = urlencode("Error registering user");
            header("location: ../admin/edit?error=".$failed.'&id='.base64_encode($id));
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

	

?>