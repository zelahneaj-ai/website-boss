<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $type = trim($_POST['type'] ?? 'project');

    if (empty($title)) {
        echo json_encode(["success" => false, "error" => "Item title is required."]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO views (item_title, item_type, view_count) VALUES (?, ?, 1) ON DUPLICATE KEY UPDATE view_count = view_count + 1");
    if ($stmt) {
        $stmt->bind_param("ss", $title, $type);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "View tracked."]);
        } else {
            echo json_encode(["success" => false, "error" => "Execute failed: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "Prepare failed: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}

$conn->close();
?>
