<?php
require_once 'config.php';

try {
    // Get filter parameters
    $classId = $_GET['classId'] ?? '';
    $subjectId = $_GET['subjectId'] ?? '';
    $gradeType = $_GET['gradeType'] ?? '';
    $date = $_GET['date'] ?? '';

    // Build query conditions
    $conditions = [];
    $params = [];

    if ($classId) {
        $conditions[] = "g.class_id = ?";
        $params[] = $classId;
    }
    if ($subjectId) {
        $conditions[] = "g.subject_id = ?";
        $params[] = $subjectId;
    }
    if ($gradeType) {
        $conditions[] = "g.grade_type = ?";
        $params[] = $gradeType;
    }
    if ($date) {
        $conditions[] = "DATE(g.date) = ?";
        $params[] = $date;
    }

    $whereClause = !empty($conditions) ? "WHERE " . implode(" AND ", $conditions) : "";

    // Get scores with student and class information
    $query = "SELECT 
                s.student_id,
                s.first_name,
                s.last_name,
                c.class_name,
                sub.subject_name,
                g.grade_type,
                g.score,
                g.max_score,
                g.date
              FROM grades g
              JOIN students s ON g.student_id = s.student_id
              JOIN classes c ON g.class_id = c.class_id
              JOIN subjects sub ON g.subject_id = sub.subject_id
              $whereClause
              ORDER BY g.date DESC, s.last_name, s.first_name";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $scores = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Set headers for CSV download
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="student_scores_' . date('Y-m-d') . '.csv"');

    // Create output stream
    $output = fopen('php://output', 'w');

    // Write CSV headers
    fputcsv($output, [
        'Student ID',
        'First Name',
        'Last Name',
        'Class',
        'Subject',
        'Grade Type',
        'Score',
        'Max Score',
        'Percentage',
        'Date'
    ]);

    // Write data rows
    foreach ($scores as $score) {
        $percentage = ($score['score'] / $score['max_score']) * 100;
        
        fputcsv($output, [
            $score['student_id'],
            $score['first_name'],
            $score['last_name'],
            $score['class_name'],
            $score['subject_name'],
            $score['grade_type'],
            $score['score'],
            $score['max_score'],
            number_format($percentage, 2) . '%',
            $score['date']
        ]);
    }

    // Close the file
    fclose($output);

} catch (Exception $e) {
    // If there's an error, redirect back to dashboard with error message
    header("Location: teacher_dashboard.html?error=" . urlencode($e->getMessage()));
    exit();
}
?> 