<?php
require 'db.php';

$email = $_GET['email'] ?? '';
$token = $_GET['token'] ?? '';

if ($email && $token) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND token = ?");
    $stmt->bind_param("ss", $email, $token);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        $update = $conn->prepare("UPDATE users SET verified = 1, token = NULL WHERE email = ?");
        $update->bind_param("s", $email);
        $update->execute();

        echo "Email verified successfully! You can now <a href='login.php'>login</a>.";
        header("Location: signin.php");
    } else {
        echo "Invalid verification link.";
    }
} else {
    echo "Invalid request.";
}
?>
