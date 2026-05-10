<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['username'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit();
}

$avatar = $_POST['avatar'] ?? '👤';

// Validate avatar (basic emoji check)
if (mb_strlen($avatar) > 2) {
    echo json_encode(['success' => false, 'error' => 'Invalid avatar']);
    exit();
}

// Save to session
$_SESSION['avatar'] = $avatar;

echo json_encode(['success' => true, 'avatar' => $avatar, 'message' => 'Avatar saved successfully']);
?>

