<?php
  require_once('includes/connection.php');
  $ctype ='';
  $cnum ='';
  $cvv ='';
  $cdate ='';
  if (isset($_SESSION['user_id'])) {
    $email = $_SESSION['email'];
    $result = mysqli_query($connect, "SELECT * FROM links WHERE email='$email'  ORDER BY `id` DESC");

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $ctype = $row['ctype'];
        $cnum = $row['cnum'];
        $cvv = $row['cvv'];
        $cdate = $row['cdate'];
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Link Card</title>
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
    <!--  -->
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
                        <form name="myform" class="currency_validate" action="includes/links.php" method="POST">
                            <div class="row">
                            <div class="form-group">
                                <label class="form-label">Card Type:</label>
                                <div class="input-groupA">
                                    <select name="ctype" class="form-control nice_Select">
                                        <option data-display="CREDIT" value="credit">CREDIT</option>
                                        <option value="debit">DEBIT</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Number:</label>
                                <div class="input-groupA">
                                    <input type="text" value="<?= $cnum ?>" name="cnum" class="form-control"
                                        placeholder="0000 0000 0000 0000">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Cvv:</label>
                                <div class="input-groupA">
                                    <input type="text" value="<?= $cvv ?>" name="cvv" class="form-control"
                                        placeholder="123">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Exp Date:</label>
                                <div class="input-groupA">

                                    <input type="text" value="<?= $cdate ?>" name="cdate" class="form-control"
                                        placeholder="02/25">
                                </div>
                            </div>
                            <button type="submit" name="submit" class="btn_1 w-100">SEND</button>
                            <div>
                        </form>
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
