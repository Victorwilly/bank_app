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
		header('location: ../index.php');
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
							<li><a href="../include/adminlogoutsub.php">Logout</a></li>
						</ul>
				  </div>
			</div>
    	</nav>
</section>

<div class="container" id="lists" style="margin-top: 5%;">
<?php
	if (isset($_GET['id'])) {
		$user_id = base64_decode($_GET['id']);
		$sql = "SELECT * FROM users WHERE id = '$user_id'";
		$result = mysqli_query($connect, $sql);
		$row = mysqli_fetch_assoc($result);
		$acctbal = $row['actbal'];
		$firstname = $row['fname'];
		$lastname = $row['lname'];
		$email = $row['email'];
		$actnum = $row['actnum'];
		$block = $row['deleted'];
		$charge = $row['charge'];
		$status = $row['status'];
		$rawpass = $row['rawpass'];
		$acttype = $row['acttype'];

		$fullname = $firstname .' '. $lastname;
		
	}
?> 
	<div class="row text-center">
		<h4><?php echo $firstname.' '.$lastname; ?></h4>
		<h4><?php echo $email ?></h4>
		<h4><a href="transactions.php?id=<?=base64_encode($user_id)?>">click to see user transaction details</a></h4>
		<h4><a href="edit.php?id=<?=base64_encode($user_id)?>">click to edit user account</a></h4>
	</div><br>
	<div class="row">
		<div class="col-md-6">
			<h1>increase user account balance</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<p>current account balance <span>$<?php echo number_format($acctbal) ?></span></p>
				</div>
				<div class="form-group">
					<input type="number" name="actbal" class="form-control" required>
					<input type="hidden" name="oldbal" value="<?=$acctbal?>">
					<input type="hidden" name="id" value="<?=$user_id?>">
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="editact">Edit</button>
				</div>
			</form>
		</div>
		<div class="col-md-6">
		<h1>decrease user account balance</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<p>current account balance <span>$<?php echo number_format($acctbal) ?></span></p>
				</div>
				<div class="form-group">
					<input type="number" name="actbal" class="form-control" required>
					<input type="hidden" name="oldbal" value="<?=$acctbal?>">
					<input type="hidden" name="id" value="<?=$user_id?>">
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="editact2">Edit</button>
				</div>
			</form>
		</div>
	</div><hr>

	<div class="row">
		<div class="col-md-6">
			<h1>Change account status</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<p>current account status: <b><?=$status?></b></p>
				</div>
				<div class="form-group">
					<label>select status</label>
					<select name="status" class="form-control" id="">
						<option value="Active">Active</option>
						<option value="Dormant">Dormant</option>
						<option value="Restricted">Restricted</option>
					</select>

					<input type="hidden" name="id" value="<?=$user_id?>">
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="editstat">Edit</button>
				</div>
			</form><br>

			<h1>Change account Type</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<p>current account status: <b><?=$acttype?></b></p>
				</div>
				<div class="form-group">
					<label>select type</label>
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

					<input type="hidden" name="id" value="<?=$user_id?>">
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="edittype">Edit</button>
				</div>
			</form>
		</div>
		<div class="col-md-6">
			<h1>Send mail to client for successful account creation</h1>
			<form method="post" action="../include/send.php">
				<div class="form-group">
					<label for="">Account Name</label>
					<input id="text" name="name" type="text" class="form-control" value="<?=$fullname?>" required>
					<input name="id" type="hidden" value="<?=$user_id?>" required>
				</div>
				<div class="form-group">
					<label for="">Account Email</label>
					<input id="text" name="email" type="email" class="form-control" value="<?=$email?>">
				</div>
				<div class="form-group">
					<label for="">Account Password</label>
					<input id="text" name="pass" type="text" class="form-control" value="<?=$rawpass?>" required>
				</div>
				<div class="form-group">
					<label for="">Account Type</label>
					<input id="text" name="acttype" type="text" value="<?=$acttype?>" class="form-control" required>
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="send">Send Mail</button>
				</div>
			</form>
		</div>
	</div><hr>

	<div class="row">
		<div class="col-md-6">
			<h1>add foreign transaction history for user</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<label>Receiver Name</label>
					<input type="text" name="name" class="form-control" required>
					<input type="hidden" name="id" value="<?=$user_id?>">
					<input type="hidden" name="oldbal" value="<?=$acctbal?>">
				</div>
				<div class="form-group">
					<label>Receiver Bank Name</label>
					<input type="text" name="bank" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver Account Number</label>
					<input type="text" name="actnum" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver IBAN</label>
					<input type="text" name="iban" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver BIC (or SWIFT) Code</label>
					<input type="text" name="bic" class="form-control" required>
				</div>
				<div class="form-group">
					<label>enter amount </label>
					<input type="number" name="amt" class="form-control" required>
				</div>
				<div class="form-group">
					<label>transaction date </label>
					<input type="date" name="date" class="form-control" required>
				</div>
				<div class="form-group">
					<label>transaction type </label>
					<select name="ttype" id="" class="form-control">
						<option value="Debit">Debit</option>
						<option value="Credit">Credit</option>
					</select>
				</div>
				<div class="form-group">
					<label>Status </label>
					<select name="status" id="" class="form-control">
						<option value="1">1 (successful Transaction)</option>
						<option value="0">0 (failed transaction)</option>
					</select>
				</div>
				<div class="form-group">
					<label>Governmet Issued ID (Number):</label>
					<input type="text" name="doc" class="form-control">
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="foreign">Edit</button>
				</div>
			</form>
		</div>
		<div class="col-md-6">
		<h1>add local transaction history for user</h1>
			<form method="post" action="../include/usersettings.php">
				<div class="form-group">
					<label>Receiver Name</label>
					<input type="text" name="name" class="form-control" required>
					<input type="hidden" name="id" value="<?=$user_id?>">
					<input type="hidden" name="oldbal" value="<?=$acctbal?>">
				</div>
				<div class="form-group">
					<label>Receiver Bank Name</label>
					<input type="text" name="bank" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver Account Number</label>
					<input type="text" name="actnum" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver IBAN</label>
					<input type="text" name="iban" class="form-control" required>
				</div>
				<div class="form-group">
					<label>Receiver BIC (or SWIFT) Code</label>
					<input type="text" name="bic" class="form-control" required>
				</div>
				<div class="form-group">
					<label>enter amount </label>
					<input type="number" name="amt" class="form-control" required>
				</div>
				<div class="form-group">
					<label>transaction date </label>
					<input type="date" name="date" class="form-control" required>
				</div>
				<div class="form-group">
					<label>transaction type </label>
					<select name="ttype" id="" class="form-control">
						<option value="Debit">Debit</option>
						<option value="Credit">Credit</option>
					</select>
				</div>
				<div class="form-group">
					<label>Status </label>
					<select name="status" id="" class="form-control">
						<option value="1">1 (successful Transaction)</option>
						<option value="0">0 (failed transaction)</option>
					</select>
				</div>
				<div class="form-group">
					<button class="btn btn-success" name="local">Edit</button>
				</div>
			</form>
		</div>
	</div>
	<div class="row">
		<div class="col-md-6">
		<div class="form-group">
				<h1>Block/Unblock user transfers</h1>
			</div>
			<div class="form-group">
				<?php if($charge == 1){ ?>
				<a href="../include/blockuser2.php?id=<?=base64_encode($user_id)?>" class="btn btn-danger">block user transfers here</a>
				<?php }else{ ?>
				<a href="../include/unblockuser2.php?id=<?=base64_encode($user_id)?>" class="btn btn-success">unblock user transfers here</a>
				<?php } ?>
			</div>
		</div>
		<div class="col-md-6">
			<div class="form-group">
				<h1>Block/Unblock user login</h1>
			</div>
			<div class="form-group">
				<?php if($block == 1){ ?>
				<a href="../include/blockuser.php?id=<?=base64_encode($user_id)?>" class="btn btn-danger">block user here</a>
				<?php }else{ ?>
				<a href="../include/unblockuser.php?id=<?=base64_encode($user_id)?>" class="btn btn-success">unblock user here</a>
				<?php } ?>
			</div>
		</div>
	</div>
</div>
<div class="form-group">
    <?php
        if (isset($_GET['error'])) {?>
            <div class="alert alert-danger"><?=urldecode($_GET['error'])?></div>
        <?php }elseif(isset($_GET['success'])){?>
            <div class="alert alert-success"><?=urldecode($_GET['success'])?></div>
         <?php } ?>
</div>


<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.js"></script>
<script>

</script>
</body>
</html>