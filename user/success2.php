<?php
require_once('../includes/header2.php');

// Make sure required session values exist
if (!isset($_SESSION['bank'], $_SESSION['name'], $_SESSION['amt'], $_SESSION['md'], $_SESSION['actbal'], $_SESSION['actnum'], $_SESSION['address'])) {
    header("Location: index");
    exit;
}

// Retrieve and sanitize session values
$name    = $_SESSION['name'];
$amt     = floatval($_SESSION['amt']);
$md      = $_SESSION['md'];
$bank    = $_SESSION['bank'];
$actnum  = $_SESSION['actnum'];
$address = $_SESSION['address'];
$oldActbal = floatval($_SESSION['actbal']);

// Generate a random 30-digit reference number
$ref = '';
for ($i = 0; $i < 30; $i++) {
    $ref .= mt_rand(0, 9);
}

// Calculate the new account balance
$newActbal = $oldActbal - $amt;

// Update user's account balance using a prepared statement
$updateStmt = $connect->prepare("UPDATE users SET actbal = ? WHERE id = ?");
if (!$updateStmt) {
    $error = urlencode("Database error: " . $connect->error);
    header("location: ../ltransfers?error=" . $error);
    exit;
}
$updateStmt->bind_param("di", $newActbal, $id);
if (!$updateStmt->execute()) {
    $error = urlencode("Error updating account balance.");
    header("location: ../ltransfers?error=" . $error);
    exit;
}
$updateStmt->close();

// Insert local transfer transaction
$insertStmt = $connect->prepare("INSERT INTO localtransfers(userid, name, amt, bank, address, actnum, status, createddate, ttype) VALUES(?, ?, ?, ?, ?, ?, 1, ?, 'Debit')");
if (!$insertStmt) {
    $error = urlencode("Database error: " . $connect->error);
    header("location: ../ltransfers?error=" . $error);
    exit;
}
$insertStmt->bind_param("isdsiss", $id, $name, $amt, $bank, $address, $actnum, $md);
if (!$insertStmt->execute()) {
    $error = urlencode("Error inserting transaction.");
    header("location: ../ltransfers?error=" . $error);
    exit;
}
$insertStmt->close();

// Optionally, send a receipt email (you can uncomment and adjust regemail() if needed)
// regemail($email, $name, $actnum, $amt, $md);

// Unset transaction-related session variables so the user can’t resubmit
unset($_SESSION["bic"], $_SESSION["name"], $_SESSION["iban"], $_SESSION["amt"], $_SESSION["md"], $_SESSION["actbal"], $_SESSION["bank"], $_SESSION["actnum"], $_SESSION["address"]);

// (Optionally, re-set the session id to ensure continuity)
$_SESSION['id'] = $id;

// Optionally, you can store the reference in session for later display
$_SESSION['trans_ref'] = $ref;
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
                                <p>Please do not initiate this transaction again until you have received a receipt in your email. Please be patient...</p>
                                <p>For more help, contact: <a href="mailto:support@acmestrust.com" target="_blank">support@acmestrust.com</a></p>
                            </div>
                            <!-- Optionally, you can display transaction details below -->
                            <!--
                            <div>
                                <p><strong>Amount:</strong> <?= htmlspecialchars($amt) ?></p>
                                <p><strong>Reference:</strong> <?= htmlspecialchars($ref) ?></p>
                                <p><strong>Date:</strong> <?= htmlspecialchars($md) ?></p>
                                <p><strong>Status:</strong> Successful</p>
                            </div>
                            -->
                            <a href="index" class="btn btn-primary">Go back home</a>
                        </div>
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

<!-- JavaScript Files -->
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

