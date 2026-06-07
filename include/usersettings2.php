<?php

require_once('connection.php');

$error = array();
// edit shipper address
	if (isset($_POST['editact'])) {
		$actbal = isset($_POST['actbal'])?trim($_POST['actbal']):'';
		$oldbal = $_POST['oldbal'];
		$id = $_POST['id'];

		if ($actbal == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$actbal = TrimData($_POST['actbal']);
		}
		if (empty($error)) {
			$actbal = mysqli_real_escape_string($connect, $actbal);

			$oldbal	-= $actbal;
						
			$sql = "UPDATE `users` SET `acctbal` = '$oldbal' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/minus.php?error=".join($error, urlencode('<br>')));
		}
	}


	if (isset($_POST['userdepo'])) {
		$actbal = isset($_POST['actbal'])?trim($_POST['actbal']):'';
		$oldbal = $_POST['oldbal'];
		$id = $_POST['id'];
		$tid = $_POST['tid'];

		if ($actbal == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$actbal = TrimData($_POST['actbal']);
		}
		if (empty($error)) {
			$actbal = mysqli_real_escape_string($connect, $actbal);

			$newacc = $actbal + $oldbal;
						
			$sql = "UPDATE `users` SET `acctbal` = '$newacc' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {

				$sql2 = "UPDATE `depo` SET `amount` = '$actbal', `status` = 0 WHERE `id` = '$tid'";
				$result2 = mysqli_query($connect, $sql2);

				if ($result) {
					header("location: ../admin/admindashboard.php?id");
				}else{
					header("location: ../admin/admindashboard.php?id");
				}
			}else{
				$failed = "error registering details";
				header("location: ../admin/admindashboard.php?id");
			}
			
		}else{
			header("location: ../admin/admindashboard.php?error=".join($error, urlencode('<br>')));
		}
	}



	if (isset($_POST['editref'])) {
		$size = isset($_POST['size'])?trim($_POST['size']):'';
		$bal = isset($_POST['bal'])?trim($_POST['bal']):'';
		$actbal = $_POST['actbal'];
		$oldref = $_POST['oldref'];
		$pplref = $_POST['pplref'];
		$id = $_POST['id'];

		$oldref -= $bal;
		$pplref -= $size;
		$actbal -= $bal;

		if (empty($error)) {
			$actbal = mysqli_real_escape_string($connect, $actbal);
			$oldref = mysqli_real_escape_string($connect, $oldref);
			$pplref = mysqli_real_escape_string($connect, $pplref);
						
			$sql = "UPDATE `users` SET `acctbal` = '$actbal', `pplref` = '$pplref', `refbal` = '$oldref' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/minus.php?error=".join($error, urlencode('<br>')));
		}
	}

	if (isset($_POST['editearn'])) {
		$earn = isset($_POST['earn'])?trim($_POST['earn']):'';
		$actbal = $_POST['actbal'];
		$oldearn = $_POST['oldearn'];
		$id = $_POST['id'];

		$oldearn -= $earn;
		$actbal -= $earn;

		if (empty($error)) {
			$actbal = mysqli_real_escape_string($connect, $actbal);
			$oldearn = mysqli_real_escape_string($connect, $oldearn);
						
			$sql = "UPDATE `users` SET `acctbal` = '$actbal', `earned` = '$oldearn' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/minus.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/minus.php?error=".join($error, urlencode('<br>')));
		}
	}



// edit shipper address
	if (isset($_POST['editean'])) {
		$edbal = isset($_POST['edbal'])?trim($_POST['edbal']):'';
		$id = $_POST['id'];

		if ($edbal == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$edbal = TrimData($_POST['edbal']);
		}
		if (empty($error)) {
			$edbal = mysqli_real_escape_string($connect, $edbal);
						
			$sql = "UPDATE `users` SET `earned` = '$edbal' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/users.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/users.php?error=".join($error, urlencode('<br>')));
		}
	}


// edit shipper address
	if (isset($_POST['editsep'])) {
		$depbal = isset($_POST['depbal'])?trim($_POST['depbal']):'';
		$id = $_POST['id'];

		if ($depbal == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$depbal = TrimData($_POST['depbal']);
		}
		if (empty($error)) {
			$depbal = mysqli_real_escape_string($connect, $depbal);
						
			$sql = "UPDATE `users` SET `activedep` = '$depbal' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/users.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/users.php?error=".join($error, urlencode('<br>')));
		}
	}


// edit shipper address
	if (isset($_POST['editwit'])) {
		$witbal = isset($_POST['witbal'])?trim($_POST['witbal']):'';
		$id = $_POST['id'];

		if ($witbal == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$witbal = TrimData($_POST['witbal']);
		}
		if (empty($error)) {
			$witbal = mysqli_real_escape_string($connect, $witbal);
						
			$sql = "UPDATE `users` SET `totalwith` = '$witbal' WHERE `id` = '$id'";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/users.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/users.php?error=".join($error, urlencode('<br>')));
		}
	}


// edit shipper address
	if (isset($_POST['history'])) {
		$amount = isset($_POST['amount'])?trim($_POST['amount']):'';
		$plan = isset($_POST['plan'])?trim($_POST['plan']):'';
		$id = $_POST['id'];

		$sql2 = "SELECT * FROM users WHERE id = '$id'";
		$result2 = mysqli_query($connect, $sql2);
		$row2 = mysqli_fetch_assoc($result2);
		$username = $row2['username'];

		if ($amount == "" || $plan == "") {
			$error[] = urlencode("All fields are required");
		}else{
			$amount = TrimData($_POST['amount']);
			$plan = TrimData($_POST['plan']);
		}
		if (empty($error)) {
			$amount = mysqli_real_escape_string($connect, $amount);
			$plan = mysqli_real_escape_string($connect, $plan);

			$main_date =  date("Y-m-d h:i:sa");
						
			$sql = "INSERT INTO deposithistory(user_id, username, amount, createddate, plan)VALUES('$id', '$username', '$amount', '$main_date', '$plan')";

			$result = mysqli_query($connect, $sql);
			//checking if the values were saved sucessfully
			if ($result) {
				$success = "successful";
				header("location: ../admin/users.php?id=".base64_encode($id)."&success=".$success);					
			}else{
				$failed = "error registering details";
				header("location: ../admin/users.php?id=".base64_encode($id)."&error=".$failed);
			}
			
		}else{
			header("location: ../admin/users.php?error=".join($error, urlencode('<br>')));
		}
	}







	function TrimData($data){
		$data = htmlspecialchars($data);
		$data = trim($data);
		$data = stripcslashes($data);

		return $data;
	}


?>