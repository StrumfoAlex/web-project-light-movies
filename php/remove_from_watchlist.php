<?php
require_once 'includes/sessions.php';
requireLogin();
require_once 'includes/db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['movie_id'])) {
    $user_id = $_SESSION['user_id'];
    $movie_id = (int)$_POST['movie_id'];

    if ($movie_id > 0) {
        $sql = "DELETE FROM watchlist_items WHERE user_id = ? AND movie_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $movie_id);

        if ($stmt->execute()) {
            header("Location: ../watchlist.php?removed=success");
        } else {
            header("Location: ../watchlist.php?error=removefailed");
        }
        $stmt->close();
    } else {
        header("Location: ../watchlist.php?error=invalidid");
    }
    $conn->close();
    exit();
} else {
    header("Location: ../watchlist.php");
    exit();
}
?>