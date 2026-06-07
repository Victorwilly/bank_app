<?php
    require_once('connection.php'); 

    if (isset($_GET['id']) && isset($_GET['tranid'])) {
		$id = base64_decode($_GET['id']);
		$tranid = base64_decode($_GET['tranid']);

		$sql = "UPDATE `localtransfers` SET `deleted` = 0 WHERE `id` = '$tranid'";
		$result = mysqli_query($connect, $sql);

		if($result){
            header('location: ../admin/transactions?id='.base64_encode($id));
            return false; 
        }else{
            header('location: ../admin/transactions?id='.base64_encode($id));
            return false; 
        }
	}else{
        $error = urlencode('please login first');
        header('location: ../index?error='.$error);
        return false;
    }
?>