<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <?php
                if($status == 'Active'){
            ?>
            <div class="container-fluid p-0 ">
                <div class="row">
                    <div class="col-12">
                        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                            <div class="page_title_left">
                                <h3 class="mb-0">Active Card </h3>
                                <!-- <p>User</p> -->
                            </div>

                        </div>
                    </div>
                </div>
                <div class="container-fluid">
                <div class="row mt-5">
                    <div class="col-xl-4">
                        <div class="mycard">
                            <div class="c1 d-flex justify-content-between align-items-center">
                                <div class="logo">
                                    <img src="img/logo/acmlogo.jpeg" alt="ACM" width="40" />
                                </div>
                                <i class="fa fa-wifi"></i>
                            </div>
                            <div class="c2 mt-4">
                                <p class="num">456.................0041</p>
                                <p class="name mt-2"><?=$fullname?></p>
                            </div>
                            <div class="c1 d-flex justify-content-between align-items-center mt-4">
                                <div>
                                    <p>expiry date</p>
                                    <p class="date">05/26</p>
                                </div>
                                <div>
                                    <p>cvv</p>
                                    <p class="cvv">553</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                </div>
                            
                <!--<div class="row mt-5">-->
                <!--    <div class="col-xl-12">-->
                <!--        <div class="limit">-->
                <!--            <div class="l1 d-flex justify-content-between">-->
                <!--                <p class="daily">Daily Limit</p>-->
                <!--                <p>35%</p>-->
                <!--            </div>-->
                <!--            <div class="l2">-->
                <!--                <div class="progress">-->
                <!--                    <div class="progress-bar bg-success" style="width:35%"></div>-->
                <!--                </div> -->
                <!--            </div>-->
                <!--            <div class="l3">-->
                <!--                <p>%350.00 used from $5000 limit</p>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="row mt-5">-->
                <!--    <div class="col-xl-12">-->
                <!--        <div class="mysend d-flex justify-content-between">-->
                <!--            <p class="visa">VISA</p>-->
                <!--            <p class="price">$<?=number_format($actbal)?> <span class="fa fa-caret-down"></span></p>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
                <!--<div class="row mt-5">-->
                <!--    <div class="col-xl-12">-->
                <!--        <div class="mylogo d-flex gap-5">-->
                <!--            <img src="img/ama.png" class="img-fluid" alt="">-->
                <!--            <img src="img/apple.jpg" class="img-fluid" alt="">-->
                <!--            <img src="img/google.png" class="img-fluid" alt="">-->
                <!--            <img src="img/net.png" class="img-fluid" alt="">-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
            </div>
            <?php }else{ ?>
            <div class="container-fluid p-0 ">
                <div class="white_card_header">
                    <div class="box_header m-0">
                        <div class="main-title">
                            <h3 class="m-0">Active Card</h3>
                        </div>                                   
                    </div>
                </div>
                <div class="white_card_body text-center dormant">
                    <p>&#128577;</p>
                    <p>Good day <b><?=$fullname?>, your account has been flagged as a dormant account and will not be able to carry out any transaction. please kindly contact support for instructions on how to reactivate your account. Thank you.</b></p><br>
                    <p><a href="mailto:support@acmestrust.com">support@acmestrust.com</a></p>
                </div>
            </div>
            <?php } ?>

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