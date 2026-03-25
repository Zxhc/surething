<?php
session_start();
require_once '../../include/config.php';


if (!isset($_SESSION['position']) || strtoupper($_SESSION['position']) !== 'SUPER ADMIN') {
    echo json_encode(['status' => 'error', 'message' => 'Unauthorized Access!']);
    exit();
}

$action = $_POST['action'] ?? '';
$user_id = $_POST['user_id'] ?? 0;

if ($action === 'delete') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'User successfully deleted.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Database error.']);
    }
}

if ($action === 'reset_password') {
    $new_password = password_hash("Password123!", PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
    $stmt->bind_param("si", $new_password, $user_id);
    
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Password has been reset to: Password123!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to reset password.']);
    }
}
?>