<!DOCTYPE html>
<html>
<head>
	<title>Acmestrust</title>
	<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
</head>
<body>



<div class="container" style="margin-top: 100px;">
		<div class="row">
			<div class="col-md-6 col-md-push-3">
			<h3>Password Recovery</h3>
				<form action="../include/passwordsub.php" method="post">
					<div class="form-group">
						<label>Enter New password</label>
						<input type="password" name="password" class="form-control">
						<input type="hidden" value="<?php echo $_GET['email'] ?>" name="email">
					</div>
					<div class="form-group">
						<input type="submit" name="submit" value="Submit" class="btn btn-primary">
					</div>

					<div class="form-group">
						<?php
							if (isset($_GET['error'])) {?>
								<div class="alert alert-danger"><?=urldecode($_GET['error'])?></div>
							<?php }elseif(isset($_GET['success'])){?>
								<div class="alert alert-success"><?=urldecode($_GET['success'])?></div>
							 <?php } ?>
					</div>
				</form>
			</div>
		</div>
	</div>




<script type="text/javascript" src="../assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</body>
</html>