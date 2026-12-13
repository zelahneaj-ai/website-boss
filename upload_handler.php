<?php
// Secure file upload handler for client attachments
function handleClientUpload($file) {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'png', 'jpg', 'jpeg', 'zip'];

    if (!in_array($fileExtension, $allowedExtensions)) {
        return null;
    }

    $safeFilename = time() . '_' . preg_replace("/[^a-zA-Z0-9._-]/", "", basename($file['name']));
    $targetPath = $uploadDir . $safeFilename;

    if (move_uploaded_file($file['tmp_name'], $targetPath)) {
        return $targetPath;
    }

    return null;
}
?>
