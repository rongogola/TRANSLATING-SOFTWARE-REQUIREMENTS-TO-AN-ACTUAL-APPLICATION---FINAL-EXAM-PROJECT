<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "inventory_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

function log_action($conn, $username, $description) {
    $username = mysqli_real_escape_string($conn, $username);
    $description = mysqli_real_escape_string($conn, $description);
    mysqli_query($conn, "INSERT INTO audit_logs (username, action_description) VALUES ('$username', '$description')");
}
?>
