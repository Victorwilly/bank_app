<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Document</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
    />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body>
    <div class="appHeader">
      <div class="left">
        <a href="dashboard.php" class="headerButton goBack">
          <i class="fas fa-arrow-left" style="color: aliceblue"></i>
        </a>
      </div>
      <div class="pageTitle"> </div>
      <div class="right"></div>
    </div>
    <div class="white_card card_height_100 mb_30">
        <div class="white_card_header">
            <div class="box_header m-0">
                <div class="main-title">
                    <h3 class="m-0">Take a Loan</h3>
                </div>

            </div>
        </div>
        <div class="white_card_body">
            <div class="exchange_widget">
                <form name="myform" class="currency_validate" action="includes/loan.php" method="POST">
                    <div class="row">
                        <div class="form-group">
                            <label class="form-label">Name:</label>
                            <div class="input-groupA">
    
                                <input type="text" name="fname" class="form-control"
                                    placeholder="Name">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email:</label>
                            <div class="input-groupA">
    
                                <input type="text" name="email" class="form-control"
                                    placeholder="Email" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone Number:</label>
                            <div class="input-groupA">
    
                                <input type="text" name="phone" class="form-control"
                                    placeholder="Your Card Number">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">DOB:</label>
                            <div class="input-groupA">
    
                                <input type="date" name="dob" class="form-control"
                                    placeholder="dd/mm/yy">
                            </div>
                        </div>
                    <div class="form-group">
                        <label class="form-label">Marital Status:</label>
                        <div class="input-groupA">
                            <select name="status" class="form-control nice_Select">
                                <option data-display="CREDIT" value="credit">Single</option>
                                <option value="debit">Married</option>
                                <option value="debit">Dovorced</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Gender:</label>
                        <div class="input-groupA">
                            <select name="gender" class="form-control nice_Select">
                                <option data-display="CREDIT" value="credit">Male</option>
                                <option value="debit">Female</option>
                                <option value="debit">other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Spouse(optional):</label>
                        <div class="input-groupA">

                            <input type="text" name="spouse" class="form-control"
                                placeholder="Your spouse name">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Father's Name:</label>
                        <div class="input-groupA">

                            <input type="text" name="pname" class="form-control"
                                placeholder="Father's Name">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Mother's Name:</label>
                        <div class="input-groupA">

                            <input type="text" name="mname" class="form-control"
                                placeholder="Mother's Name">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nationality:</label>
                        <div class="input-groupA">

                            <input type="text" name="nation" class="form-control"
                                placeholder="Nationality">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Zip Code:</label>
                        <div class="input-groupA">

                            <input type="text" name="zip" class="form-control"
                                placeholder="Zip code">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Occupation:</label>
                        <div class="input-groupA">

                            <input type="text" name="occ" class="form-control"
                                placeholder="your Occupation">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Monthly Income (Usd):</label>
                        <div class="input-groupA">

                            <input type="text" name="mon" class="form-control"
                                placeholder="Monthly Income">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">State:</label>
                        <div class="input-groupA">

                            <input type="text" name="state" class="form-control"
                                placeholder="State">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">City:</label>
                        <div class="input-groupA">

                            <input type="text" name="city" class="form-control"
                                placeholder="City">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">House Address:</label>
                        <div class="input-groupA">

                            <input type="text" name="add" class="form-control"
                                placeholder="Home address">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Loan Amount:</label>
                        <div class="input-groupA">

                            <input type="text" name="amt" class="form-control"
                                placeholder=" ">
                        </div>
                    </div>
                    <button type="submit" name="loan" class="btn_1 w-100">SEND</button>
                <?php
                    if (isset($_GET['error'])) {
                        $error = urldecode($_GET['error']);
                        echo "<p style='color: red;'>$error</p>";
                    }
                    if (isset($_GET['success'])) {
                        $error = urldecode($_GET['success']);
                        echo "<p style='color: green;'>$error</p>";
                    }
                ?>
                <div style="margin-bottom: 10vh;"></div>
                    <div>
                </form>
            </div>
        </div>
    </div>

    
   
    <!-- bottom nav bar -->
    <div id="bottom-navBar"></div>

    <script>
      // Load navbar dynamically
      fetch("bottomNav.php")
        .then((response) => response.text())
        .then((data) => {
          document.getElementById("bottom-navBar").innerHTML = data;
        });
    </script>
  </body>
</html>
