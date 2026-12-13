<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $to = trim($_POST['to'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($to) || empty($subject) || empty($message)) {
        echo json_encode(["success" => false, "error" => "Recipient, subject, and message are required."]);
        exit();
    }

    $headers = "From: admin@jhetech.site.je\r\n";
    $headers .= "Reply-To: admin@jhetech.site.je\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    if (mail($to, $subject, $message, $headers)) {
        echo json_encode(["success" => true, "message" => "Email sent successfully to " . $to]);
    } else {
        echo json_encode(["success" => false, "error" => "Failed to send email. Please check server mail configuration."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "Invalid request method."]);
}
?>
