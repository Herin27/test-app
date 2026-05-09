<?php
session_start();
$conn = new mysqli("localhost", "root", "", "task_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

function clean($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}
?>