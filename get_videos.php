<?php
header('Content-Type: application/json');
require_once 'db.php';

$result = $conn->query("SELECT title, description, file_path, timestamp FROM videos ORDER BY id DESC");
$videos = [];
while ($row = $result->fetch_assoc()) {
    $videos[] = $row;
}

echo json_encode(["success" => true, "data" => $videos]);
$conn->close();
?>
