<?php
// InfinityFree MySQL Database Connection
// Replace these values with your InfinityFree cPanel MySQL Details (MySQL Hostname, MySQL User, MySQL Password, MySQL Database Name)

$host = "sql310.infinityfree.com"; // e.g. sql100.infinityfree.com
$username = "if0_43686688";          // your mysql username
$password = "YOUR_DB_PASSWORD";     // your cPanel/mysql password
$dbname = "if0_43686688_portfolio_db"; // your mysql database name

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    // Fallback error response in JSON
    header('Content-Type: application/json');
    echo json_encode(["success" => false, "error" => "Database connection failed: " . $conn->connect_error]);
    exit();
}

$conn->set_charset("utf8mb4");
?>
