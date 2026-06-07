<?php require_once('../include/header3.php') ?>
	
<div class="container register-box">
		<div class="col-md-6 col-md-push-3">
			<h3>Register Here</h3><br><br>
				<form action="../include/registersub.php" method="post">
					<div class="form-group">
						<?php
							if (isset($_GET['error'])) {?>
								<div class="alert alert-danger"><?=urldecode($_GET['error'])?></div>
							<?php }elseif(isset($_GET['success'])){?>
								<div class="alert alert-success"><?=urldecode($_GET['success'])?></div>
							 <?php } ?>
					</div>
					<div class="form-group">
						<label>Email</label>
						<input type="email" name="email" class="form-control" required="">
					</div>
					<div class="form-group">
						<label>password</label>
						<input type="password" name="password" class="form-control" required="">
					</div>
					<div class="form-group">
						<input type="submit" name="submit" value="Register" class="btn btn-primary">
						<a href="adminlogin.php" class="btn btn-link pull-right" style="margin-top: 10px;">Login</a>
					</div>
				</form><br>							
			</div>
	</div>



<script type="text/javascript" src="../assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="../assets/js/bootstrap.js"></script>
</body>
</html>