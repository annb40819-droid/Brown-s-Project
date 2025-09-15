<?php
// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="student_scores_template.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, ['student_id', 'score']);

// Write example row
fputcsv($output, ['1', '85']);

// Close the file
fclose($output);
?> 