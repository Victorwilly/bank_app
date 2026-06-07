<?php
session_start();

require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // =========================
    // VALIDATION
    // =========================
    if (empty($email) || empty($password)) {
        header("Location: ../login.php?error=Email and password are required");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../login.php?error=Invalid email format");
        exit;
    }

    // =========================
    // FETCH USER
    // =========================
    $sql = "SELECT id, email, password FROM users WHERE email = ? LIMIT 1";

    if ($stmt = $conn->prepare($sql)) {

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {

            $stmt->bind_result($id, $dbEmail, $dbPassword);
            $stmt->fetch();

            // =========================
            // PASSWORD VERIFY (FIX)
            // =========================
            if (password_verify($password, $dbPassword)) {

                // Regenerate session for security
                session_regenerate_id(true);

                $_SESSION['user_id'] = $id;
                $_SESSION['email'] = $dbEmail;
                $_SESSION['logged_in'] = true;

                // Redirect to dashboard
                header("Location: ../dashboard.php");
                exit;

            } else {
                header("Location: ../Account/Login.php?error=Invalid password");
                exit;
            }

        } else {
            header("Location: ../Account/Login.php?error=No account found with this email");
            exit;
        }

        $stmt->close();

    } else {
        header("Location: ../Account/Login.php?error=Database connection error");
        exit;
    }

} else {
    header("Location:../Account/Login.php");
    exit;
}

$conn->close();
?>