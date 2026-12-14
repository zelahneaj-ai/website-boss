<?php
header('Content-Type: application/json');
require_once 'db.php';

$result = $conn->query("SELECT item_title, item_type, view_count FROM views ORDER BY view_count DESC");
$views = [];
while ($row = $result->fetch_assoc()) {
    $views[] = $row;
}

echo json_encode(["success" => true, "data" => $views]);
$conn->close();
?>