<?php
// Optional: Function to send a receipt email. Adjust the content as necessary.
function regemail($email, $name, $actnum, $amt, $time) {
    $to = $email;
    $subject = "Successful Transaction";
    $mailcontent = "Acmestrust\n\nGood day,\nYour transaction has been completed successfully.\n\nTransaction Details:\nReceiver: " . $name . "\nReceiver Account No: " . $actnum . "\nAmount Sent: " . $amt . "\nTime Sent: " . $time;
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/plain;charset=UTF-8\r\n";
    $headers .= "From: <support@acmestrust.com>\r\n";
    
    // You can implement more robust error checking for mail() as needed
    mail($to, $subject, $mailcontent, $headers);
}
?>





<!--	if (isset($_SESSION['bank'])) {-->
<!--        $name = $_SESSION['name'];-->
<!--        $amt = $_SESSION['amt'];-->
<!--        $md = $_SESSION['md'];-->
<!--        $bank = $_SESSION['bank'];-->
<!--        $actnum = $_SESSION['actnum'];-->
<!--        $address = $_SESSION['address'];-->

<!--        $ref = "";-->
<!--        for ($i=0; $i < 30; $i++) { -->
<!--            $ref .= $num[$i] = rand(0, 9);-->
<!--        }-->
        
<!--        $actbal2 = $_SESSION['actbal'] - $amt;-->
							
<!--            $sql = "UPDATE `users` SET `actbal` = '$actbal2' WHERE `id` = '$id'";-->
<!--            $result = mysqli_query($connect, $sql);-->
<!--            if($result){-->
					
<!--                $sql = "INSERT INTO localtransfers(userid, name, amt, bank, address, actnum, status, createddate, ttype)-->
<!--                VALUES('$id', '$name', '$amt', '$bank', '$address', '$actnum', 1, '$md', 'Debit')";-->
<!--                $result = mysqli_query($connect, $sql);	-->
<!--                if($result){-->
                    // regemail($email, $fname, $num, $amt, $md);
<!--                    unset($_SESSION["bic"]);-->
<!--                    unset($_SESSION["name"]);-->
<!--                    unset($_SESSION["iban"]);-->
<!--                    unset($_SESSION["amt"]);-->
<!--                    unset($_SESSION["md"]);-->
<!--                    unset($_SESSION["actbal"]);-->
<!--                    unset($_SESSION["bank"]);-->
<!--                    unset($_SESSION["actnum"]);-->
<!--                    unset($_SESSION["address"]);-->
                    
<!--                    $_SESSION['id'] = $id;-->
<!--                }-->
					
<!--            }else{-->
<!--                $error = urlencode("error completing operation");-->
<!--                header("location: ../ltransfers?error=".$error);-->
<!--                return false;-->
<!--            }-->
        		
		
<!--	}else{-->
<!--        echo '<script>window.location.href="index"</script>';-->
<!--        return false;-->
<!--	}-->

	
<!--	function regemail($email, $name, $act, $amt, $time){-->
<!--		$to = $email;-->
<!--		$subject = "Successful Transaction";-->
		
<!--		$mailcontent = "Acmestrust\n\nGood day... \nYour transaction was incomplete...\nSee transaction details below\n\nReceiver Account:".$name."\nReceiver Account No:".$act."\nAMount Sent:".$amt."\nTime Sent:".$time."";-->

<!--		$headers = "MIME-Version: 1.0" . "\r\n";-->
<!--		$headers .= "Content-type:text/plain;charset=UTF-8" . "\r\n";-->
		
<!--		$headers .= 'From: <support@acmestrust.com>' . "\r\n";-->
		
<!--		$sent = mail($to,$subject,$mailcontent,$headers);-->
<!--		if($sent){-->
<!--			return false;-->
<!--		}else{-->
<!--			return false;-->
<!--		}-->
<!--	}-->
<!--?>-->

<!--        <div class="main_content_iner overly_inner ">-->
<!--            <div class="container-fluid p-0 ">-->

<!--                <div class="row">-->
<!--                    <div class="col-xl-2"></div>-->
<!--                    <div class="col-xl-8">-->
<!--                        <div class="white_card card_height_100 mb_30">-->
<!--                            <div class="white_card_header">-->
<!--                                <div class="box_header m-0">-->
<!--                                    <div class="main-title">-->
<!--                                        <h3 class="m-0">Transfers</h3>-->
<!--                                    </div>-->
                                   
