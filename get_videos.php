<?php
header('Content-Type: application/json');
require_once 'db.php';

$result = $conn->query("SELECT id, title, description, file_path, is_url, timestamp FROM videos ORDER BY id DESC");
$videos = [];
while ($row = $result->fetch_assoc()) {
    $videos[] = [
        "id" => $row['id'],
        "title" => $row['title'],
        "description" => $row['description'],
        "file_path" => $row['file_path'],
        "is_url" => (int)$row['is_url'],
        "timestamp" => $row['timestamp']
    ];
}

echo json_encode(["success" => true, "data" => $videos]);
$conn->close();
?>
