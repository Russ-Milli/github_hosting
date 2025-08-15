<?php
// Get raw POST data
$json = file_get_contents('php://input');

// Decode JSON to associative array
$data = json_decode($json, true);

// Check if 'email' is present
if (isset($data['email'])) {
    $email = $data['email'];

    // Example logic: send confirmation email (simplified)
    $subject = "Confirmation Email";
    $message = "Hello, this is your confirmation!";
    $headers = "From: ryanthuku64@gmail.com";

    if (mail($email, $subject, $message, $headers)) {
        echo json_encode(["status" => "success", "message" => "Confirmation email sent."]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to send email."]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Email not provided."]);
}
?>
