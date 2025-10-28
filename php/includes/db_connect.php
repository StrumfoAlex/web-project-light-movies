<?php

define('DB_SERVER', 'localhost');

define('DB_USERNAME', 'root');

define('DB_PASSWORD', '');

define('DB_NAME', 'mymdb');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    error_log("MySQL connection error: " . $conn->connect_error);
    die("We're sorry, we're experiencing technical difficulties. Please try again later.");
}
if (!$conn->set_charset("utf8mb4")) {
    error_log("Error setting character set utf8mb4: " . $conn->error);
}
?>