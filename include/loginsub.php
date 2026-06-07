<?php

require_once('connection.php');

if (isset($_POST['submit'])) {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($email == '' || $password == '') {
        header("Location: ../admin/adminlogin.php?error=All fields are required");
        exit();
    }

    $email = mysqli_real_escape_string($connect, $email);

    $sql = "SELECT * FROM admin WHERE email='$email'";
    $result = mysqli_query($connect, $sql);

    if (mysqli_num_rows($result) > 0) {

        $row = mysqli_fetch_assoc($result);

        // ✅ correct password check
        if (password_verify($password, $row['password'])) {

            session_start();
            $_SESSION['adminemail'] = $row['email'];
            $_SESSION['adminid'] = $row['id'];

            header("Location: ../admin/admindashboard.php");
            exit();

        } else {
            header("Location: ../admin/adminlogin.php?error=Incorrect password");
            exit();
        }

    } else {
        header("Location: ../admin/adminlogin.php?error=Email does not exist");
        exit();
    }
}

?>