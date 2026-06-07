<?php
  require_once('includes/connection.php');
  $actbal ='';
  if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $sql = "SELECT actbal FROM users WHERE id=$id"; 
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $actbal = $row['actbal'];
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Local Transfer</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <link rel="stylesheet" href="style.css" />
</head>
<body>
    <div class="appHeader">
        <div class="left">
            <a href="dashboard.php" class="headerButton goBack">
                <i class="fas fa-arrow-left" style="color: aliceblue;"></i>
            </a>
        </div>
        <div class="pageTitle"> </div>
        <div class="right"></div>
    </div>

    <div class="tf-card card-preview p-4">
        <div class="local-transfer-wrapper">
            <div class="local-transfer-card">
                <div class="local-transfer-header-content">
                    <h3 class="foreign-transfer-title">Local Transfer</h3>
                  </div>
                <div class="card-body">
                    <div class="transfer-form-wrapper">
                        <form name="transferForm" class="transfer-form" action="includes/transfer2.php" method="POST">
                            <div class="local-transfer-group">
                                <label class="local-transfer-label">Beneficiary Name:</label>
                                
                                <div class="">
                                    <input type="text" required name="name" class="local-transfer-input" placeholder="Beneficiary Name">
                                    <input type="hidden" name="actbal" value="<?=$actbal?>">
                                </div>
                            </div>
                            <div class="local-transfer-group">
                                <label class="local-transfer-label">Beneficiary Bank Name:</label>
                                <div class="">
                                    <input type="text" required name="bank" class="local-transfer-input" placeholder="Beneficiary Bank Name">
                                </div>
                            </div>
                            <div class="local-transfer-group">
                                <label class="local-transfer-label">Beneficiary Account Number:</label>
                                <div class="">
                                    <input type="number" required name="actnum" class="local-transfer-input" placeholder="Beneficiary Account Number">
                                </div>
                            </div>
                            <div class="local-transfer-group">
                                <label class="local-transfer-label">Beneficiary Bank Address:</label>
                                <div class="">
                                    <input type="text" required name="address" class="local-transfer-input" placeholder="Beneficiary Bank Address">
                                </div>
                            </div>
                            <div class="local-transfer-group">
                                <label class="local-transfer-label">Enter your amount:</label>
                                <div class="">
                                    <input type="number" required name="amt" class="local-transfer-input" placeholder="12500 USD">
                                </div>
                            </div>
                           
                            <button type="submit" name="continue" class="local-transfer-submit">SEND</button>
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
            
        </div>
    </div>

         <!-- bottom nav bar -->
         <div id="bottom-navBar"></div>

         <script>
           // Load navbar dynamically
           fetch("bottomNav.php")
               .then(response => response.text())
               .then(data => {
                   document.getElementById("bottom-navBar").innerHTML = data;
               });
       </script>
</body>
</html>