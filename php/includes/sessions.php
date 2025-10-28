<?php

// Porneste sesiunea daca e oprita
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

/**
 * Verif daca utilizatorul este logat
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: ../login.html?error=accessdenied");
        exit();
    }
}

/**
 * Logare utilizator
 * @param int id
 * @param string nume
 */
function loginUser($userId, $username) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $userId;
    $_SESSION['username'] = $username;
    $_SESSION['loggedIn'] = true;
    error_log("sessions.php: loginUser - User ID: " . $userId . ", Username: " . $username);
}

function logoutUser() {
    $_SESSION = array();

    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }

    session_destroy();
}
?>