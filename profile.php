<?php
  require_once('includes/connection.php');
  $fullname ='';
  $email ='';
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

    <div class="profile-body">
        <div class="profile-card">
          
          <div class="cover-photo">
            <img src="assets/icons/user.jpg" alt="Cover Photo" />
          </div>
      
          
          <div class="profile-section1">
            <div class="profile-photo">
              <img src="assets/icons/user.jpg" alt="Profile Photo" />
            </div>
            <div class="profile-info">
              <h2><?= $fullname ?></h2>

            </div>
          </div>
      
          
          <div class="account-overview">
            <h3>Account Overview</h3>
            <div class="account-info">
              <div class="info-item">
                <span><i class="fas fa-user"></i>
                  Account Name</span>
                <span><?= $fullname ?></span>
              </div>
              <div class="info-item">
                <span><i class="fas fa-file-invoice"></i>
                  Account Number</span>
                <span><?= $accountNumber ?></span>
              </div>
              <div class="info-item">
                <span><i class="fas fa-envelope"></i>
                  Email</span>
                <span><?= $email ?></span>
              </div>
              <div class="info-item">
                <span><i class="fas fa-phone"></i>
                  Phone Number</span>
                <span><?= $phone ?></span>
              </div>
              <?php
/*
|--------------------------------------------------------------------------
| ACCOUNT STATUS CHECK
|--------------------------------------------------------------------------
*/
$isRestricted = (strtolower(trim($status)) == 'restricted');
$isActive = (strtolower(trim($status)) == 'active');
?>

<div class="info-item">
    <span>
        <i class="fas fa-home"></i> Account Status
    </span>

    <span
        style="
            padding:6px 12px;
            border-radius:20px;
            font-size:13px;
            font-weight:600;

            background:
            <?= $isRestricted
                ? '#ffebee'
                : '#e8f5e9'; ?>;

            color:
            <?= $isRestricted
                ? '#c62828'
                : '#2e7d32'; ?>;
        "
    >
        <?= htmlspecialchars($status) ?>
    </span>
</div>

<?php if($isRestricted): ?>

<!-- RESTRICTED MESSAGE -->
<div
    style="
        background:#ffebee;
        color:#c62828;
        padding:14px;
        border-radius:12px;
        margin-top:15px;
        font-weight:600;
        text-align:center;
    "
>
    Your account is restricted.
    Transfers and withdrawals are disabled.
</div>

<?php elseif($isActive): ?>

<!-- ACTIVE MESSAGE -->
<div
    style="
        background:#e8f5e9;
        color:#2e7d32;
        padding:14px;
        border-radius:12px;
        margin-top:15px;
        font-weight:600;
        text-align:center;
    "
>
    Your account is active.
    You can perform transfers and withdrawals.
</div>

<?php endif; ?>

<!-- ACTION BUTTONS -->
<div style="display:flex; gap:10px; margin-top:20px;">

    <!-- WITHDRAW -->
    <a
        href="<?= $isRestricted ? '#' : 'withdraw.php' ?>"
        class="button <?= $isRestricted ? 'disabled-btn' : '' ?>"
        <?= $isRestricted ? 'onclick="return false;"' : '' ?>
    >
        Withdraw
    </a>

    <!-- TRANSFER -->
    <a
        href="<?= $isRestricted ? '#' : 'foriegn_transfer.php' ?>"
        class="button <?= $isRestricted ? 'disabled-btn' : '' ?>"
        <?= $isRestricted ? 'onclick="return false;"' : '' ?>
    >
        Transfer
    </a>

</div>

<style>
.disabled-btn{
    opacity:0.5 !important;
    pointer-events:none !important;
    cursor:not-allowed !important;
}
</style>
            </div>
          </div>
      
          
          <div class="login-info">
            <p><strong>Account Logged From:</strong></p>
            <p><i class="fas fa-desktop"></i> Server 12121212</p>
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
