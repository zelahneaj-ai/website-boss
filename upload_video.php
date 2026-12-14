<?php
header('Content-Type: application/json');
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $videoUrl = trim($_POST['videoUrl'] ?? '');

    if (empty($title)) {
        echo json_encode(["success" => false, "error" => "Video title is required."]);
        exit();
    }

    $filePath = '';
    $isUrl = 0;

    if (!empty($videoUrl)) {
        $isUrl = 1;
        $filePath = $videoUrl;

        // Universal YouTube URL Parser (handles watch?v=, youtu.be/, shorts/, embed/)
        if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/i', $filePath, $match)) {
            $youtubeId = $match[1];
            $filePath = "https://www.youtube.com/embed/" . $youtubeId;
        }
    } else if (isset($_FILES['videoFile']) && $_FILES['videoFile']['error'] === UPLOAD_ERR_OK) {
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
            $filePath = $targetPath;
            $isUrl = 0;
        } else {
            echo json_encode(["success" => false, "error" => "Failed to move uploaded file."]);
            exit();
        }
    } else {
        echo json_encode(["success" => false, "error" => "Please provide either a video URL or upload a video file."]);
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO videos (title, description, file_path, is_url, timestamp) VALUES (?, ?, ?, ?, NOW())");
    if ($stmt) {
        $stmt->bind_param("sssi", $title, $description, $filePath, $isUrl);
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Video added successfully!", "filePath" => $filePath, "isUrl" => $isUrl]);
        } else {
            echo json_encode(["success" => false, "error" => "Database insert failed: " . $stmt->error]);
        }
        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "Database prepare failed: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}

$conn->close();
?>
