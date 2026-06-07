<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Foreign History</title>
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

    <div class="table-start">
        <h4 class="LT-title">Foreign Transfer History</h4>
        <div class="">
          <table class="table">
            <tr>
              <th>Name</th>
              <th>Amount</th>
              <th>Status</th>
              <th>Timestamp</th>
              <th>Type</th>
              <th>Action</th>
            </tr>

            <?php
              require_once('includes/connection.php');
              if (isset($_SESSION['user_id'])) {
                $email = $_SESSION['email'];
                $result = mysqli_query($connect, "SELECT * FROM withdraw WHERE email='$email' AND type='foreign_transfer' ORDER BY `id` DESC");

                if ($result && mysqli_num_rows($result) > 0) {
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo'<tr>
                            <td>'.$row['name'].'</td>
                            <td>'.number_format($row['amount']).'</td>
                            <td><span> ongoing </span></td>
                            <td>'.$row['createddate'].'</td>
                            <td>Foreign</td>
                            <td><a href="user/receipt2.php?tid='.$row["id"].'" class="r-btn">Receipt</a></td>
                      </tr>';
                    }
                }else{
                    echo '<tr><td colspan="6">No transactions found.</td></tr>';
                }
              }else{
                echo '<tr><td colspan="6">Please login to view your transactions.</td></tr>';
              }
            ?>
          </table>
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
