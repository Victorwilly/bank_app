<?php
  require_once('includes/connection.php');
  $fullname ='';
  $accountNumber ='';
  if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $sql = "SELECT fname, mname lname, actnum FROM users WHERE id=$id"; 
    $result = mysqli_query($connect, $sql);
    
    if ($result && mysqli_num_rows($result) > 0) {
      $row = mysqli_fetch_assoc($result);
      $fullname =$row['fname'].' '.$row['mname'].' '.$row['lname'];
      $accountNumber =$row['actnum'];
    }
  }
?>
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
 
    
    <!-- card -->
        <div class="container-fluid">
                <div class="mycard">
                    <div class="c1 card-header">
                           <div style="background-color: rgb(87, 87, 200); border-radius: 50%;">
                            <img src="assets/icons/logo.jpg" style="border-radius: 30px;" alt="ACM" width="40"/>
                           </div>
                        <i class="fa fa-wifi"></i>
                    </div>
                    <div class="c1" style="display: block;">
                        <p class="num"><?=substr($accountNumber, 0, 3)?>.................<?=substr($accountNumber, 6, 4)?></p>
                        <p class="name mt-2"><?=$fullname?></p>
                    </div>
                    <div class="c1" style="margin-bottom: 20px;">
                        <div>
                            <p>expiry date</p>
                            <p>ccv</p>
                        </div>
                        <div>
                            <p class="date" >05/28</p>
                            <p class="cvv">553</p>
                        </div>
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
