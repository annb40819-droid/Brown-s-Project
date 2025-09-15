<?php
// Set headers for CSV download
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="student_registration_template.csv"');

// Create output stream
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, [
    'first_name',
    'last_name',
    'email',
    'date_of_birth',
    'gender',
    'grade_level',
    'class',
    'guardian_name',
    'guardian_email',
    'guardian_phone'
]);

// Write example row
fputcsv($output, [
    'John',
    'Doe',
    'john.doe@example.com',
    '2005-01-15',
    'M',
    '1',
    '1 North',
    'Jane Doe',
    'jane.doe@example.com',
    '+1234567890'
]);

// Close the file
fclose($output);
?> 