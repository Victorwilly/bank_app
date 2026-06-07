<?php
session_start();
$loggedIn = false;
if (isset($_SESSION["email"])){
  $loggedIn = true;
}
?>
<!doctype html>
<html class="no-js" lang="en">
    
    


<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>VystraCreditUnion - Secure | Easy Payments </title>

    <link rel="shortcut icon" href="assets/images/fav.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/fontawesome.min.css">
    <link rel="stylesheet" href="assets/css/jquery-ui.css">
    <link rel="stylesheet" href="assets/css/plugin/nice-select.css">
    <link rel="stylesheet" href="assets/css/plugin/slick.css">
    <link rel="stylesheet" href="assets/css/arafat-font.css">
    <link rel="stylesheet" href="assets/css/plugin/animate.css">
    <link rel="stylesheet" href="assets/css/style.min.css">
    <link rel="stylesheet" href="assets/css/style-rtl.min.css" id="rtl-stylesheet" disabled>
    
    <style>
    .navbar-brand{
        display: flex !important;
        align-items: center !important;
    }

    .navbar-brand .logo{
        width: auto !important;
        height: auto !important;
        max-height: 80px !important;
        max-width: 100% !important;
        object-fit: contain !important;
        display: block !important;
    }

    /* Tablet */
    @media only screen and (max-width: 768px){
        .navbar-brand .logo{
            max-height: 55px !important;
        }
    }

    /* Mobile */
    @media only screen and (max-width: 480px){
        .navbar-brand .logo{
            max-height: 45px !important;
        }

        .header-section{
            height: auto !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }
    }
</style>
</head>



<body>

    <!-- start LTR to RTL -->
    <!-- <div class="position-fixed d-flex flex-column text-center" id="draggableDiv">
        <button id="btn-ltr" class="cmn-btn rounded-2 py-2 px-3">LTR</button>
        <span class="draggable py-2"><i class="fas fa-arrows-alt xxlr m-0"></i></span>
        <button id="btn-rtl" class="cmn-btn rounded-2 py-2 px-3">RTL</button>
    </div> -->
    <!-- end LTR to RTL -->

    <!-- start preloader -->
    <div class="preloader" id="preloader"></div>
    <!-- end preloader -->

    <!-- Scroll To Top Start-->
    <a href="javascript:void(0)" class="scrollToTop"><i class="fas fa-angle-double-up"></i></a>
    <!-- Scroll To Top End -->

    <!-- header-section start -->
    <header class="header-section" style="height: 15vh; margin-top: 0; padding-top: 3vh;">
        <div class="overlay">
          <div class="container">
            <div class="row d-flex header-area">
              <nav class="navbar navbar-expand-lg navbar-light" style="margin-top: 0; padding-top: 0;">
                <a class="navbar-brand" href="index.php">
    <img 
        src="assets/icons/userr.jpeg" 
        class="logo img-fluid"
        alt="logo"
        style="max-height: 70px; width: auto;"
    >
</a>
                <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse"
                  data-bs-target="#navbar-content">
                    <i class="fas fa-bars"></i>
                </button>
                <div style="background-color: white; padding: 3vh 0 3vw 3vw;" class="collapse navbar-collapse justify-content-end" id="navbar-content">
                  <ul class="navbar-nav mr-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" aria-current="page" href="about.php">About Us</a>
                    </li>
                        <li class="nav-item dropdown main-navbar">
                      <a class="nav-link " href="javascript:void(0)" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside">Service</a>
                      <!-- <ul class="dropdown-menu main-menu shadow">
                        <li class="dropend sub-navbar">
                            <a href="javascript:void(0)" class="dropdown-item dropdown-toggle" data-bs-toggle="dropdown"
                              data-bs-auto-close="outside">Account</a>
                            <ul class="dropdown-menu sub-menu shadow">
                              <li><a class="nav-link" href="account.php">Account</a></li>
                              <li><a class="nav-link" href="account-details.php">Account Details</a></li>
                            </ul>
                        </li> -->
                        <!-- <li><a class="nav-link" href="product.php">Product</a></li>
                        <li class="dropend sub-navbar">
                          <a href="javascript:void(0)" class="dropdown-item dropdown-toggle" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside">Loan</a>
                          <ul class="dropdown-menu sub-menu shadow">
                            <li><a class="nav-link" href="business-loan.php">Business Loans</a></li>
                            <li><a class="nav-link" href="educations-loan.php">Educations Loans</a></li>
                            <li><a class="nav-link" href="home-loan.php">Home Loans</a></li>
                            <li><a class="nav-link" href="car-loan.php">Car Loans</a></li>
                            <li><a class="nav-link" href="personal-loan.php">Personal Loans</a></li>
                          </ul>
                        </li>
                        <li><a class="nav-link" href="card.php">Card</a></li>
                      </ul> 
                    </li> -->
                    <li class="nav-item dropdown main-navbar">
                      <a class="nav-link dropdown-toggle" href="javascript:void(0)" data-bs-toggle="dropdown"
                        data-bs-auto-close="outside">Help Center</a>
                      <ul class="dropdown-menu main-menu shadow">
                        <!-- <li><a class="nav-link" href="affiliate.php">Affiliate</a></li>
                        <li class="dropend sub-navbar"> -->
                          <!-- <a href="javascript:void(0)" class="dropdown-item dropdown-toggle" data-bs-toggle="dropdown"
                            data-bs-auto-close="outside">Blog</a>
                          <ul class="dropdown-menu sub-menu shadow">
                            <li><a class="nav-link" href="blog-list.php">Blog List</a></li>
                            <li><a class="nav-link" href="blog-grid.php">Blog Grid</a></li>
                            <li><a class="nav-link" href="blog-single.php">Blog Single</a></li>
                          </ul> -->
                        <!-- </li>
                        <li><a class="nav-link" href="remittance.php">Remittance</a></li> -->
                        <!-- <li><a class="nav-link" href="career-single.php">Career Single</a></li> -->
                        <li><a class="nav-link" href="faqs.php">Faqs</a></li>
                        <!-- <li><a class="nav-link" href="login.php">Login</a></li>
                        <li><a class="nav-link" href="password-set.php">Password Set</a></li>
                        <li><a class="nav-link" href="varify-number.php">Varify Number</a></li>
                        <li><a class="nav-link" href="otp.php">OTP</a></li> -->
                        
                        <li><a class="nav-link" href="terms-conditions.php">Terms Conditions</a></li>
                        <li><a class="nav-link" href="privacy-policy.php">Privacy Policy</a></li>
                        
                      </ul>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" href="contact.php">Contact Us</a>
                    </li>
                    <!-- <li class="nav-item">
                        <a class="nav-link" href="contact.php">Blog</a>
                      </li> -->
                  </ul>
                  <?php if ($loggedIn) { ?>
                    <div class="right-area header-action d-flex align-items-center">
                    <a href="dashboard.php" class="cmn-btn">Dashboard</a>
                </div>
                  <?php } else { ?>
                    <div class="right-area header-action d-flex align-items-center">
                    <a href="register.php" class="cmn-btn">Open Account</a>
                </div>
                  <?php } ?>
                </div>
              </nav>
            </div>
          </div>
        </div>
    </header>
    <!-- header-section end -->