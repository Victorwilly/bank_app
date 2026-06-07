<?php 
	require_once('../include/connection.php'); 
	session_start();
	if (isset($_SESSION['adminemail'])) {
		$email = $_SESSION['adminemail'];

		$sql = "SELECT * FROM admin WHERE email = '$email'";
	    $result = mysqli_query($connect, $sql);
	    $row = mysqli_fetch_assoc($result);
	    $admin_id = $row['id'];

	}else{
		$errors = "please login first";
		header('location: ../index.php');
	}

	if (isset($_GET['id'])) {
		$user_id = base64_decode($_GET['id']);
		$sql = "SELECT * FROM users WHERE id = '$user_id'";
		$result = mysqli_query($connect, $sql);
		$row = mysqli_fetch_assoc($result);
		$firstname = $row['fname'];
		$lastname = $row['lname'];
		$email = $row['email'];
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Acmestrust Banking</title>
	<meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style4.css">
<body>

<section id="home">
		<nav class="navbar navbar-default navbar-fixed-top" style="background-color: black">
			<div class="container">
					<!-- <div class="navbar-header"> -->
						<!-- <button class="navbar-toggle" data-toggle="collapse" data-target="#mynavbar">
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
							<span class="icon-bar"></span>
						</button> -->
						<a class="navbar-brand" href="admindashboard">
							<h3 style="font-family: algerian; margin-top: -5%; color: white; padding-top: 5%;">
							Acmestrust Administartive Console</h3></a>
					<!-- </div> -->
					<div class="collapse navbar-collapse" id="mynavbar">
						<ul class="nav navbar-nav navbar-right">
							<li><a href="../include/adminlogoutsub">Logout</a></li>
						</ul>
				  </div>
			</div>
    	</nav>
</section>

<div class="container-fluid" id="lists" style="margin-top: 5%;">
	<div class="row">
		<div class="col-md-6">
			<h1>Foreign Transfer History</h1>
			<p>see users transfer history below</p>
			<div class="table-responsive">
				<table class="table table-bordered">
					<tr>
					<th>Name</th>
					<th>Amount</th>
					<th>Status</th>
					<th>Timestamp</th>
					<th>Type</th>
					<th>Action</th>
		  			</tr>
		  			<?php
		  				$sql51 = "SELECT * FROM transfers WHERE userid = '$user_id' AND deleted = 1";
							$result1 = mysqli_query($connect, $sql51);
							$num = 1;
							while ($row1 = mysqli_fetch_assoc($result1)) {
								$tid = $row1['id'];
								$name = $row1['name'];
								$status = $row1['status'];
								$amt = $row1['amt'];
								$ttype = $row1['ttype'];
								$createddate = $row1['createddate'];
						?>

		  			<tr>
		  				<td><?php echo $num++ ?></td>
		  				<td><?php echo $name ?></td>
		  				<td><?php echo $amt ?></td>
		  				<td><?php echo $status ?></td>
		  				<td><?php echo $createddate ?></td>
		  				<td><?php echo $ttype ?></td>
		  				<td>
							<?php if($status == 0){ ?>
								<a class="btn btn-primary" href="../include/settle?id=<?=base64_encode($user_id)?>&tranid=<?=base64_encode($tid)?>">settle account</a>
							<?php }else{ ?>
								<span style="color: green;">settled</span>
							<?php } ?>
						</td>
		  				<td>
							<a class="btn btn-danger" href="../include/deltran?id=<?=base64_encode($user_id)?>&tranid=<?=base64_encode($tid)?>">delete transaction</a>
		  				</td>
		  			</tr>
		  			<?php } ?>				
				</table>
			</div>
		</div>
		<div class="col-md-6">
			<h1>Local Transfer History</h1>
			<p>see users transfer history below</p>
			<div class="table-responsive">
				<table class="table table-bordered">
					<tr>
					<th>Name</th>
					<th>Amount</th>
					<th>Status</th>
					<th>Timestamp</th>
					<th>Type</th>
		  			</tr>
		  			<?php
		  				$sql51 = "SELECT * FROM localtransfers WHERE userid = '$user_id' AND deleted = 1";
							$result1 = mysqli_query($connect, $sql51);
							$num = 1;
							while ($row1 = mysqli_fetch_assoc($result1)) {
								$tid = $row1['id'];
								$name = $row1['name'];
								$status = $row1['status'];
								$amt = $row1['amt'];
								$ttype = $row1['ttype'];
								$createddate = $row1['createddate'];
						?>

		  			<tr>
		  				<td><?php echo $num++ ?></td>
		  				<td><?php echo $name ?></td>
		  				<td><?php echo $amt ?></td>
		  				<td><?php echo $status ?></td>
		  				<td><?php echo $createddate ?></td>
		  				<td><?php echo $ttype ?></td>
						  <td>
							<?php if($status == 0){ ?>
								<a class="btn btn-primary" href="../include/settle2?id=<?=base64_encode($user_id)?>&tranid=<?=base64_encode($tid)?>">settle account</a>
							<?php }else{ ?>
								<span style="color: green;">settled</span>
							<?php } ?>
						</td>
		  				<td>
							<a class="btn btn-danger" href="../include/deltran2?id=<?=base64_encode($user_id)?>&tranid=<?=base64_encode($tid)?>">delete transaction</a>
		  				</td>
		  			</tr>
		  			<?php } ?>				
				</table>
			</div>
		</div>
	</div>
</div>


<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.js"></script>
<script>

</script>
</body>
</html>