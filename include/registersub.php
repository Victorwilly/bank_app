<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once('connection.php');

/*
|--------------------------------------------------------------------------
| CHECK DATABASE CONNECTION
|--------------------------------------------------------------------------
*/
if (!$connect) {
    die("Database connection failed: " . mysqli_connect_error());
}

/*
|--------------------------------------------------------------------------
| PROCESS FORM
|--------------------------------------------------------------------------
*/
if (isset($_POST['submit'])) {

    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    /*
    |--------------------------------------------------------------------------
    | VALIDATE INPUTS
    |--------------------------------------------------------------------------
    */
    if (empty($email) || empty($password)) {

        $error = urlencode("All fields are required");

        header("Location: ../admin/adminregister.php?error=$error");
        exit();
    }

    $email = TrimData($email);
    $password = TrimData($password);

    /*
    |--------------------------------------------------------------------------
    | VALIDATE EMAIL
    |--------------------------------------------------------------------------
    */
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $error = urlencode("Invalid email format");

        header("Location: ../admin/adminregister.php?error=$error");
        exit();
    }

    /*
    |--------------------------------------------------------------------------
    | ESCAPE INPUTS
    |--------------------------------------------------------------------------
    */
    $email = mysqli_real_escape_string($connect, $email);

    /*
    |--------------------------------------------------------------------------
    | CHECK IF ADMIN EXISTS
    |--------------------------------------------------------------------------
    */
    $check = "SELECT * FROM admin WHERE email = ?";

    $stmt = mysqli_prepare($connect, $check);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $check_result = mysqli_stmt_get_result($stmt);

    if (mysqli_num_rows($check_result) > 0) {

        $error = urlencode("Admin already exists");

        header("Location: ../admin/adminregister.php?error=$error");
        exit();
    }

    /*
    |--------------------------------------------------------------------------
    | HASH PASSWORD
    |--------------------------------------------------------------------------
    */
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    /*
    |--------------------------------------------------------------------------
    | INSERT ADMIN
    |--------------------------------------------------------------------------
    */
    $sql = "INSERT INTO admin(email, password) VALUES(?, ?)";

    $stmtInsert = mysqli_prepare($connect, $sql);

    mysqli_stmt_bind_param(
        $stmtInsert,
        "ss",
        $email,
        $hashed_password
    );

    $result = mysqli_stmt_execute($stmtInsert);

    /*
    |--------------------------------------------------------------------------
    | SUCCESS / FAILURE
    |--------------------------------------------------------------------------
    */
    if ($result) {

        $success = urlencode("Successful");

        header("Location: ../admin/adminlogin.php?success=$success");
        exit();

    } else {

        $failed = urlencode("Error registering your details");

        header("Location: ../admin/adminregister.php?error=$failed");
        exit();
    }
}

/*
|--------------------------------------------------------------------------
| SANITIZE FUNCTION
|--------------------------------------------------------------------------
*/
function TrimData($data)
{
    $data = htmlspecialchars($data);
    $data = trim($data);
    $data = stripslashes($data);

    return $data;
}

?>