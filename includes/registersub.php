<?php

ob_start(); // IMPORTANT: prevents header issues

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

require_once './PHPMailer/src/Exception.php';
require_once './PHPMailer/src/PHPMailer.php';
require_once './PHPMailer/src/SMTP.php';

require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // =========================
    // GET FORM VALUES
    // =========================
    $fname    = trim($_POST['fname'] ?? '');
    $lname    = trim($_POST['lname'] ?? '');
    $mname    = trim($_POST['mname'] ?? '');

    $password = trim($_POST['password'] ?? '');
    $confirm  = trim($_POST['confirm'] ?? '');

    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');

    $occ      = trim($_POST['occupation'] ?? '');
    $dob      = trim($_POST['dob'] ?? '');

    $gender   = trim($_POST['gender'] ?? '');
    $address  = trim($_POST['address'] ?? '');

    $account_currency = trim($_POST['account_currency'] ?? '');
    $acttype          = trim($_POST['acttype'] ?? '');

    $country  = trim($_POST['country'] ?? '');
    $city     = trim($_POST['city'] ?? '');
    $zip_code = trim($_POST['zip_code'] ?? '');

    $status = 'active';

    // =========================
    // VALIDATION
    // =========================
    if (
        empty($fname) || empty($lname) || empty($password) || empty($confirm) ||
        empty($email) || empty($phone) || empty($occ) || empty($dob) ||
        empty($gender) || empty($address) || empty($account_currency) ||
        empty($acttype) || empty($country) || empty($city) || empty($zip_code)
    ) {
        header("Location: ../Account/Register.php?error=" . urlencode("All fields are required"));
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../Account/Register.php?error=" . urlencode("Invalid email address"));
        exit();
    }

    if ($password !== $confirm) {
        header("Location: ../Account/Register.php?error=" . urlencode("Passwords do not match"));
        exit();
    }

    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // =========================
    // CHECK EMAIL
    // =========================
    $checkStmt = $connect->prepare("SELECT id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $resultCheck = $checkStmt->get_result();

    if ($resultCheck->num_rows > 0) {
        header("Location: ../Account/Register.php?error=" . urlencode("Email already exists"));
        exit();
    }

    // =========================
    // INSERT USER
    // =========================
    $fullname = $fname . ' ' . $lname;
    $accountNumber = mt_rand(1000000000, 9999999999);

    $stmt = $connect->prepare("
        INSERT INTO users (
            actnum, fname, lname, mname, password, email, phone,
            occ, dob, status, gender, address,
            account_type, account_currency, country, city, zip_code
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "issssssssssssssss",
        $accountNumber,
        $fname,
        $lname,
        $mname,
        $hashedPassword,
        $email,
        $phone,
        $occ,
        $dob,
        $status,
        $gender,
        $address,
        $acttype,
        $account_currency,
        $country,
        $city,
        $zip_code
    );

    if ($stmt->execute()) {

        // =========================
        // SESSION SAFE START
        // =========================
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['user_email'] = $email;

        // =========================
        // EMAIL CONTENT
        // =========================
        $md = date('Y-m-d h:i:sa');

        $msg = "
        <h1>Application For New Account</h1>
        <p>A request was made on the banking system for account creation.</p>
        <p>
        <strong>First Name:</strong> {$fname}<br>
        <strong>Middle Name:</strong> {$mname}<br>
        <strong>Last Name:</strong> {$lname}<br>
        <strong>Email:</strong> {$email}<br>
        <strong>Phone:</strong> {$phone}<br>
        <strong>Gender:</strong> {$gender}<br>
        <strong>Occupation:</strong> {$occ}<br>
        <strong>Date Of Birth:</strong> {$dob}<br>
        <strong>Address:</strong> {$address}<br>
        <strong>Account Type:</strong> {$acttype}<br>
        <strong>Date:</strong> {$md}
        </p>
        ";

        // =========================
        // NON-BLOCKING EMAIL (IMPORTANT FIX)
        // =========================
        register_shutdown_function(function () use ($email, $fullname, $msg) {
            addemail('support@vystracreditunion.com', $msg);
            regemail($email, $fullname);
        });

        // =========================
        // CLEAN OUTPUT + REDIRECT
        // =========================
        if (ob_get_length()) {
            ob_end_clean();
        }

        header("Location: ../Account/Login.php", true, 302);
        exit();

    } else {
        header("Location: ../Account/Register.php?error=" . urlencode("Registration failed"));
        exit();
    }

} else {
    header("Location: ../index.php?error=" . urlencode("Invalid request"));
    exit();
}


// ==========================================
// EMAIL FUNCTIONS
// ==========================================

function addemail($email, $mailcontent)
{
    $send = new PHPMailer(true);

    try {
        $send->isSMTP();
        $send->Host       = 'smtp.hostinger.com';
        $send->SMTPAuth   = true;
        $send->Username   = 'support@acmestrust.com';
        $send->Password   = 'Support@2025%';
        $send->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $send->Port       = 465;

        $send->setFrom('support@acmestrust.com', 'Acmestrust');
        $send->addAddress($email);

        $send->isHTML(true);
        $send->Subject = 'Account Opening';
        $send->Body    = $mailcontent;

        return $send->send();

    } catch (Exception $e) {
        error_log("Admin email failed: " . $e->getMessage());
        return false;
    }
}

function regemail($email, $fullname)
{
    $mailcontent = "
    <h1>Application Approval</h1>
    <p>Good day {$fullname}, we received your account opening request.</p>
    <p>We will review your information and get back to you shortly.</p>
    <br>
    <p>Team Acmestrust</p>
    ";

    $send = new PHPMailer(true);

    try {
        $send->isSMTP();
        $send->Host       = 'smtp.hostinger.com';
        $send->SMTPAuth   = true;
        $send->Username   = 'support@acmestrust.com';
        $send->Password   = 'Support@2025%';
        $send->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $send->Port       = 465;

        $send->setFrom('support@acmestrust.com', 'Acmestrust');
        $send->addAddress($email);

        $send->isHTML(true);
        $send->Subject = 'Account Opening';
        $send->Body    = $mailcontent;

        return $send->send();

    } catch (Exception $e) {
        error_log("User email failed: " . $e->getMessage());
        return false;
    }
}
?>