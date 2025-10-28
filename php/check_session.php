<?php

require_once 'includes/sessions.php';

header('Content-Type: application/json');

if (isLoggedIn()) {
    echo json_encode([
        'loggedIn' => true,
        'userId' => $_SESSION['user_id'] ?? null,
        'username' => $_SESSION['username'] ?? 'User'
    ]);
} else {
    echo json_encode(['loggedIn' => false]);
}
exit();
?>