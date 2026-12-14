<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if (empty($title)) {
        echo json_encode(["success" => false, "error" => "Video title is required."]);
        exit();
    }

    if (!isset($_FILES['videoFile']) || $_FILES['videoFile']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(["success" => false, "error" => "Please select a valid video file."]);
        exit();
    }

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileExtension = strtolower(pathinfo($_FILES['videoFile']['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['mp4', 'webm', 'mov', 'ogg', 'avi'];

    if (!in_array($fileExtension, $allowedExtensions)) {
        echo json_encode(["success" => false, "error" => "Invalid video format. Allowed: MP4, WebM, MOV."]);
        exit();
    }

    $safeFilename = time() . '_' . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($_FILES['videoFile']['name']));
    $targetPath = $uploadDir . $safeFilename;

    if (move_uploaded_file($_FILES['videoFile']['tmp_name'], $targetPath)) {
        // Save to database if connected
        $stmt = $conn->prepare("INSERT INTO videos (title, description, file_path, timestamp) VALUES (?, ?, ?, NOW())");
        if ($stmt) {
            $stmt->bind_param("sss", $title, $description, $targetPath);
            $stmt->execute();
            $stmt->close();
        }

        echo json_encode(["success" => true, "message" => "Video uploaded successfully!", "filePath" => $targetPath]);
    } else {
        echo json_encode(["success" => false, "error" => "Failed to move uploaded file."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}

$conn->close();
?>
