<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row">
                    <div class="col-12">
                        <div class="page_title_box d-flex flex-wrap align-items-center justify-content-between">
                            <div class="page_title_left d-flex align-items-center">
                                <h3 class="mb-0">Transaction History</h3>
                            </div>
                        </div>
                    </div>
                </div><br><br>
                <div class="row">
                    <div class="col-lg-12">
                        <h4>Withdrawal History</h4>
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_body">
                                <table class="table">
                                    <tr>
                                        <th>Name</th>
                                        <th>Acount</th>
                                        <th>Bank</th>
                                        <th>Amount</th>
                                        <th>Timestamp</th>
                                    </tr>

                                    <?php 
                                        $local = "SELECT * FROM withdraw WHERE email = '$email'";
                                        $localres = mysqli_query($connect, $local);
                                        if(mysqli_num_rows($localres) > 0){ 
                                            while($localans = mysqli_fetch_assoc($localres)){ 
                                    ?>

                                                <tr>
                                                    <td><?=$localans['name']?></td>
                                                    <td><?=$localans['account']?></td>
                                                    <td><?=$localans['bank']?></td>
                                                    <td><?=$localans['amount']?></td>
                                                    <td><?=$localans['createddate']?></td>
                                                </tr>
                                            <?php } ?>
                                    <?php }else{ ?>
                                        <tr>
                                            <td>no withdrawal history yet...</td>
                                        </tr>
                                    <?php } ?>
                                </table>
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

    <script src="vendors/text_editor/summernote-bs4.js"></script>
    <script src="vendors/am_chart/amcharts.js"></script>

    <script src="vendors/scroll/perfect-scrollbar.min.js"></script>
    <script src="vendors/scroll/scrollable-custom.js"></script>
    <script src="js/custom.js"></script>
</body>

<!-- Mirrored from demo.dashboardpack.com/cryptocurrency-html/Request.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 02 Apr 2023 23:00:58 GMT -->

</html>