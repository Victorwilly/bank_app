<?php
session_start();
require_once('connection.php');

if (!isset($_SESSION['email'])) {
    header("Location: ../index.php?error=" . urlencode("please login first"));
    exit();
}

$email = $_SESSION['email'];

/*
|--------------------------------------------------------------------------
| GET USER (IMPORTANT FOR STATUS CHECK)
|--------------------------------------------------------------------------
*/
$sqlUser = "SELECT actbal, status FROM users WHERE email='$email' LIMIT 1";
$resultUser = mysqli_query($connect, $sqlUser);

if (!$resultUser || mysqli_num_rows($resultUser) == 0) {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("user not found"));
    exit();
}

$user = mysqli_fetch_assoc($resultUser);
$actbal = (float)$user['actbal'];
$status = strtolower(trim($user['status']));

/*
|--------------------------------------------------------------------------
| BLOCK RESTRICTED ACCOUNTS
|--------------------------------------------------------------------------
*/
if ($status === "restricted") {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("Account is Restricted. Transfers disabled."));
    exit();
}

/*
|--------------------------------------------------------------------------
| GET POST DATA
|--------------------------------------------------------------------------
*/
$name    = trim($_POST['name'] ?? '');
$iban    = trim($_POST['iban'] ?? '');
$bic     = trim($_POST['bic'] ?? '');
$amt     = (float) ($_POST['amt'] ?? 0);
$bank    = trim($_POST['bank'] ?? '');
$actnum  = trim($_POST['actnum'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($name == "" || $iban == "" || $bic == "" || $amt <= 0 || $bank == "" || $actnum == "" || $address == "") {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("all fields are required"));
    exit();
}

/*
|--------------------------------------------------------------------------
| BALANCE CHECK
|--------------------------------------------------------------------------
*/
if ($amt > $actbal) {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("insufficient funds"));
    exit();
}

/*
|--------------------------------------------------------------------------
| CLEAN DATA
|--------------------------------------------------------------------------
*/
$name    = mysqli_real_escape_string($connect, $name);
$iban    = mysqli_real_escape_string($connect, $iban);
$bic     = mysqli_real_escape_string($connect, $bic);
$amt     = mysqli_real_escape_string($connect, $amt);
$bank    = mysqli_real_escape_string($connect, $bank);
$actnum  = mysqli_real_escape_string($connect, $actnum);
$address = mysqli_real_escape_string($connect, $address);

$md = date("Y-m-d h:i:sa");

/*
|--------------------------------------------------------------------------
| UPDATE BALANCE
|--------------------------------------------------------------------------
*/
$newBal = $actbal - $amt;

$sql2 = "UPDATE users SET actbal='$newBal' WHERE email='$email'";
$result2 = mysqli_query($connect, $sql2);

if (!$result2) {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("error processing request"));
    exit();
}

/*
|--------------------------------------------------------------------------
| INSERT TRANSACTION
|--------------------------------------------------------------------------
*/
$sql = "INSERT INTO withdraw
(type, email, bic, name, iban, bank, account, amount, address, createddate)
VALUES
('foreign_transfer','$email','$bic','$name','$iban','$bank','$actnum','$amt','$address','$md')";

$result = mysqli_query($connect, $sql);

if (!$result) {
    header("Location: ../foriegn_transfer.php?error=" . urlencode("error completing request"));
    exit();
}

/*
|--------------------------------------------------------------------------
| SUCCESS RESPONSE
|--------------------------------------------------------------------------
*/
header("Location: ../foriegn_transfer.php?success=" . urlencode("transfer successful"));
exit();
?>