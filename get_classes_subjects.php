<?php
require_once 'config.php';

try {
    // Get classes
    $classStmt = $pdo->query("SELECT class_id as id, class_name as name FROM classes ORDER BY grade_level, class_name");
    $classes = $classStmt->fetchAll(PDO::FETCH_ASSOC);

    // Get subjects
    $subjectStmt = $pdo->query("SELECT subject_id as id, subject_name as name FROM subjects ORDER BY subject_name");
    $subjects = $subjectStmt->fetchAll(PDO::FETCH_ASSOC);

    // Return success response with data
    echo json_encode([
        'status' => 'success',
        'classes' => $classes,
        'subjects' => $subjects
    ]);

} catch (Exception $e) {
    // Return error response
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to fetch classes and subjects: ' . $e->getMessage()
    ]);
}
?> 