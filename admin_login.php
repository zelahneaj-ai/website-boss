<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        echo json_encode(["success" => false, "error" => "Username and password are required."]);
        exit();
    }

    $stmt = $conn->prepare("SELECT password FROM admins WHERE username = ?");
    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $stmt->bind_result($storedPassword);
            $stmt->fetch();

            // Direct match or password_verify if hashed
            if ($password === $storedPassword) {
                echo json_encode(["success" => true, "message" => "Admin login successful."]);
            } else {
                echo json_encode(["success" => false, "error" => "Invalid username or password."]);
            }
        } else {
            echo json_encode(["success" => false, "error" => "Invalid username or password."]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "Database query failed."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}

$conn->close();
?>
