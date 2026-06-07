<?php
	require_once("connection.php");

	$output = "";

	$query = "SELECT * FROM users WHERE email LIKE 
			 '%".$_POST['keyword']."%'";

	$result = mysqli_query($connect, $query);
	if(mysqli_num_rows($result) > 0){
		$output.= '<h4 align="center"> SEARCH RESULT </h4>';
		$output.= '<div class="table-responsive">
						<table class="table table-bordered">
							<tr>
								<th>S/N</th>
								<th>FULLNAME</th>
								<th>EMAIL</th>
								<th>ACCOUNT BALANCE</th>
							</tr>';
		$num = 1;
		while($row = mysqli_fetch_assoc($result)){
			$id = $row['id'];
			$fname = $row['fname'];
			$lname = $row['lname'];
			$email = $row['email'];
			$acctbal = $row['actbal'];

			$fullname = $fname.' '.$lname;

			$output.= '<tr>
							<td>'.$num++.'</td>
							<td><a href="users?id='.base64_encode($id).'">'.$fullname.'</a></td>
							<td><a href="users?id='.base64_encode($id).'">'.$email.'</a></td>
							<td>'.number_format($acctbal).'</td>
					</tr>';
		}

		$output.= '</table></div>';

		echo $output;
	}else{
		echo "Customer not found";
	}


?>