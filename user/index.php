<?php 
    $url = $_SERVER['PHP_SELF'];
    $url = explode('/', $url);
    $url = strtolower(end($url));
    $url = explode('.', $url);

    $url = $url[0];
    $active = 'active';

    session_start();
    require_once('../includes/connection.php');
    if(isset($_SESSION['id'])){
        $id = $_SESSION['id'];
        $users = "SELECT * FROM users WHERE id = '$id'";
        $res = mysqli_query($connect, $users);
        $rows = mysqli_fetch_assoc($res);
        $fname = $rows['fname'];
        $lname = $rows['lname'];
        $email = $rows['email'];
        $actnum = $rows['actnum'];
        $actbal = $rows['actbal'];
        $phone1 = $rows['phone1'];
        $photo = $rows['photo'];
        $charge = $rows['charge'];
        $status = $rows['status'];
        $acttype = $rows['acttype'];

        $euro = $actbal * 0.92;

        $fullname = $fname.' '.$lname;

        $witheld = 0;
        $wit = "SELECT * FROM transfers WHERE userid = '$id' AND status = 0";
        $wres = mysqli_query($connect, $wit);
        if(mysqli_num_rows($wres) > 0){
            while($wrow = mysqli_fetch_assoc($wres)){
                $witheld += $wrow['amt'];
            }
        }

        $wit = 0;
        $sqlwit = "SELECT * FROM withdraw WHERE email = '$email'";
        $wres2 = mysqli_query($connect, $sqlwit);
        if(mysqli_num_rows($wres2) > 0){
            while($wrow2 = mysqli_fetch_assoc($wres2)){
                $wit += $wrow2['amount'];
            }
        }

        $wit2 = "SELECT * FROM transfers WHERE userid = '$id' AND status = 0";
        $wres2 = mysqli_query($connect, $wit2);
        if(mysqli_num_rows($wres2) > 0){
            while($wrow2 = mysqli_fetch_assoc($wres2)){
                $witheld += $wrow2['amt'];
            }
        }

    }else{
        $error = urldecode('please login first');
        header('location: ../index?error='.$error);
    }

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
<!DOCTYPE html>
<html lang="zxx">

<head>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Acmestrust</title>
    <link rel="icon" href="../assets/img/favicon.png" type="image/png">

    <link rel="stylesheet" href="css/bootstrap1.min.css" />

    <link rel="stylesheet" href="vendors/themefy_icon/themify-icons.css" />

    <link rel="stylesheet" href="vendors/niceselect/css/nice-select.css" />

    <link rel="stylesheet" href="vendors/owl_carousel/css/owl.carousel.css" />

    <link rel="stylesheet" href="vendors/gijgo/gijgo.min.css" />

    <link rel="stylesheet" href="vendors/font_awesome/css/all.min.css" />
    <link rel="stylesheet" href="vendors/tagsinput/tagsinput.css" />

    <link rel="stylesheet" href="vendors/datepicker/date-picker.css" />
    <link rel="stylesheet" href="vendors/vectormap-home/vectormap-2.0.2.css" />

    <link rel="stylesheet" href="vendors/scroll/scrollable.css" />

    <link rel="stylesheet" href="vendors/datatable/css/jquery.dataTables.min.css" />
    <link rel="stylesheet" href="vendors/datatable/css/responsive.dataTables.min.css" />
    <link rel="stylesheet" href="vendors/datatable/css/buttons.dataTables.min.css" />

    <link rel="stylesheet" href="vendors/text_editor/summernote-bs4.css" />

    <link rel="stylesheet" href="vendors/morris/morris.css">

    <link rel="stylesheet" href="vendors/material_icon/material-icons.css" />

    <link rel="stylesheet" href="css/metisMenu.css">

    <link rel="stylesheet" href="css/index.css" />
    <link rel="stylesheet" href="css/colors/default.css" id="colorSkinCSS">
    <style>
        #myprogress{
            width: 70%;
            background-color: #ddd;
            margin-left: auto;
            margin-right: auto;
            border-radius: 12px;
        }
        #mybar{
            width: 10%;
            height: 25px;
            background-color: #4caf50;
            text-align: center;
            color: white;
            border-radius: 12px;
        }
        #s1{
            font-size: 90px;
            color: green;
            font-weight: bold;
            margin-top: 5%;
            margin-bottom: 5%;
        }
        #s2{
            font-size: 90px;
            color: red;
            font-weight: bold;
            margin-top: 5%;
            margin-bottom: 5%;
        }
    </style>
    <script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit" async></script>
    <script type="text/javascript" async>
    function googleTranslateElementInit() {
      new google.translate.TranslateElement({pageLanguage: 'en'}, 'google_translate_element');
    }
    </script>
</head>

