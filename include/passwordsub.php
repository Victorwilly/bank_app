<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('connection.php');

if (!$connect) {
    die("DB Connection Failed: " . mysqli_connect_error());
}

if (isset($_POST['submit'])) {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email == "" || $password == "") {
        die("Email and password required");
    }

    $email = mysqli_real_escape_string($connect, $email);

    $check = mysqli_query($connect, "SELECT * FROM admin WHERE email='$email'")
        or die("SQL Error: " . mysqli_error($connect));

    if (mysqli_num_rows($check) == 0) {
        die("Email not found");
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $update = mysqli_query($connect, "
        UPDATE admin 
        SET password='$hashed_password' 
        WHERE email='$email'
    ") or die("Update Error: " . mysqli_error($connect));

    echo "Password updated successfully";
}
?>