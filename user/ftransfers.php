<?php require_once('../includes/header2.php');
    $_SESSION['actbal'] = $actbal;
?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <?php
                            if($status == 'Active'){
                        ?>
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Foreign Transfer</h3>
                                    </div>
                                   
                                </div>
                            </div>
                            <div class="white_card_body">
                                <h5 class="text-center">Transaction Initialization</h5>
                                <div class="exchange_widget">
                                    <form name="myform" class="currency_validate" action="../includes/transfer" method="POST">
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary Name:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="name" class="form-control"
                                                    placeholder="Beneficiary Name">
                                                <input type="hidden" name="actbal" value="<?=$actbal?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary IBAN:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="iban" class="form-control"
                                                    placeholder="Beneficiary IBAN">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary Bank Name:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="bank" class="form-control"
                                                    placeholder="Beneficiary Bank Name">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary Account Number:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="actnum" class="form-control"
                                                    placeholder="Beneficiary Account Number">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary BIC (or SWIFT) Code:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="bic" class="form-control"
                                                    placeholder="Beneficiary BIC (or SWIFT) Code">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Beneficiary Bank Address:</label>
                                            <div class="input-group ">
                                                
                                                <input type="text" required name="address" class="form-control"
                                                    placeholder="Beneficiary Bank Address">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Enter your amount</label>
                                            <div class="input-group">
                                               
                                                <input type="number" required name="amt" class="form-control"
                                                    placeholder="12500 USD">
                                            </div>
                                            <!-- <div class="d-flex justify-content-between mt-3">
                                                <p class="mb-0">Monthly Limit</p>
                                                <h6 class="mb-0">$49750</h6>
                                            </div> -->
                                        </div>
                                        <div class="form-group">
                                            <?php if(isset($_GET['error'])){ ?>
                                                <div class="alert alert-danger">
                                                    <?=urldecode($_GET['error'])?>
                                                </div>
                                            <?php } elseif(isset($_GET['success'])){ ?>
                                                <div class="alert alert-success">
                                                    <?=urldecode($_GET['success'])?>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <button type="submit" name="continue" class="btn_1 w-100">SEND</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php }elseif($active == 'Restricted'){ ?>
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Foreign Transfer</h3>
                                    </div>                                   
                                </div>
                            </div>
                            <div class="white_card_body text-center dormant">
                                <p>&#128577;</p>
                                <p>Good day <b><?=$fullname?>, your account has been flagged as restricted account and will not be able to carry out any foreign transaction. please kindly contact support for instructions on how to reactivate your account. Thank you.</b></p><br>
                                <p><a href="mailto:support@acmestrust.com">support@acmestrust.com</a></p>
                            </div>
                        <?php }else{ ?>
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Foreign Transfer</h3>
                                    </div>                                   
                                </div>
                            </div>
                            <div class="white_card_body text-center dormant">
                                <p>&#128577;</p>
                                <p>Good day <b><?=$fullname?>, your account has been flagged as a dormant account and will not be able to carry out any transaction. please kindly contact support for instructions on how to reactivate your account. Thank you.</b></p><br>
                                <p><a href="mailto:support@acmestrust.com">support@acmestrust.com</a></p>
                            </div>
                        <?php } ?>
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

<!-- Mirrored from demo.dashboardpack.com/cryptocurrency-html/empty_page.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 02 Apr 2023 23:01:14 GMT -->

</html>