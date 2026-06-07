<?php require_once('../include/header3.php') ?>
	
	<div class="container login-box">
		<div class="col-md-6 col-md-push-3">
			<h3>Admin Login</h3><br><br>
				<form action="../include/loginsub.php" method="post">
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
						<button name="submit" class="btn btn-default btn-lg">Login</button>
						<p><a href="" class="btn btn-link pull-right" data-toggle="modal" data-target="#forgot" style="margin-top: -35px;font-size: 15px;">Forgot Password ?</a></p>
					</div>
				</form><br>
				<div>
					<h3> <a href="adminregister.php" class="btn btn-link">Register</a></h3>
				</div>				
			</div>		
	</div>



<div id="forgot" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <form action="../include/checkmail.php" method="POST">
        	<div class="form-group">
        		<label>ENTER YOUR EMAIL</label>
      			<input name="email" class="form-control" type="email">
        	</div>
        	<div class="form-group text-center">
        		<button class="btn btn-success" name="submit">SEND</button>
        	</div>
      	</form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>

<script type="text/javascript" src="assets/js/jquery-3.2.1.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.js"></script>
</body>
</html>