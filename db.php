<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "inventory_system";
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('esc')) {
    function esc($value) {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
}

?>