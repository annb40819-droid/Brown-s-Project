<?php
session_start();
header('Content-Type: application/json');

// Check if user is logged in and is a teacher
if (!isset($_SESSION['teacher_id']) || $_SESSION['user_type'] !== 'teacher') {
    echo json_encode([
        'status' => 'error',
        'message' => 'Not authenticated or unauthorized'
    ]);
    exit;
}

// Return teacher information from session
echo json_encode([
    'status' => 'success',
    'teacher' => [
        'id' => $_SESSION['teacher_id'],
        'name' => $_SESSION['teacher_name'],
        'email' => $_SESSION['teacher_email']
    ]
]);
?>