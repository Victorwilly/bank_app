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
							<li><a href="../include/adminlogoutsub">Logout</a></li>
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
		$phone = $row['phone1'];
		$photo = $row['photo'];
	}
?> 
	<div class="row">
		<div class="col-md-6">
            <h3>UPDATE CLIENT'S DETAILS</h3>
            <img src="../include/uploads/<?=$photo?>" alt="" width="300" height="300">
            <form action="../include/addcust2" method="POST" enctype="multipart/form-data">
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
                    <input type="text" name="fname" class="form-control" required value="<?=$firstname?>">
                    <input type="hidden" name="id" value="<?=$user_id?>">
                </div>
                    <div class="form-group">
                    <label>Last Name:</label>
                    <input type="text" name="lname" class="form-control" required value="<?=$lastname?>">
                </div>
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" class="form-control" required value="<?=$email?>">
                </div>
                <div class="form-group">
                    <label>Account Balance:</label>
                    <input type="number" name="actbal" class="form-control" required value="<?=$acctbal?>">
                </div>
                <div class="form-group">
                    <label>Phone Number 1:</label>
                    <input type="text" name="phone1" class="form-control" required value="<?=$phone?>">
                </div>
                <div class="form-group">
                    <label>Display Picture:</label>
                    <input type="file" name="file" class="form-control" value="<?=$photo?>">
                </div>
                <div class="form-group">
                    <button name="edit1" class="btn btn-success btn-lg">submit</button>
                </div>
            </form>
		</div>
        <div class="col-md-6">
            <h3>UPDATE CLIENT'S PASSWORD</h3>
            <form action="../include/addcust2" method="POST">
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" class="form-control" required>
                    <input type="hidden" name="id" value="<?=$user_id?>">
                </div>
                <div class="form-group">
                    <button name="edit2" class="btn btn-success btn-lg">submit</button>
                </div>
            </form>
		</div>
	</div>
</div>


<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.js"></script>
<script>

</script>
</body>
</html>