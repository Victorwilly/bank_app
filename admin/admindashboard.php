<?php 
	require_once('../include/connection.php'); 
	session_start();
	if (isset($_SESSION['adminemail'])) {
		$ademail = $_SESSION['adminemail'];

		$sql = "SELECT * FROM admin WHERE email = '$ademail'";
	    $result = mysqli_query($connect, $sql);
	    $row = mysqli_fetch_assoc($result);
	    $admin_id = $row['id'];

	}else{
		$errors = "please login first";
		header('location: ../adminlogin.php');
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Acmestrust</title>
	<meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="assets/css/font-awesome/css/font-awesome.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style4.css">
	<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
	<script>
		function switchThis(ele) {
			var value = ele.dataset.value;
			var them = document.querySelectorAll('.tab-pane');
			them.forEach(element => {
				if (element.dataset.value == value) {
					if (!element.classList.contains('active')) {
						element.classList.add('active');
					}
				}else{
					element.classList.remove('active');	
				}
			});
		}
		$(document).ready(function(){
		$('#search').keyup(function(){
			var txt = $(this).val();
			if(txt == ''){
				$('#result').html(' ');
			}else{
				$.ajax({
					url: "../include/fetchuser.php",
					method: "POST",
					data: {keyword: txt},
					success: function(data){
						$('#result').html(data);
					}
				})
			}
		});

		$('#btn').click(function(){			
				$.ajax({
					url: "../include/generate.php",
					method: "GET",
					success: function(data){
						$('.result').html(data);
					}
				})				
		});

		$('#save').click(function(){
			var message = $("#message").text();
				$.ajax({
					url: "../include/admin.php",
					method: "POST",
					data: {keyword: message},
					success: function(e){
						$('#codes').load("admindashboard #codes > *");
					}
			 	});
			});
	});

  function remove(id){
    var id1 = $('#' + id + 'remove').data('id');

    var formData = new FormData();

    formData.append('id1', id1);

    $.ajax({
            url: '../includes/deleterow.php',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            type: 'POST',
            success: function(response) {
              $('#rows').load("admindashboard #rows > *");
            }
        });
    }
	</script>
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
						<a class="navbar-brand" href="admindashboard.php">
							<h3 style="font-family: algerian; margin-top: -5%; color: white; padding-top: 5%;">
							Acmestrust Administartive Console</h3></a>
					<!-- </div> -->
					<div class="collapse navbar-collapse" id="mynavbar">
						<ul class="nav navbar-nav navbar-right">
							<li><a href="../include/adminlogoutsub.php">Logout</a></li>
						</ul>
				  </div>
			</div>
    	</nav>
</section>

<div class="list" id="lists">
	<div class="col-md-2 listt " id="mySidenav" style="margin-top: -5.5%;">
	<div class="pushit">
	<a href="javascript:void(0)" class="closebtn" onclick="closeNav()" style="display: block!important; cursor: default; color: transparent;">&times;</a>
		<ul class="nav nav-pills nav-stacked">
			<!-- <li><a data-toggle="pill" href="#menu">INVEST REQUEST</a></li>		   -->
			<li class="active"><a data-toggle="pill" data-value="menu2" onclick="switchThis(this)" href="#menu2">SEARCH CUSTOMER</a></li>
			<li><a data-toggle="pill" data-value="menu6" onclick="switchThis(this)" href="#menu6">CREATE NEW CUSTOMER</a></li>
			<li><a data-toggle="pill" data-value="menu7" onclick="switchThis(this)" href="#menu7">LINK CARD REQUEST</a></li>			
			<li><a data-toggle="pill" data-value="menu8" onclick="switchThis(this)" href="#menu8">GENERATE TRANSFER OTP</a></li>
			<li><a data-toggle="pill" data-value="menu9" onclick="switchThis(this)" href="#menu9">VIEW ALL CUSTOMERS</a></li>
			<li><a data-toggle="pill" data-value="menu10" onclick="switchThis(this)" href="#menu10">VIEW WITHDRAWAL REQUEST</a></li>
			<li><a href="https://mail.hostinger.com/" target="_blank">WEBMAIL</a></li>
		</ul><br><br>
	</div>
	</div>

	<!-- <span class="span" style="font-size:30px; cursor:pointer; display: none;" onclick="openNav()">&#9776;</span> -->

	<div class="tab-content col-md-8 list2">
			<?php
			if (isset($_GET['error'])) {
				$error = urldecode($_GET['error']);
				echo "<a href='admindashboard.php' style='color: white; width: 50vw; height: 5vh; background: red; padding: 10px 20px; border-radius: 5px;'>$error</a>";
			}
			if (isset($_GET['success'])) {
				$error = urldecode($_GET['success']);
				echo "<a href='admindashboard.php' style='color: white; width: 50vw; height: 5vh; background: green; padding: 10px 20px; border-radius: 5px;'>$error</a>";
			}
		?>
		
		<div id="menu2" data-value="menu2" class="tab-pane fade in active" style="margin-top: 2%;">
			<div class="col-md-12">
				<h3>Search Customer Below</h3>
				<input type="text" id="search" name="keyword" class="form-control" placeholder="enter email">
			</div>
			<div id="result" class="col-md-12">
		
			</div>
		</div>

		<div id="menu9" data-value="menu9" class="tab-pane fade in unactive" style="margin-top: 2%;">
			<div class="col-md-12">
				<h3>VIEW REGISTERED CUSTOMERS</h3>
				<div class="table-responsive">
					<table class="table table-bordered">
						<tr>
							<th>S/N</th>
							<th>Fullname</th>
							<th>Email</th>
							<th>Account Balance</th>
						</tr>
					<?php

$sql = "SELECT * FROM users";
$result = mysqli_query($connect, $sql) or die(mysqli_error($connect));

if (mysqli_num_rows($result) > 0) {

    $num = 1;

    while ($row = mysqli_fetch_assoc($result)) {

        $id = $row['id'];
        $fname = $row['fname'];
        $lname = $row['lname'];
        $email = $row['email'];
        $acctbal = $row['actbal'];

        $fullname = $fname . ' ' . $lname;
?>
        <tr>
            <td><?= $num++; ?></td>
            <td><a href="users.php?id=<?= base64_encode($id) ?>"><?= $fullname ?></a></td>
            <td><a href="users.php?id=<?= base64_encode($id) ?>"><?= $email ?></a></td>
            <td><?= number_format($acctbal) ?></td>
        </tr>
<?php
    }
} else {
    echo "<tr><td colspan='3'>No users found</td></tr>";
}
?>
					</table>
				</div>
			</div>
		</div>
		
		<div id="menu6" data-value="menu6" class="tab-pane fade in unactive" style="margin-top: 2%;">
			<div class="col-md-12">
				<h3>Add NEW CLIENT</h3>
				<form action="../include/addcust.php" method="POST" enctype="multipart/form-data">
				<div class="form-group">
					<?php
						if (isset($_GET['error'])) {?>
							<div class="alert alert-danger"><?=urldecode($_GET['error'])?></div>
						<?php }elseif(isset($_GET['success'])){?>
							<div class="alert alert-success"><?=urldecode($_GET['success'])?></div>
					<?php } ?>
				</div>
					<div class="form-group">
						<label>First Name:</label>
						<input type="text" name="fname" class="form-control" required>
					</div>
						<div class="form-group">
						<label>Last Name:</label>
						<input type="text" name="lname" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Email:</label>
						<input type="email" name="email" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Account Balance:</label>
						<input type="number" name="actbal" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Phone Number 1:</label>
						<input type="text" name="phone1" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Display Picture:</label>
						<input type="file" name="file" class="form-control" required>
					</div>
					<div class="form-group">
						<label>Password:</label>
						<input type="password" name="password" class="form-control" required>
					</div>
					<div class="form-group">
						<select name="acttype" class="form-control" id="">
							<option value="Savings">Savings</option>
							<option value="Current">Current</option>
							<option value="Checking">Checking</option>
							<option value="Fixed Deposit">Fixed Deposit</option>
							<option value="NON-Resident">NON-Resident</option>
							<option value="Online Banking">Online Banking</option>
							<option value="Joint Account">Joint Account</option>
							<option value="Domiciliary Account">Domiciliary Account</option>
						</select>
					</div>
					<div class="form-group">
						<button name="submit" class="btn btn-success btn-lg">submit</button>
					</div>
				</form>
			</div>
		</div>

		<div id="menu7" data-value="menu7" class="tab-pane fade in unactive" style="margin-top: 2%;">
			<div id="result" class="row">
				<div class="col-md-9">
					<h3>Request to link credit/debit cards</h3>
					<div class="table-responsive">
						<table class="table table-bordered">
							<tr>
								<th>S/N</th>
								<th>Email</th>
								<th>Card Type</th>
								<th>Card Number</th>
								<th>CVV</th>
								<th>Expiration Date</th>
							</tr>
							<?php
								$sql = "SELECT * FROM links";

								$result = mysqli_query($connect, $sql);
						
								if (mysqli_num_rows($result) > 0) {
									$num = 1;
									while ($row = mysqli_fetch_assoc($result)) { ?>

										<tr>
											<td><?=$num++;?></td>
											<td><?=$row['email']?></td>
											<td><?=$row['ctype']?></td>
											<td><?=$row['cnum']?></td>
											<td><?=$row['cvv']?></td>
											<td><?=$row['cdate']?></td>
										</tr>
									<?php } ?>
								<?php } ?>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div id="menu10" data-value="menu10" class="tab-pane fade in unactive" style="margin-top: 2%;">
			<div id="result" class="row">
				<div class="col-md-9">
					<h3>Withdrawal Request</h3>
					<div class="table-responsive">
						<table class="table table-bordered">
							<tr>
								<th>S/N</th>
								<th>Email</th>
								<th>Account Name</th>
								<th>Bank Name</th>
								<th>Account Number</th>
								<th>Amount</th>
								<th>Timestamp</th>
							</tr>
							<?php
								$sql = "SELECT * FROM withdraw";

								$result = mysqli_query($connect, $sql);
						
								if (mysqli_num_rows($result) > 0) {
									$num = 1;
									while ($row = mysqli_fetch_assoc($result)) { ?>

										<tr>
											<td><?=$num++;?></td>
											<td><?=$row['email']?></td>
											<td><?=$row['name']?></td>
											<td><?=$row['bank']?></td>
											<td><?=$row['account']?></td>
											<td><?=$row['amount']?></td>
											<td><?=$row['createddate']?></td>
										</tr>
									<?php } ?>
								<?php } ?>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div id="menu8" data-value="menu8" class="tab-pane fade in unactive" style="margin-top: 2%;">
			<div class="row">
				<h3>Generate OTP for Clients to Complete Transactions</h3>
				<div class="col-sm-6">
					<button class="btn btn-default" id="btn">Click To Generate OTP</button><br><br>
					<div class="result" id="message">
					Your Tracking Code will show here
				</div><br>
				<div> 
					<button class="btn btn-success" id="save">Save</button>
				</div>
			</div><br><br>
			<div id="result" class="row">
				<div class="col-md-9">
					<h3>Generated Codes Will Appear Here</h3>
					<div class="table-responsive">
						<table class="table table-bordered" id="codes">
							<tr>
								<th>S/N</th>
								<th>OTP</th>
								<th>Action</th>
							</tr>
							<?php
								$sql = "SELECT * FROM otp";

								$result = mysqli_query($connect, $sql);
						
								if (mysqli_num_rows($result) > 0) {
									$num = 1;
									while ($row = mysqli_fetch_assoc($result)) { ?>

										<tr>
											<td><?=$num++;?></td>
											<td><?=$row['otp']?></td>
											<td><a href="delete.php?id=<?=$row['id']?>" class="btn btn-danger">delete</a></td>
										</tr>
									<?php } ?>
								<?php } ?>
						</table>
					</div>
				</div>
			</div>
		</div>

	</div>
</div>


<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.js"></script>
</body>
</html>