<!--                                </div>-->
<!--                            </div>-->
<!--                            <div class="white_card_body">-->
<!--                                <h5>Transaction Completed</h5>-->
<!--                                <div class="exchange_widget">-->
<!--                                    <div class="text-center">-->
<!--                                        <p id="s1"><b><span>&#10003;</span></b></p>-->
<!--                                    </div>-->
<!--                                    <div class="alert alert-success text-center">-->
                                        <!-- <p>The transfer request was succesful.</p> -->
<!--                                        <p>Do not initiate this transaction again until you have received a receipt of your transaction in your email. Plesase be patient...</p>-->
<!--                                        <p>For more contact: <a href="mailto:support@acmestrust.com" target="_blank">support@acmestrust.com</a></p>-->
<!--                                    </div>-->
                                    <!-- <div>
<!--                                        <p><span>&#8709;</span> Amount: $<?=$amt?></p><br>-->
<!--                                        <p><span>&#8709;</span> Reference: <?=$ref?></p><br>-->
<!--                                        <p><span>&#8709;</span> Date: <?=$md?></p><br>-->
<!--                                        <p><span>&#8709;</span> Status: Successfull</p><br>-->
<!--                                    </div> -->-->
<!--                                    <a href="index" class="btn btn-primary">Go back home</a>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                    <div class="col-xl-2"></div>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->

        
<!--    </section>-->


    

<!--    <div id="back-top" style="display: none;">-->
<!--        <a title="Go to Top" href="#">-->
<!--            <i class="ti-angle-up"></i>-->
<!--        </a>-->
<!--    </div>-->

<!--    <script src="js/jquery1-3.4.1.min.js"></script>-->

<!--    <script src="js/popper1.min.js"></script>-->

<!--    <script src="js/bootstrap1.min.js"></script>-->

<!--    <script src="js/metisMenu.js"></script>-->

<!--    <script src="vendors/count_up/jquery.waypoints.min.js"></script>-->

<!--    <script src="vendors/chartlist/Chart.min.js"></script>-->

<!--    <script src="vendors/count_up/jquery.counterup.min.js"></script>-->

<!--    <script src="vendors/niceselect/js/jquery.nice-select.min.js"></script>-->

<!--    <script src="vendors/owl_carousel/js/owl.carousel.min.js"></script>-->

<!--    <script src="vendors/datatable/js/jquery.dataTables.min.js"></script>-->
<!--    <script src="vendors/datatable/js/dataTables.responsive.min.js"></script>-->
<!--    <script src="vendors/datatable/js/dataTables.buttons.min.js"></script>-->
<!--    <script src="vendors/datatable/js/buttons.flash.min.js"></script>-->
<!--    <script src="vendors/datatable/js/jszip.min.js"></script>-->
<!--    <script src="vendors/datatable/js/pdfmake.min.js"></script>-->
<!--    <script src="vendors/datatable/js/vfs_fonts.js"></script>-->
<!--    <script src="vendors/datatable/js/buttons.html5.min.js"></script>-->
<!--    <script src="vendors/datatable/js/buttons.print.min.js"></script>-->

<!--    <script src="vendors/datepicker/datepicker.js"></script>-->
<!--    <script src="vendors/datepicker/datepicker.en.js"></script>-->
<!--    <script src="vendors/datepicker/datepicker.custom.js"></script>-->
<!--    <script src="js/chart.min.js"></script>-->
<!--    <script src="vendors/chartjs/roundedBar.min.js"></script>-->

<!--    <script src="vendors/progressbar/jquery.barfiller.js"></script>-->

<!--    <script src="vendors/tagsinput/tagsinput.js"></script>-->

<!--    <script src="js/custom.js"></script>-->
<!--</body>-->
<!--</html>-->