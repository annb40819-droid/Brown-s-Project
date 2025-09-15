<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get form data
        $classId = $_POST['classId'];
        $subjectId = $_POST['subjectId'];
        $gradeType = $_POST['gradeType'];
        $maxScore = $_POST['maxScore'];
        $scores = json_decode($_POST['scores'], true);
        $date = date('Y-m-d');

        // Begin transaction
        $pdo->beginTransaction();

        // Prepare statement for grade insertion
        $stmt = $pdo->prepare("INSERT INTO grades (student_id, class_id, subject_id, grade_type, score, max_score, date) VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Insert each score
        foreach ($scores as $score) {
            $studentId = $score['student_id'];
            $scoreValue = $score['score'];

            // Validate score is within range
            if ($scoreValue < 0 || $scoreValue > $maxScore) {
                throw new Exception("Invalid score value for student ID: $studentId");
            }

            // Insert the grade
            $stmt->execute([
                $studentId,
                $classId,
                $subjectId,
                $gradeType,
                $scoreValue,
                $maxScore,
                $date
            ]);
        }

        // Commit transaction
        $pdo->commit();

        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Scores uploaded successfully!'
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        
        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to upload scores: ' . $e->getMessage()
        ]);
    }
} else {
    // If not POST request, redirect to upload page
    header("Location: upload_scores.html");
    exit();
}
?> 