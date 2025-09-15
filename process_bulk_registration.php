<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get JSON data from request body
        $data = json_decode(file_get_contents('php://input'), true);
        $students = $data['students'] ?? [];

        if (empty($students)) {
            throw new Exception('No student data provided');
        }

        // Begin transaction
        $pdo->beginTransaction();

        // Prepare statements for inserting data
        $studentStmt = $pdo->prepare("
            INSERT INTO students (first_name, last_name, email, date_of_birth, gender, class_id)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $guardianStmt = $pdo->prepare("
            INSERT INTO guardians (student_id, name, email, phone)
            VALUES (?, ?, ?, ?)
        ");

        $classStmt = $pdo->prepare("
            SELECT class_id FROM classes WHERE class_name = ? AND grade_level = ?
        ");

        $emailCheckStmt = $pdo->prepare("
            SELECT COUNT(*) FROM students WHERE email = ?
        ");

        $successCount = 0;
        $errors = [];

        foreach ($students as $index => $student) {
            try {
                // Check if email already exists
                $emailCheckStmt->execute([$student['email']]);
                if ($emailCheckStmt->fetchColumn() > 0) {
                    throw new Exception("Email {$student['email']} already exists");
                }

                // Get class ID
                $classStmt->execute([$student['class'],$student['grade_level']]);
                $classId = $classStmt->fetchColumn();
                if (!$classId) {
                    throw new Exception("Class {$student['grade_level']} {$student['class']} does not exist");
                }

                // Insert student
                $studentStmt->execute([
                    $student['first_name'],
                    $student['last_name'],
                    $student['email'],
                    $student['date_of_birth'],
                    strtoupper($student['gender']),
                    $classId
                ]);

                $studentId = $pdo->lastInsertId();

                // Insert guardian
                $guardianStmt->execute([
                    $studentId,
                    $student['guardian_name'],
                    $student['guardian_email'],
                    $student['guardian_phone']
                ]);

                $successCount++;
            } catch (Exception $e) {
                $errors[] = "Row " . ($index + 1) . ": " . $e->getMessage();
            }
        }

        if (empty($errors)) {
            // Commit transaction if no errors
            $pdo->commit();
            echo json_encode([
                'status' => 'success',
                'message' => "Successfully registered $successCount students"
            ]);
        } else {
            // Rollback transaction if there are errors
            $pdo->rollBack();
            echo json_encode([
                'status' => 'error',
                'message' => "Registration failed. Errors:\n" . implode("\n", $errors)
            ]);
        }

    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        
        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to process registration: ' . $e->getMessage()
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