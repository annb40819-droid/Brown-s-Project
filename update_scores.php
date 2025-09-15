<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get JSON data from request body
        $data = json_decode(file_get_contents('php://input'), true);
        $changes = $data['changes'] ?? [];

        if (empty($changes)) {
            throw new Exception('No changes provided');
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Prepare statement for grade updates
        $stmt = $pdo->prepare("UPDATE grades SET score = ? WHERE grade_id = ?");

        // Update each score
        foreach ($changes as $change) {
            $gradeId = $change['gradeId'];
            $newScore = $change['newScore'];

            // Validate score is within range
            $maxScoreStmt = $pdo->prepare("SELECT max_score FROM grades WHERE grade_id = ?");
            $maxScoreStmt->execute([$gradeId]);
            $maxScore = $maxScoreStmt->fetchColumn();

            if ($newScore < 0 || $newScore > $maxScore) {
                throw new Exception("Invalid score value for grade ID: $gradeId");
            }

            // Update the grade
            $stmt->execute([$newScore, $gradeId]);
        }

        // Commit transaction
        $pdo->commit();

        // Return success response
        echo json_encode([
            'status' => 'success',
            'message' => 'Scores updated successfully!'
        ]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        
        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to update scores: ' . $e->getMessage()
        ]);
    }
} else {
    // If not POST request, return error
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid request method'
    ]);
}
?> 