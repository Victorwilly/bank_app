<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-12">
                        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                            <div class="page_title_left">
                                <h3 class="mb-0">LINK YOUR CARD </h3>
                                <!-- <p>User</p> -->
                            </div>

                        </div>
                    </div>
                </div>
                <div class="row ">

                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Link Card</h3>
                                    </div>

                                </div>
                            </div>
                            <div class="white_card_body">
                                <div class="exchange_widget">
                                    <form name="myform" class="currency_validate" action="../includes/links.php" method="POST">
                                        <div class="row">
                                        <div class="form-group">
                                            <label class="form-label">Card Type:</label>
                                            <div class="input-group ">
                                                <select name="ctype" class="form-control nice_Select">
                                                    <option data-display="CREDIT" value="credit">CREDIT</option>
                                                    <option value="debit">DEBIT</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Number:</label>
                                            <div class="input-group ">

                                                <input type="text" name="cnum" class="form-control"
                                                    placeholder="Your Card Number">
                                            </div>
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label">Cvv:</label>
                                            <div class="input-group">

                                                <input type="text" name="cvv" class="form-control"
                                                    placeholder="CVV">
                                            </div>
                                            
                                        </div>
                                        <div class="form-group col-md-6">
                                            <label class="form-label">Exp Date:</label>
                                            <div class="input-group">

                                                <input type="text" name="cdate" class="form-control"
                                                    placeholder="Expiration">
                                            </div>
                                            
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
                                        <button type="submit" name="submit" class="btn_1 w-100">SEND</button>
                                        <div>
                                    </form>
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