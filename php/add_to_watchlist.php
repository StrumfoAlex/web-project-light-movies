<?php

require_once 'includes/sessions.php';
require_once 'includes/db_connect.php';

header('Content-Type: application/json');
$response = ['success' => false, 'message' => 'Something did not work.'];

if (!isLoggedIn()) {
    $response['message'] = 'You must be logged in to add to watchlist.';
    $response['action'] = 'redirect_login';
    echo json_encode($response);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['movie_id'])) {
    $user_id = $_SESSION['user_id'];
    $movie_id = filter_input(INPUT_POST, 'movie_id', FILTER_VALIDATE_INT);

    if ($movie_id && $movie_id > 0) {
        // Verifica daca filmul exista
        $movie_check_sql = "SELECT id FROM movies WHERE id = ?";
        $movie_stmt = $conn->prepare($movie_check_sql);
        if ($movie_stmt) {
            $movie_stmt->bind_param("i", $movie_id);
            $movie_stmt->execute();
            $movie_stmt->store_result();
            if ($movie_stmt->num_rows == 0) {
                $response['message'] = "The specified movie was not found in the database.";
                $movie_stmt->close();
                $conn->close();
                echo json_encode($response);
                exit();
            }
            $movie_stmt->close();
        } else {
            $response['message'] = "Error checking the movie: " . $conn->error;
            error_log("Error checking the film (preparation): " . $conn->error);
            $conn->close();
            echo json_encode($response);
            exit();
        }


        // Verifica dacă nu e deja in watchlist
        $check_sql = "SELECT id FROM watchlist_items WHERE user_id = ? AND movie_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        if ($check_stmt) {
            $check_stmt->bind_param("ii", $user_id, $movie_id);
            $check_stmt->execute();
            $check_stmt->store_result();

            if ($check_stmt->num_rows == 0) {
                $insert_sql = "INSERT INTO watchlist_items (user_id, movie_id) VALUES (?, ?)";
                $insert_stmt = $conn->prepare($insert_sql);
                if ($insert_stmt) {
                    $insert_stmt->bind_param("ii", $user_id, $movie_id);
                    if ($insert_stmt->execute()) {
                        $response = ['success' => true, 'message' => 'Added to watchlist!'];
                    } else {
                        $response['message'] = "Error adding to database: " . $insert_stmt->error;
                        error_log("Error adding to database (execute): " . $insert_stmt->error);
                    }
                    $insert_stmt->close();
                } else {
                     $response['message'] = "Error preparing insert query: " . $conn->error;
                     error_log("Error preparing insert query: " . $conn->error);
                }
            } else {
                $response = ['success' => true, 'message' => 'The film is already on the watchlist.'];
            }
            $check_stmt->close();
        } else {
             $response['message'] = "Error preparing watchlist check query: " . $conn->error;
             error_log("Error preparing watchlist check query: " . $conn->error);
        }
    } else {
        $response['message'] = "Invalid or missing movie ID.";
    }
} else {
    $response['message'] = "Invalid method or missing movie ID.";
}

$conn->close();
echo json_encode($response);
exit();
?>