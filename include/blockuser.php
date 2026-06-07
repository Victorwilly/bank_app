<?php

	require_once('connection.php');
	if (isset($_GET['id'])) {
		$id = base64_decode($_GET['id']);

		$sql = "UPDATE `users` SET `deleted` = 0 WHERE `id` = '$id'";

		$result = mysqli_query($connect, $sql);
		//checking if the values were saved sucessfully
		if ($result) {
			$success = "user successfully blocked";
			header("location: ../admin/users.php?id=".base64_encode($id)."&success=".$success);					
		}else{
			$failed = "error blocking details";
			header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$failed);
		}
		
	}else{
		$error = urlencode("please login first");
		header("location: ../index.php?error=".$error);
		return false;
	}


?>