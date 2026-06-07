<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row ">

                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header">
                                    <div class="main-title">
                                        <h3>Transaction Receipt</h3>
                                    </div>
                                </div>
                            </div>
                            <div class="white_card_body">
                                <div class="exchange_widget">
                                    <?php 
                                        $tid = $_GET['tid'];
                                        $local = "SELECT * FROM withdraw WHERE id = '$tid'";
                                        $localres = mysqli_query($connect, $local);
                                        $localrow = mysqli_fetch_assoc($localres);
                                    ?>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Receiver Name:</b></p>
                                                <p style="color: black"><?=$localrow['name']?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Receiver Bank Name:</b></p>
                                                <p style="color: black"><?=$localrow['bank']?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Receiver Account Number:</b></p>
                                                <p style="color: black"><?=$localrow['account']?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Amount Paid:</b></p>
                                                <p style="color: black"><?=number_format($localrow['amount'])?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Receiver IBAN:</b></p>
                                                <p style="color: black"><?=$localrow['iban']?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Receiver SWIFT Code:</b></p>
                                                <p style="color: black"><?=$localrow['bic']?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Transaction Status:</b></p>
                                                <?php if($localrow['status'] == 0){ ?>
                                                    <p style="color: red; font-weight: bold">Failed</p>
                                                <?php }else{ ?>
                                                    <p style="color: green; font-weight: bold;">Successful</p>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row mt-4">
                                        <div class="col-md-12">
                                            <div class="d-flex justify-content-between">
                                                <p style="color: black;"><b>Transaction Time:</b></p>
                                                <p style="color: black;"><?=$localrow['createddate']?></p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-2"></div>
                </div>
            </div>

        </div>
        </div>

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