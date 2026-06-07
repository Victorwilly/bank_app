<?php ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>VystraCredit Union Bank - Sign In</title>

    <meta name="description" content="Secure e-Banking login portal">

    <link rel="shortcut icon" href="../assets/images/logoIcon/favicon.png" type="image/x-icon">

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />

    <!-- Core theme CSS (UNCHANGED) -->
    <link href="../assets2/css/vendor.min.css" rel="stylesheet" />
    <link href="../assets2/css/default/app.min.css" rel="stylesheet" />

    <!-- Small performance fix only -->
    <style>
        /* Prevent layout shift during load */
        body.pace-top {
            overflow-x: hidden;
        }

        /* Make loader safe (no JS dependency) */
        #loader {
            display: none;
        }
    </style>
</head>

<body class='pace-top'>

<div id="app" class="app">

    <div class="login login-v2 fw-bold">

        <!-- COVER (UNCHANGED DESIGN) -->
        <div class="login-cover">
            <div class="login-cover-img"
                 style="background-image: url(../assets2/img/login-bg/login-bg-2-thumb.jpg)">
            </div>
            <div class="login-cover-bg"></div>
        </div>

        <div class="login-container">

            <!-- HEADER (UNCHANGED) -->
            <div class="login-header">
                <div class="brand">
                    <div class="d-flex align-items-center">
                       <a href="../index.html" style="text-decoration:none; display:block; text-align:center;">
    <h4 class="title text-white mb-2">Welcome, Login</h4>
</a>
                    </div>
                  
                </div>

                <!--<div class="icon">-->
                <!--    <i class="fa fa-lock"></i>-->
                <!--</div>-->
            </div>

            <!-- LOGIN FORM -->
            <div class="login-content">

                <form method="post" action="../includes/loginsub.php">

                  <div class="mb-20px">
    <label class="text-white mb-1">Email Address</label>
    <input type="email"
           class="form-control fs-13px h-45px border-0"
           placeholder="Enter your email address"
           name="email"
           required />
</div>

                    <div class="mb-20px">
                        <label class="text-white mb-1">Password</label>
                        <input type="password"
                               class="form-control fs-13px h-45px border-0"
                               placeholder="Enter your Password"
                               name="password"
                               required />
                        
                    </div>

                    <div class="form-check mb-20px">
                        <input class="form-check-input border-0"
                               type="checkbox"
                               name="RememberMe"
                               value="true" />
                        <label class="form-check-label fs-13px text-gray-500">
                            Remember Me
                        </label>
                    </div>

                    <div class="mb-20px">
                        <button type="submit"
                                class="btn btn-primary d-block w-100 h-45px btn-lg">
                            Sign me in
                        </button>
                    </div>

                    <div class="text-gray-500">
                        Not a member yet?
                        <a href="../Account/Register.php" class="text-white">Register here</a>
                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- OPTIONAL: NO BLOCKING SCRIPTS -->
<script>
/*
    Nothing here blocks rendering.
    Page is now instant-load.
*/
</script>

</body>
</html>