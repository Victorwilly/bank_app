<?php require_once('../includes/header2.php') ?>

        <div class="main_content_iner overly_inner ">
            <div class="container-fluid p-0 ">

                <div class="row ">

                    <div class="col-xl-2"></div>
                    <div class="col-xl-8">
                        <div class="white_card card_height_100 mb_30">
                            <div class="white_card_header">
                                <div class="box_header m-0">
                                    <div class="main-title">
                                        <h3 class="m-0">Apply For Loan</h3>
                                    </div>

                                </div>
                            </div>
                            <div class="white_card_body">
                                <div class="exchange_widget">
                                    <form name="myform" class="currency_validate" action="../includes/loan" method="POST">
                                       
                                        <div class="form-group">
                                            <label class="form-label">Name:</label>
                                            <div class="input-group ">

                                                <input type="text" name="fname" class="form-control"
                                                    placeholder="Your Name" value="<?=$fullname?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Email:</label>
                                            <div class="input-group ">

                                                <input type="text" name="email" class="form-control"
                                                    placeholder="Your Email"  value="<?=$email?>" required>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Phone Number:</label>
                                            <div class="input-group">

                                                <input type="text" name="number" class="form-control"
                                                    placeholder="phone"  value="<?=$phone1?>" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">DOB:</label>
                                            <div class="input-group">

                                                <input type="date" name="dob" class="form-control"
                                                    placeholder="Date Of Birth" required>
                                            </div>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Marital Status:</label>
                                            <div class="input-group ">
                                                <select name="status" class="form-control nice_Select">
                                                    <option data-display="Single" value="single">SINGLE</option>
                                                    <option value="married">MARRIED</option>
                                                    <option value="divorced">DIVORCED</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Gender:</label>
                                            <div class="input-group ">
                                                <select name="gender" class="form-control nice_Select">
                                                    <option data-display="MALE" value="male">MALE</option>
                                                    <option value="female">FEMALE</option>
                                                  
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Spouse(Optional):</label>
                                            <div class="input-group">

                                                <input type="text" name="sname" class="form-control"
                                                    placeholder="Spouse" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Father's Name:</label>
                                            <div class="input-group">

                                                <input type="text" name="pname" class="form-control"
                                                    placeholder="Enter Father's Name" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Mother's Name:</label>
                                            <div class="input-group">

                                                <input type="text" name="mname" class="form-control"
                                                    placeholder="Enter Mothers's Name" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Nationality:</label>
                                            <div class="input-group">

                                                <input type="text" name="nation" class="form-control"
                                                    placeholder="Nationality" required>
                                            </div>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Zip Code:</label>
                                            <div class="input-group">

                                                <input type="text" name="zip" class="form-control"
                                                    placeholder="Zip-code" required>
                                            </div>
                                            
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Occupation:</label>
                                            <div class="input-group">

                                                <input type="text" name="occ" class="form-control"
                                                    placeholder="Occupation" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">Monthly Income (USD):</label>
                                            <div class="input-group">

                                                <input type="text" name="mon" class="form-control"
                                                    placeholder="Income" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">State:</label>
                                            <div class="input-group">

                                                <input type="text" name="state" class="form-control"
                                                    placeholder="Enter State" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">City:</label>
                                            <div class="input-group">

                                                <input type="text" name="city" class="form-control"
                                                    placeholder="Enter City" required>
                                            </div>
                                            
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">House Address:</label>
                                            <div class="input-group">

                                                <input type="text" name="add" class="form-control"
                                                    placeholder="Address" required>
                                            </div>
                                            
                                        </div>


                                       <div class="form-group">
                                            <label class="form-label">Loan Amount:</label>
                                            <div class="input-group mb-3">
                                                <div class="input-group-text">
                                                    <span class="">$</span>
                                                </div>
                                                <input type="text" class="form-control" aria-label="Amount (to the nearest dollar)" name="amt" required>
                                                <div class="input-group-text">
                                                    <span class="">.00</span>
                                                </div>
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
                                        
                                        <button type="submit" name="loan" class="btn_1 w-100">SEND</button>
                                    </form>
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