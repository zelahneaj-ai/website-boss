<?php
header('Content-Type: application/json');
require_once 'db.php';

$action = $_GET['action'] ?? '';

if ($action === 'inquiries') {
    $result = $conn->query("SELECT name, email, message, timestamp FROM inquiries ORDER BY id DESC");
    $inquiries = [];
    while ($row = $result->fetch_assoc()) {
        $inquiries[] = $row;
    }
    echo json_encode(["success" => true, "data" => $inquiries]);
} elseif ($action === 'clients') {
    $result = $conn->query("SELECT name, email, company, timestamp FROM clients ORDER BY id DESC");
    $clients = [];
    while ($row = $result->fetch_assoc()) {
        $clients[] = $row;
    }
    echo json_encode(["success" => true, "data" => $clients]);
} else {
    echo json_encode(["success" => false, "error" => "Invalid action."]);
}

$conn->close();
?>
