<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    require_once 'includes/db_connect.php';

    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header("Location: ../signup.html?error=emptyfields&username=" . urlencode($username) . "&email=" . urlencode($email));
        exit();
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../signup.html?error=invalidemail&username=" . urlencode($username));
        exit();
    }

    if (strlen($password) < 6) {
        header("Location: ../signup.html?error=passwordshort&username=" . urlencode($username) . "&email=" . urlencode($email));
        exit();
    }

    if ($password !== $confirm_password) {
        header("Location: ../signup.html?error=passwordsdontmatch&username=" . urlencode($username) . "&email=" . urlencode($email));
        exit();
    }

    $sql_check = "SELECT id FROM users WHERE username = ? OR email = ?";
    $stmt_check = $conn->prepare($sql_check);

    if ($stmt_check === false) {
        error_log("MySQL prepare error (check user/email): " . $conn->error);
        header("Location: ../signup.html?error=sqlerror");
        exit();
    }

    $stmt_check->bind_param("ss", $username, $email);
    $stmt_check->execute();
    $stmt_check->store_result();

    if ($stmt_check->num_rows > 0) {
        $stmt_check->close();
        $conn->close();
        header("Location: ../signup.html?error=userexists&username=" . urlencode($username) . "&email=" . urlencode($email));
        exit();
    }
    $stmt_check->close();

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    if ($hashed_password === false) {
        error_log("Password hashing failed for user: " . $username);
        header("Location: ../signup.html?error=hashfail");
        exit();
    }


    $sql_insert = "INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)";
    $stmt_insert = $conn->prepare($sql_insert);

    if ($stmt_insert === false) {
        error_log("MySQL prepare error (insert user): " . $conn->error);
        header("Location: ../signup.html?error=sqlerror");
        exit();
    }

    $stmt_insert->bind_param("sss", $username, $email, $hashed_password);

    if ($stmt_insert->execute()) {
        $stmt_insert->close();
        $conn->close();
        header("Location: ../login.html?signup=success");
        exit();
    } else {
        error_log("MySQL execute error (insert user): " . $stmt_insert->error);
        $stmt_insert->close();
        $conn->close();
        header("Location: ../signup.html?error=registrationfailed");
        exit();
    }

} else {
    header("Location: ../signup.html");
    exit();
}
?>