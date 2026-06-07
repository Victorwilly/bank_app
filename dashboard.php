<?php
  require_once('includes/connection.php');
  $fullname ='';
  $email ='';
  $bal ='0';
  $accountNumber ='';
  $phone ='';
  $status ='';
  if (isset($_SESSION['user_id'])) {
    $id = $_SESSION['user_id'];
    $sql = "SELECT * FROM users WHERE id=$id"; 
    $result = mysqli_query($connect, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $fullname = $row['fname'].' '.$row['lname'];
        $email = $row['email'];
        $phone = $row['phone'];
        $bal = number_format($row['actbal']);
        $accountNumber = $row['actnum'];
        $status = $row['status'];
    }
  }
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Bank Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    <link rel="icon" type="image/png" href="assets/icons/WhatsApp Image 2025-03-19 at 09.18.36_0fec80af.jpg" />
    <link rel="stylesheet" href="style.css" />
    <script>
      function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");

        sidebar.classList.toggle("open");
        overlay.classList.toggle("active"); // Show/hide overlay

        // Add or remove event listener based on sidebar state
        if (sidebar.classList.contains("open")) {
          document.addEventListener("click", closeSidebarOutside);
        } else {
          document.removeEventListener("click", closeSidebarOutside);
        }
      }

      function closeSidebarOutside(event) {
        const sidebar = document.getElementById("sidebar");
        const overlay = document.getElementById("overlay");
        const menuIcon = document.querySelector(".menu-icon");

        if (
          !sidebar.contains(event.target) &&
          !menuIcon.contains(event.target)
        ) {
          sidebar.classList.remove("open");
          overlay.classList.remove("active"); // Hide overlay
          document.removeEventListener("click", closeSidebarOutside);
        }
      }

      // Toggle modal card
      function toggleAccountCard() {
        const card = document.getElementById("account-card");
        card.classList.toggle("open");

        // Add or remove event listener based on modal state
        if (card.classList.contains("open")) {
          document.addEventListener("click", closeAccountCardOutside);
        } else {
          document.removeEventListener("click", closeAccountCardOutside);
        }
      }

      // Close modal card when clicking outside
      function closeAccountCardOutside(event) {
        const card = document.getElementById("account-card");
        const cardTrigger = document.querySelector(".button"); // Button or element that opens the modal

        if (
          !card.contains(event.target) &&
          !cardTrigger.contains(event.target)
        ) {
          card.classList.remove("open");
          document.removeEventListener("click", closeAccountCardOutside);
        }
      }

      function copyAccountNumber() {
        const accountNumber = "<?= $accountNumber ?>";
        navigator.clipboard.writeText(accountNumber);
        alert("Account number copied!");
      }
    </script>
  </head>
  <body>
    <!-- Overlay for background blur when sidebar is open -->
    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <!-- Header -->
    <div class="header">
      <span class="menu-icon" onclick="toggleSidebar()">&#9776;</span>
      <a href="index.php" style="width: 5vw;"><img src="assets/icons/userr.jpeg" alt="Profile" class="profile-pic"/></a>
      <img
        src="assets/icons/user.jpg"
        alt="Profile"
        class="profile-pic"
      />
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard">
      <div class="wallet-card">
        <div class="balance">
          <div class="left">
            <span class="title" style="padding-left:10vh;">Total Balance</span>
            <h1 class="total">
              <span class="amount-span">$<?= $bal ?></span>
            </h1>
          </div>
          <div class="right">
            <a href="#" class="button" onclick="#">
              <i class="fas fa-plus"></i>
            </a>
          </div>
        </div>
        <div id="account-card" class="account-card">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title">Account Information</h5>
            </div>
            <div class="modal-body">
              <div class="form-group">
                <label class="label">Account Name</label>
                <input class="account-text" value="Bong Choi" readonly />
              </div>
              <div class="form-group">
                <label class="label">Account Number</label>
                <input
                  class="account-text"
                  id="accountNumber"
                  value="<?= $accountNumber ?>"
                  readonly
                />
              </div>
              <button class="copy-btn" onclick="copyAccountNumber()">
                Copy
              </button>
            </div>
          </div>
        </div>
        <div class="wallet-card-footer">
          <div class="item">
            <a href="withdraw.php">
              <div class="icon-wrapper bg-dark">
                <i class="fa fa-arrow-down"></i>
              </div>
            </a>
            <div><strong>Withdraw</strong></div>
          </div>
          <div class="item">
            <a href="foriegn_transfer.php">
              <div class="icon-wrapper bg-dark">
                <i class="fa fa-arrow-right"></i>
              </div>
            </a>
            <div><strong>Send</strong></div>
          </div>
          <div class="item">
            <a href="cardShow.php">
              <div class="icon-wrapper bg-dark">
                <i class="fa fa-credit-card"></i>
              </div>
            </a>
            <div><strong>Cards</strong></div>
          </div>
          <div class="item">
            <a href="loan.php">
              <div class="icon-wrapper bg-dark">
                <i class="fa-solid fa-hand-holding-dollar"></i>
              </div>
            </a>
            <div><strong>Loan</strong></div>
          </div>
        </div>
      </div>

      <div class="section">
        <div class="row mt-2">
          <div class="col-6">
            <div class="stat-box">
              <div class="title">Balance (EURO)</div>
              <?php
