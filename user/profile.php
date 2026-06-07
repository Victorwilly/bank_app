<?php 
    require_once('../includes/header2.php');

    $now = date("His");
    $now = intval($now);

    $monstart = '240000';
    $monstart = intval($monstart);

    $monend = '115900';
    $monend = intval($monend);

    $affstart = '120000';
    $affstart = intval($affstart);

    $affend = '185900';
    $affend = intval($affend);

    $evestart = '190000';
    $evestart = intval($evestart);

    $eveend = '235900';
    $eveend = intval($eveend);

    if($now >= $monstart || $now <= $monend){
        $greet = 'Good Morning';
    }elseif($now >= $affstart || $now <= $affend){
        $greet = 'Good Afternoon';
    }elseif($now >= $evestart || $now <= $eveend){
        $greet = 'Good Night';
    }
?>


<div class="row mt-3">
    
    <div class="col-xl-4">
        
           <div class="p-2">
            <div class="card custom-card">
                <div class="card-header"><img class="img-fluid" src="img/profilebox/2.jpg" alt=""
                        data-original-title="" title=""></div>
                <div class="card-profile"><img class="rounded-circle" src="../include/uploads/<?=$photo?>" alt=""
                        data-original-title="" title=""></div>
                <!-- <ul class="card-social">
                    <li><a href="#" data-original-title="" title=""><i class="fab fa-facebook-f"></i></a>
                    </li>
                    <li><a href="#" data-original-title="" title=""><i class="fab fa-google-plus-g"></i></a>
                    </li>
                    <li><a href="#" data-original-title="" title=""><i class="fab fa-twitter"></i></a></li>
                    <li><a href="#" data-original-title="" title=""><i class="fab fa-instagram"></i></a>
                    </li>
                    <li><a href="#" data-original-title="" title=""><i class="fas fa-rss"></i></a></li>
                </ul> -->
                <div class="text-center profile-details mt-3">
                    <h4><?=$greet?></h4>
                    <p><?=$fullname?></p>
                </div>
                <div class="text-center profile-details mt-5">
                    <p style="font-weight: bold; color: #000;">ACCOUNT LOGGED FROM:</p><br>
                    <p style="font-size: 20px; color: #000;"><span class="fas fa-desktop"></span> <?=$_SERVER['REMOTE_ADDR']?></p>
                </div>
                
            </div>
           </div>
        
    </div>
    <div class="col-xl-8">
        <div class="white_card card_height_100 mb_30">
            <div class="white_card_header">
                <!-- <div class="box_header m-0">
                    <div class="main-title">
                        <h3 class="m-0">Your Details</h3>
                    </div>

                </div> -->
            </div>
            <div class="white_card_body">
                <div class="row justify-content-center mb_30  ">
                    <div class="col-12 text-center">
                        <h4 class="f_s_22 f_w_700 mb-0">Account Overview</h4>
                        <!-- <p class="f_s_11 f_w_400">Total Balance</p> -->
                    </div>
                </div>
                <div class="social_media_list">
                    <div class="single_media d-flex justify-content-between align-items-center">
                        <span class="mediaName"> <img src="img/currency/full-name-8.png" alt=""> ACCOUNT
                            NAME</span>
                        <span class="earning_amount">
                            <h4><?=$fullname?></h4>

                        </span>
                    </div>
                    <div class="single_media d-flex justify-content-between align-items-center">
                        <span class="mediaName"> <img src="img/currency/phoone.webp" alt=""> ACCOUNT
                            NUMBER</span>
                        <span class="earning_amount">
                            <h4><?=$actnum?></h4>

                        </span>
                    </div>

                    <div class="single_media d-flex justify-content-between align-items-center">
                        <span class="mediaName"> <img src="img/currency/download.png" alt="">
                            EMAIL</span>
                        <span class="earning_amount">
                            <h4><?=$email?></h4>

                        </span>
                    </div>

                    <div class="single_media d-flex justify-content-between align-items-center">
                        <span class="mediaName"> <img src="img/currency/download (1).png" alt=""> PHONE
                            NUMBER</span>
                        <span class="earning_amount">
                            <h4><?=$phone1?></h4>

                        </span>
                    </div>
                    
                    <div class="single_media d-flex justify-content-between align-items-center">
                        <span class="mediaName"> <span class="fas fa-home"></span> ACCOUNT STATUS</span>
                        <span class="earning_amount">
                            <h4><?=$status?></h4>

                        </span>
                    </div>

                </div>
            </div>

           
        </div>
        <!-- <div class="col-xl-1"></div> -->
    </div>

</div>




</section>


    

    <div id="back-top" style="display: none;">
        <a title="Go to Top" href="#">
            <i class="ti-angle-up"></i>
        </a>
    </div>

    <script data-cfasync="false" src="../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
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

    <script src="js/dashboard_init.js"></script>
    <script src="js/custom.js"></script>
</body>

<!-- Mirrored from demo.dashboardpack.com/cryptocurrency-html/Trader_Profile.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 02 Apr 2023 23:00:58 GMT -->

</html>