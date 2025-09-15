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
                g.grade_id,
                g.student_id,
                s.first_name,
                s.last_name,
                CONCAT(s.first_name, ' ', s.last_name) as student_name,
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

    // Calculate statistics
    $statistics = [
        'average' => 0,
        'highest' => 0,
        'lowest' => 100,
        'totalStudents' => count($scores)
    ];

    $distribution = [0, 0, 0, 0, 0]; // 0-20%, 21-40%, 41-60%, 61-80%, 81-100%
    $totalPercentage = 0;

    foreach ($scores as $score) {
        $percentage = ($score['score'] / $score['max_score']) * 100;
        $totalPercentage += $percentage;

        // Update highest and lowest
        $statistics['highest'] = max($statistics['highest'], $percentage);
        $statistics['lowest'] = min($statistics['lowest'], $percentage);

        // Update distribution
        if ($percentage <= 20) $distribution[0]++;
        elseif ($percentage <= 40) $distribution[1]++;
        elseif ($percentage <= 60) $distribution[2]++;
        elseif ($percentage <= 80) $distribution[3]++;
        else $distribution[4]++;
    }

    // Calculate average
    $statistics['average'] = $totalPercentage / count($scores);

    // Get performance trend (last 7 days)
    $trendQuery = "SELECT 
                    DATE(date) as date,
                    AVG((score / max_score) * 100) as average
                  FROM grades g
                  $whereClause
                  AND date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
                  GROUP BY DATE(date)
                  ORDER BY date";

    $trendStmt = $pdo->prepare($trendQuery);
    $trendStmt->execute($params);
    $trendData = $trendStmt->fetchAll(PDO::FETCH_ASSOC);

    $trend = [
        'labels' => array_column($trendData, 'date'),
        'data' => array_column($trendData, 'average')
    ];

    // Return success response with data
    echo json_encode([
        'status' => 'success',
        'scores' => $scores,
        'statistics' => $statistics,
        'charts' => [
            'distribution' => $distribution,
            'trend' => $trend
        ]
    ]);

} catch (Exception $e) {
    // Return error response
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to fetch scores: ' . $e->getMessage()
    ]);
}
?> 