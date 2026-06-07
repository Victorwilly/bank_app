<?php
    require_once('connection.php');
    
    // Determine the current page URL
    $url = $_SERVER['PHP_SELF'];
    $url = explode('/', $url);
    $url = strtolower(end($url));
    $url = explode('.', $url);
    $url = $url[0];
    $active = 'active';
    
    // If no user session, redirect to login
    if (!isset($_SESSION['user_id'])) {
        $error = urlencode('please login first');
        header('location: ../index.php?error=' . $error);
        exit;
    }
    
    $id = $_SESSION['user_id'];
    $email = $_SESSION['email'];
    
    // Use a prepared statement to securely fetch user details
    $stmt = $connect->prepare("SELECT * FROM users WHERE id = ?");
    if (!$stmt) {
        die("Database error: " . $connect->error);
    }
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $res = $stmt->get_result();
    if ($res->num_rows === 0) {
        die("User not found.");
    }
    $rows = $res->fetch_assoc();
    $stmt->close();
    
    // Extract user details and perform necessary calculations
    $fname    = $rows['fname'];
    $lname    = $rows['lname'];
    $email    = $rows['email'];
    $actnum   = $rows['actnum'];
    $actbal   = $rows['actbal'];
    $phone   = $rows['phone'];
    $photo    = $rows['photo'];
    $charge   = $rows['charge'];
    $status   = $rows['status'];
    $acttype  = $rows['acttype'];
    
    $euro     = $actbal * 0.92;
    $fullname = $fname . ' ' . $lname;
    
    $witheld = 0;
    
    // Query for transfers where status is 0 using prepared statements
    $stmt_w = $connect->prepare("SELECT amount FROM withdraw WHERE email = ?");
    if ($stmt_w) {
        $stmt_w->bind_param("i", $email);
        $stmt_w->execute();
        $res_w = $stmt_w->get_result();
        while ($wrow = $res_w->fetch_assoc()) {
            $witheld += $wrow['amount'];
        }
        $stmt_w->close();
    } else {
        error_log("Prepared Statement Error: " . $connect->error);
    }
    
    // Query for withdraw amounts using the user's email
    $wit = 0;
    $stmt_w2 = $connect->prepare("SELECT amount FROM withdraw WHERE email = ?");
    if ($stmt_w2) {
        $stmt_w2->bind_param("s", $email);
        $stmt_w2->execute();
        $res_w2 = $stmt_w2->get_result();
        while ($wrow2 = $res_w2->fetch_assoc()) {
            $wit += $wrow2['amount'];
        }
        $stmt_w2->close();
    } else {
        error_log("Prepared Statement Error: " . $connect->error);
    }
?>
<!DOCTYPE html>
<html lang="zxx">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Acmestrust</title>
    <link rel="icon" href="../assets/img/favicon.png" type="image/png">
    
    <!-- CSS Files -->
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
    <link rel="stylesheet" href="css/style1.css" />
    <link rel="stylesheet" href="css/colors/default.css" id="colorSkinCSS">

    <style>
        #myprogress{
            width: 70%;
            background-color: #ddd;
            margin: 0 auto;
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
            margin: 5% 0;
        }
        #s2{
            font-size: 90px;
            color: red;
            font-weight: bold;
            margin: 5% 0;
        }
    </style>
    
    <!-- Google Translate -->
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
            <!--<a class="large_logo" href="index"><img src="../assets/img/favicon.png" alt="Logo"></a>-->
            <!--<a class="small_logo" href="index"><img src="../assets/img/favicon.png" alt="Logo"></a>-->
            <div style="font-size: 10px">
            <a href="../index.php" style="width: 5vw; "><img src="../assets/icons/logo.jpg"  style="width: 30px; border-radius: 5px;" alt="Profile" class="profile-pic"/></a>
            </div>
            <div style="font-size: 20px; color: #ffffff; margin-left: 10px;">
                <span>CredTrust</span>
            </div>
            <div class="sidebar_close_icon d-lg-none">
                <i style="color: white; font-size: 30px;">&times;</i>
            </div>
        </div>
        <ul id="sidebar_menu">
            <li class="">
                <a href="index" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/1.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Dashboard</span>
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
                    <li><a href="../foriegn_transfer.php">Foreign Transfer</a></li>
                    <li><a href="../local_transfer.php">Local Transfer</a></li>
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
                    <li><a href="../local_history.php">History</a></li>
                    <li><a href="../withdraw_history.php">Withdrawal</a></li>
                </ul>
            </li>
            <li class="">
                <a class="has-arrow" href="#" aria-expanded="false">
                    <div class="nav_icon_small">
                        <img src="img/menu-icon/8.svg" alt="">
                    </div>
                    <div class="nav_title">
                        <span>Request</span>
                    </div>
                </a>
                <ul>
                    <li><a href="../loan.php">Loans</a></li>
                    <li><a href="../cardShow.php">Card</a></li>
                    <li><a href="../cardPage.php">Link Card</a></li>
                </ul>
            </li>
            <li class="">
                <a href="../profile.php" aria-expanded="false">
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

    <section class="main_content dashboard_part large_header_bg">
        <div class="container-fluid g-0">
            <div class="row">
                <div class="col-lg-12 p-0">
                    <div class="header_iner d-flex justify-content-between align-items-center">
                        <div class="sidebar_icon d-lg-none">
                            <i class="ti-menu"></i>
                        </div>
                        <div class="line_icon open_miniSide d-none d-lg-block">
                            <img src="img/line_img.png" alt="">
                        </div>
                        <div class="header_right d-flex justify-content-between align-items-center">
                            <div class="profile_info d-flex align-items-center">
                                <div class="profile_thumb mr_30">
                                    <?php if (!empty($photo)): ?>
                                        <img src="../include/uploads/<?= htmlspecialchars($photo) ?>" alt="Profile Photo">
                                    <?php endif; ?>
                                </div>
                                <div class="author_name">
                                    <h4 class="f_s_15 f_w_500 mr_30 mb-0"><?= htmlspecialchars($fullname) ?></h4>
                                </div>
                                <div class="profile_info_iner">
                                    <div class="profile_author_name">
                                        <h5><?= htmlspecialchars($fullname) ?></h5>
                                    </div>
                                    <div class="profile_info_details">
                                        <a href="../includes/logoutsub.php">Log Out</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