/*
|--------------------------------------------------------------------------
| GET USER EURO BALANCE
|--------------------------------------------------------------------------
*/

$euroBalance = "0.00";

if(isset($_SESSION['user_id'])){

    $uid = $_SESSION['user_id'];

    $query = mysqli_query(
        $connect,
        "SELECT actbal FROM users WHERE id='$uid' LIMIT 1"
    );

    if($query && mysqli_num_rows($query) > 0){

        $userdata = mysqli_fetch_assoc($query);

        $usdBalance = (float)$userdata['actbal'];

        /*
        |--------------------------------------------------------------------------
        | DEFAULT RATE
        |--------------------------------------------------------------------------
        */
        $exchangeRate = 0.93;

        /*
        |--------------------------------------------------------------------------
        | FETCH LIVE USD → EUR RATE
        |--------------------------------------------------------------------------
        */
        $api = @file_get_contents("https://open.er-api.com/v6/latest/USD");

        if($api){

            $json = json_decode($api, true);

            if(isset($json['rates']['EUR'])){

                $exchangeRate = (float)$json['rates']['EUR'];
            }
        }

        /*
        |--------------------------------------------------------------------------
        | CONVERT
        |--------------------------------------------------------------------------
        */
        $euroBalance = number_format(
            $usdBalance * $exchangeRate,
            2
        );
    }
}
?>


    <div class="value text-success">
        <span class="amount-span">
            €<?= $euroBalance ?>
        </span>
    </div>

            </div>

            <div class="stat-box">
              <div class="title">Account Type</div>
              <div class="value">
                <span class="amount-span">Savings</span>
              </div>
            </div>
          </div>
        </div>
        <div class="row mt-2">
          <div class="col-6">
            <div class="stat-box">
              <div class="title">Total Expenses</div>
              <div class="value text-success">
                <span class="amount-span">$0.0</span>
              </div>
            </div>

            <div class="stat-box">
              <div class="title">Account Type</div>
              <div class="value">
                <span class="amount-span">Savings</span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="section mt-4" load-transaction="true">
        <div class="section-heading">
          <h2 class="title">Recent Transactions</h2>
        </div>
<div class="transactions" id="transactionTableBody">

<?php
$sqlTxn = "SELECT * FROM localtransfers 
           WHERE userid='$id' 
           ORDER BY id DESC 
           LIMIT 4";

$resultTxn = mysqli_query($connect, $sqlTxn);

if($resultTxn && mysqli_num_rows($resultTxn) > 0){

    while($row = mysqli_fetch_assoc($resultTxn)){

        $name = htmlspecialchars($row['name']);
        $amount = number_format($row['amt'], 2);
        $date = $row['createddate'];
        $type = $row['ttype'];

        $sign = ($type == "Debit") ? "-" : "+";
        $color = ($type == "Debit") ? "#e74c3c" : "#2ecc71";
?>

  <div class="item">
    <div class="left-detail">
      <div class="left-detail-info">
        <strong><?= $name ?></strong>
        <p><?= $date ?></p>
      </div>
    </div>

    <div class="right-detail">
      <div class="price" style="color:<?= $color ?>">
        <?= $sign ?>$<?= $amount ?>
      </div>
    </div>
  </div>

<?php
    }

} else {
?>
  <div class="item">
    <div class="left-detail">
      <div class="left-detail-info">
        <strong>No Transactions Yet</strong>
        <p>---</p>
      </div>
    </div>
  </div>
<?php } ?>

