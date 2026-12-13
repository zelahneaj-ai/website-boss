<?php
header('Content-Type: application/json');
require_once 'db.php';
require_once 'upload_handler.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = password_hash($_POST['password'] ?? '', PASSWORD_BCRYPT);
    $company = trim($_POST['company'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($company) || empty($message)) {
        echo json_encode(["success" => false, "error" => "All required fields must be filled."]);
        exit();
    }

    // Handle file attachment upload
    $attachmentPath = null;
    if (isset($_FILES['attachment'])) {
        $attachmentPath = handleClientUpload($_FILES['attachment']);
    }

    // Insert into clients table
    $stmt1 = $conn->prepare("INSERT INTO clients (name, email, password, company, timestamp) VALUES (?, ?, ?, ?, NOW())");
    $stmt1->bind_param("ssss", $name, $email, $password, $company);
    $stmt1->execute();
    $stmt1->close();

    // Insert into inquiries table for admin view with status Pending and attachment
    $inquiryMessage = "[Client Portal Signup & Request]: " . $message;
    $stmt2 = $conn->prepare("INSERT INTO inquiries (name, email, message, attachment, status, timestamp) VALUES (?, ?, ?, ?, 'Pending', NOW())");
    $fullNameCompany = $name . " (" . $company . ")";
    $stmt2->bind_param("ssss", $fullNameCompany, $email, $inquiryMessage, $attachmentPath);
    $stmt2->execute();
    $stmt2->close();

    echo json_encode(["success" => true, "message" => "Client registered and inquiry submitted successfully."]);
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}

$conn->close();
?>
