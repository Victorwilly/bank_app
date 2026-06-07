<?php require_once('../includes/header2.php');

	if (isset($_SESSION['bic'])) {
        $bic = $_SESSION['bic'];
        $name = $_SESSION['name'];
        $iban = $_SESSION['iban'];
        $amt = $_SESSION['amt'];
        // $doc = $_SESSION['doc'];
        $md = $_SESSION['md'];
        $bank = $_SESSION['bank'];
        $actnum = $_SESSION['actnum'];
        $address = $_SESSION['address'];

        $ref = "";
        for ($i=0; $i < 30; $i++) { 
            $ref .= $num[$i] = rand(0, 9);
        }
        
        $actbal2 = $_SESSION['actbal'] - $amt;
							
            $sql = "UPDATE `users` SET `actbal` = '$actbal2' WHERE `id` = '$id'";
            $result = mysqli_query($connect, $sql);
            if($result){
					
                $sql = "INSERT INTO transfers(userid, bic, name, iban, amt, bank, address, actnum, status, createddate, ttype)
                VALUES('$id', '$bic', '$name', '$iban', '$amt', '$bank', '$address', '$actnum', 1, '$md', 'Debit')";
                $result = mysqli_query($connect, $sql);	
                if($result){
                    // regemail($email, $fname, $num, $amt, $md);
                    unset($_SESSION["bic"]);
                    unset($_SESSION["name"]);
                    unset($_SESSION["iban"]);
                    unset($_SESSION["amt"]);
                    // unset($_SESSION["doc"]);
                    unset($_SESSION["md"]);
                    unset($_SESSION["actbal"]);
                    unset($_SESSION["bank"]);
                    unset($_SESSION["actnum"]);
                    unset($_SESSION["address"]);
                    
                    $_SESSION['id'] = $id;
                }
					
            }else{
                $error = urlencode("error completing operation");
                header("location: ../ftransfers?error=".$error);
                return false;
            }
        		
		
	}else{
        echo '<script>window.location.href="index"</script>';
        return false;
	}

	
	function regemail($email, $name, $act, $amt, $time){
		$to = $email;
		$subject = "Successful Transaction";
		
		$mailcontent = "Acmestrust\n\nGood day... \nYour transaction was incomplete...\nSee transaction details below\n\nReceiver Account:".$name."\nReceiver Account No:".$act."\nAMount Sent:".$amt."\nTime Sent:".$time."";

		$headers = "MIME-Version: 1.0" . "\r\n";
		$headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";
		
		$headers .= 'From: <support@acmestrust.com>' . "\r\n";
		
		$sent = mail($to,$subject,$mailcontent,$headers);
		if($sent){
			return false;
		}else{
			return false;
		}
	}
?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Transfers</h3>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="white_card_body">
                                <h5>Transaction Completed</h5>
                                <div class="exchange_widget">
                                    <div class="text-center">
                                        <p id="s1"><b><span style="font-size: 35px;">&#10003;</span></b></p>
                                    </div>
                                    <div class="alert alert-success text-center">
                                        <!-- <p>The transfer request was succesful.</p> -->
                                        <p>Do not initiate this transaction again until you have received a receipt of your transaction in your email. Plesase be patient...</p>
                                        <p>For more contact: <a href="mailto">info@</a></p>
                                    </div>
                                    <!-- <div>
                                        <p><span>&#8709;</span> Amount: $<?=$amt?></p><br>
                                        <p><span>&#8709;</span> Reference: <?=$ref?></p><br>
                                        <p><span>&#8709;</span> Date: <?=$md?></p><br>
                                        <p><span>&#8709;</span> Status: Successfull</p><br>
                                    </div> -->
                                    <a href="index" class="btn btn-primary">Go back home</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2"></div>
                </div>
            </div>
        </div>

        
    </section>


    

    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>

    <script src="js/jquery1-3.4.1.min.js"></script>

    <script src="js/popper1.min.js"></script>

    <script src="js/bootstrap1.min.js"></script>

    <script src="js/metisMenu.js"></script>

    <script src="vendors/count_up/jquery.waypoints.min.js"></script>

    <script src="vendors/chartlist/Chart.min.js"></script>

    <script src="vendors/count_up/jquery.counterup.min.js"></script>

    <script src="vendors/niceselect/js/jquery.nice-select.min.js"></script>

    <script src="vendors/owl_carousel/js/owl.carousel.min.js"></script>

    <script src="vendors/datatable/js/jquery.dataTables.min.js"></script>
    <script src="vendors/datatable/js/dataTables.responsive.min.js"></script>
    <script src="vendors/datatable/js/dataTables.buttons.min.js"></script>
    <script src="vendors/datatable/js/buttons.flash.min.js"></script>
    <script src="vendors/datatable/js/jszip.min.js"></script>
    <script src="vendors/datatable/js/pdfmake.min.js"></script>
    <script src="vendors/datatable/js/vfs_fonts.js"></script>
    <script src="vendors/datatable/js/buttons.html5.min.js"></script>
    <script src="vendors/datatable/js/buttons.print.min.js"></script>

    <script src="vendors/datepicker/datepicker.js"></script>
    <script src="vendors/datepicker/datepicker.en.js"></script>
    <script src="vendors/datepicker/datepicker.custom.js"></script>
    <script src="js/chart.min.js"></script>
    <script src="vendors/chartjs/roundedBar.min.js"></script>

    <script src="vendors/progressbar/jquery.barfiller.js"></script>

    <script src="vendors/tagsinput/tagsinput.js"></script>

    <script src="js/custom.js"></script>
</body>
</html>