</div>

<!-- loader -->
<div id="txn-loader" style="text-align:center; display:none; padding:10px;">
  Loading more...
</div>

        <button class="btn btn-sm btn-dark mt-3" id=" ">Load More</button>
      </div>
    </div>

    <!-- sidebar -->
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <div class="menu-header">
        <div class="profile-box">
          <img
            src="assets/icons/user.jpg"
            alt="Profile"
            class="profile-pic"
          />
          <div class="in">
            <strong><?= $fullname ?></strong>
            <div class="muted-text"><?= $accountNumber ?></div>
          </div>
        </div>
        <button
          class="close-btn"
          onclick="toggleSidebar()"
          aria-label="Close Sidebar"
        >
          &#10006;
        </button>
      </div>

      <!-- Balance -->
      <div class="sidebar-balance">
        <div class="listview-title">Account Balance</div>
        <div class="in">
          <h1 class="amount">
            <span class="amount-span">$<?= $bal ?></span>
          </h1>
        </div>
      </div>
      <!-- menu of side bar -->

      <div class="unique-menu-container">
        <div class="listview-title mt-1" style="margin-left: 20px">
          Transfers
        </div>
        <ul class="unique-listview">
            <a href="local_transfer.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fa-solid fa-money-bill-transfer"></i>
                <!-- Transfer Icon -->
              </div>
              <span class="unique-menu-text">Local Transfer</span>
            </a>
          </li>
          <li>
            <a href="foriegn_transfer.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fa-solid fa-right-left"></i>
                <!-- Transfer Icon -->
              </div>
              <span class="unique-menu-text">Foriegn Transfer</span>
            </a>
          </li>
        </ul>

        <div class="listview-title mt-1" style="margin-left: 20px">
         Request
        </div>
        <ul class="unique-listview">
          <li>
            <a href="cardPage.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-credit-card"></i>
                <!-- Card Control Icon -->
              </div>
              <span class="unique-menu-text">Card Control</span>
            </a>
          </li>
        </ul>
        <div class="listview-title mt-1" style="margin-left: 20px">Transaction History</div>
        <ul class="unique-listview">
          <li>
            <a href="local_history.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-caret-up"></i>
                <!-- Outward Transfer Icon -->
              </div>
              <span class="unique-menu-text">Local History</span>
            </a>
          </li>
          <li>
            <a href="foreign_history.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-caret-down"></i>
                <!-- Inward Transfer Icon -->
              </div>
              <span class="unique-menu-text">Foreign History</span>
            </a>
          </li>
          <li>
            <a href="withdraw_history.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-caret-down"></i>
                <!-- Inward Transfer Icon -->
              </div>
              <span class="unique-menu-text">Withdraw History</span>
            </a>
          </li>
        </ul>

        <div class="listview-title mt-1" style="margin-left: 20px">
          Management
        </div>
        <ul class="unique-listview">
          <li>
            <a href="profile.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-user-circle"></i>
                <!-- Account Icon -->
              </div>
              <span class="unique-menu-text">Account</span>
            </a>
          </li>
        </ul>

        <div class="listview-title mt-1" style="margin-left: 20px">More</div>
        <ul class="unique-listview">
          <li>
            <a href="index.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-home"></i>
                <!-- Home Icon -->
              </div>
              <span class="unique-menu-text">Home</span>
            </a>
          </li>
          <li>
            <a href="includes/logoutsub.php" class="unique-item">
              <div class="unique-icon-box">
                <i class="fas fa-sign-out-alt"></i>
                <!-- Log Out Icon -->
              </div>
              <span class="unique-menu-text">Log Out</span>
            </a>
          </li>
        </ul>
      </div>

      <!-- FontAwesome CDN -->
      <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"
      />
    </div>
    <!-- side bar -->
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
