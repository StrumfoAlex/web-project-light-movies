<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    require_once 'includes/db_connect.php';
    require_once 'includes/sessions.php';

    $identifier = trim($_POST['identifier']);
    $password = $_POST['password'];

    error_log("login_process.php: identifier = " . $identifier);
    error_log("login_process.php: password (raw) = " . $password);

    if (empty($identifier) || empty($password)) {
        error_log("login_process.php: Empty fields");
        header("Location: ../login.html?error=emptyfields&identifier=" . urlencode($identifier));
        exit();
    }

    $sql = "SELECT id, username, password_hash FROM users WHERE username = ? OR email = ?";
    $stmt = $conn->prepare($sql);

    if ($stmt === false) {
        error_log("MySQL prepare error (login select): " . $conn->error);
        header("Location: ../login.html?error=sqlerror");
        exit();
    }

    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result === false) {
        error_log("MySQL execute error (get_result): " . $stmt->error);
        header("Location: ../login.html?error=sqlerror");
        exit();
    }

    if ($user = $result->fetch_assoc()) {
        error_log("login_process.php: User found in DB: " . $user['username']);
        if (password_verify($password, $user['password_hash'])) {
            error_log("login_process.php: Password verified");
            loginUser($user['id'], $user['username']);

            $stmt->close();
            $conn->close();
            header("Location: ../index.html?login=success");
            exit();
        } else {
            error_log("login_process.php: Wrong password");
            $stmt->close();
            $conn->close();
            header("Location: ../login.html?error=wrongpassword&identifier=" . urlencode($identifier));
            exit();
        }
    } else {
        error_log("login_process.php: User not found");
        $stmt->close();
        $conn->close();
        header("Location: ../login.html?error=nouser&identifier=" . urlencode($identifier));
        exit();
    }

} else {
    error_log("login_process.php: Invalid request method");
    header("Location: ../login.html");
    exit();
}
?>