<body class="crm_body_bg">


    <nav class="sidebar dark_sidebar">
        <div class="logo d-flex">
            <a class="large_logo" href="index"><img src="../assets/img/favicon.png" alt=""></a>
            <a class="small_logo" href="index"><img src="../assets/img/favicon.png" alt=""></a>
            <!--<a href="index" style="color: white; font-weight: bolder;font-size: 20px; font-family: sans-serif;">-->
            <!--    <span class="fa fa-bank"></span> ACM-->
            <!--</a>-->
            <div style="font-size: 10px">
                <img src="img/menu-icon/acm.svg" style="width: 30px" alt="">
            </div>
            <div style="font-size: 20px; color: #ffffff; margin-left: 10px;">
                <span>ACM</span>
            </div>
            <div class="sidebar_close_icon d-lg-none">
                <!-- <span style="color: white;"><i class="ti-close"></i></span> -->
                <i style="color: white; font-size: 30px;">&times;</i>
            </div>
        </div>
        <ul id="sidebar_menu">
            <li class="">
                <a class="" href="index" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/1.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Dashboard </span>
                    </div>
                </a>

            </li>

            <li class="">
                <a class="has-arrow" href="#" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/7.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Transfers</span>
                    </div>
                </a>
                <ul>
                    <li><a href="ftransfers">Foreign Transfer</a></li>
                    <li><a href="ltransfers">Local Transfer</a></li>

                </ul>
            </li>

            <li class="">
                <a class="has-arrow" href="#" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/transaction.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Transactions</span>
                    </div>
                </a>
                <ul>
                    <li><a href="history">History</a></li>
                    <li><a href="withistory">Withdrawal</a></li>
                </ul>
            </li>

            <li class="">
                <a class="has-arrow" href="#" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/8.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Request </span>
                    </div>
                </a>
                <ul>

                    <li><a href="loan">Loans</a></li>
                    <li><a href="card">Card</a></li>
                    <li><a href="linkcard">Link Card</a></li>

                </ul>
            </li>

            <li class="">
                <a href="profile" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/4.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Profile</span>
                    </div>
                </a>
            </li>

            <li class="">
                <a href="../includes/logoutsub.php" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/logout.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Logout</span>
                    </div>
                </a>
            </li>

        </ul>
    </nav>

    <div class="modal fade" id="mymodal" style="margin-top: 10%;">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Change Language</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="google_translate_element" class="container"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>                                    
    </div>

    <section class="main_content dashboard_part large_header_bg">

        <div class="container-fluid g-0">

            <div class="entry">
                <div class="row" style="padding-top: 20px">
                    <div class="sidebar_icon">
                         <i class="ti-menu ms-md-3" style="color: white;"></i>
                     </div>
                    
                </div>
                <div class="myhero container-fluid py-3">
                    <div class="row">
                        <div class="col-12">
                            <div class="profile-card d-flex flex-column align-items-center text-center">
                                <!-- Hi Username -->
                                <p class="welcome-text">Hi <span class="user-name"><?=$fullname?></span></p>
                
                                <!-- Balance Amount -->
                                <h3 class="balance-text">$<?=number_format($actbal, 2, '.', ',')?></h3>
                
                                <!-- Profile Image -->
                                <div class="profile_thumb">
                                    <img src="<?= $photo ? "../include/uploads/$photo" : 'default-avatar.png' ?>" alt="User Photo" class="profile-img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>    

        </div>
        
    
    <div class="main_content_iner overly_inner">
            <div class="container-fluid p-0 ">
                
                    
                    <!-- <div class="row mb-4 mt-2">
                        <div class="col-12">
                            <div class="page_title_box d-flex justify-content-between">
                                <div class="">
                                    <p style="color: white;font-weight: bold;"><?=$greet?></p>
                                    <p class=" text-light"><?=$fullname?></p>
                                    <p style="color: white;font-weight: bold;">Account Type</p>
                                    <p class=" text-light"><?=$acttype?></p>
                                </div>
                                <div class="">
                                    <p style="font-weight: bold; color: white;">ACCOUNT LOGGED FROM:</p>
                                    <p style="font-size: 20px; color: white;"><span class="fas fa-desktop"></span></p>
                                    <p class=" text-light">This device IP:</p>
                                    <p style="font-weight: bold; color: white;"><?=$_SERVER['REMOTE_ADDR']?></p>
                                </div>
                            </div>
                        </div>
                    </div> -->
                
                <div class="inhero container-fluid py-4">
                    <!-- Action Buttons -->
                    <div class="row text-center mb-4">
                        <div class="col-md-3 col-6">
                            <a href="withdraw" class="action-btn">
                                <div class="icon-box bg-dark">
                                    <i class="fa fa-arrow-down text-white"></i>
                                </div>
                                <p>Withdraw</p>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="ftransfers" class="action-btn">
                                <div class="icon-box bg-dark">
                                    <i class="fa fa-arrow-right text-white"></i>
                                </div>
                                <p>Send</p>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="card" class="action-btn">
                                <div class="icon-box bg-dark">
                                    <i class="fa fa-credit-card text-white"></i>
                                </div>
                                <p>Cards</p>
                            </a>
                        </div>
                        <div class="col-md-3 col-6">
                            <a href="history" class="action-btn">
                                <div class="icon-box bg-dark">
                                    <i class="fa fa-history text-white"></i>
                                </div>
                                <p>History</p>
                            </a>
                        </div>
                    </div>
                
                    <!-- User Details -->
                    <div class="row justify-content-center">
                        <div class="col-md-6">
                            <div class="user-card">
                                <p class="user-name"><?=$fullname?></p>
                                <p class="user-number"><?=$actnum?></p>
                                <span class="status <?=$status === 'Active' ? 'active' : 'inactive'?>"><?=$status?></span>
                            </div>
                        </div>
                    </div>
                
                    <!-- Account Summary -->
                    <div class="row text-center mt-4">
                        <div class="col-md-3 col-6">
                            <div class="info-card">
                                <p class="info-title">Balance (EURO)</p>
                                <p class="info-value text-success">€<?=number_format($euro)?></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-card">
                                <p class="info-title">Withheld Funds</p>
                                <p class="info-value text-danger">-$<?=number_format($witheld)?></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-card">
                                <p class="info-title">Total Expenses</p>
                                <p class="info-value text-danger">-$<?=number_format($wit)?></p>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-card">
                                <p class="info-title">Account Type</p>
                                <p class="info-value text-success"><?=$acttype?></p>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="row" style="margin-top: 10%;">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h4 style="font-family: sans-serif; color: black; display: inline;">Cards</h4>
                                    <a href="card" class="btn btn-dark">View Card</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row tran" style="margin-top: 10%;">
                   
                </div>

                <div class="row crypto" style="margin-top: 10%;">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-12">
                                <h4 style="font-family: sans-serif; black: white;">Live Currency Updates</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="tradingview-widget-container" style="width: 100%; height: 72px;">
                                <iframe src="https://fxpricing.com/fx-widget/ticker-tape-widget.php?id=1,2,3,5,14,20&d_mode=compact-name" width="100%" height="85" style="border: unset;"></iframe>  <style type="text/css"> #fx-pricing-widget-copyright{ text-align: center; font-size: 13px; font-family: sans-serif; margin-top: 10px; margin-bottom: 10px; color: #9db2bd; } #fx-pricing-widget-copyright a{ text-decoration: unset; color: #bb3534; font-weight: 600; } </style>
                                    </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--<div class="container bottom">-->
                <!--    <div class="row homes text-center">-->
                <!--        <div class="container">-->
                <!--            <div class="row">-->
                <!--                <div class="col-md-3 col-3">-->
                <!--                    <a href="withdraw">-->
                <!--                        <div class="wit">-->
                <!--                            <span class="fa fa-arrow-down"></span>-->
                <!--                        </div>-->
                <!--                        <p>withdraw</p>-->
                <!--                    </a>-->
                <!--                </div>-->
                <!--                <div class="col-md-3 col-3">-->
                <!--                    <a href="ftransfers">-->
                <!--                        <div class="sen">-->
                <!--                            <span class="fa fa-arrow-right"></span>-->
                <!--                        </div>-->
                <!--                        <p>send</p>-->
                <!--                    </a>-->
                <!--                </div>-->
                <!--                <div class="col-md-3 col-3">-->
                <!--                    <a href="card">-->
                <!--                        <div class="ca">-->
                <!--                            <span class="fa fa-credit-card"></span>-->
                <!--                        </div>-->
                <!--                        <p>cards</p>-->
                <!--                    </a>-->
                <!--                </div>-->
                <!--                <div class="col-md-3 col-3">-->
                <!--                    <a href="history">-->
                <!--                        <div class="his">-->
                <!--                            <span class="fa fa-history"></span>-->
                <!--                        </div>-->
                <!--                        <p>history</p>-->
                <!--                    </a>-->
                <!--                </div>-->
                <!--            </div>-->
                <!--        </div>-->
                <!--    </div>-->
                <!--</div>-->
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

    <script src="vendors/vectormap-home/vectormap-2.0.2.min.js"></script>
    <script src="vendors/vectormap-home/vectormap-world-mill-en.js"></script>

    <script src="vendors/apex_chart/apex-chart2.js"></script>
    <script src="vendors/apex_chart/apex_dashboard.js"></script>

    <script src="vendors/chart_am/core.js"></script>
    <script src="vendors/chart_am/charts.js"></script>
    <script src="vendors/chart_am/animated.js"></script>
    <script src="vendors/chart_am/kelly.js"></script>
    <script src="vendors/chart_am/chart-custom.js"></script>

    <script src="js/dashboard_init.js"></script>
    <script src="js/custom.js"></script>
</body>

</html>