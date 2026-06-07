<?php

    require_once('../include/connection.php');
    
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $code = "DELETE FROM otp WHERE `id` = '$id'";
		$result = mysqli_query($connect, $code);
        header('location: admindashboard.php?success=deleted successfully');
    }else{
        header('location: ../index.php');
    }
			

?>