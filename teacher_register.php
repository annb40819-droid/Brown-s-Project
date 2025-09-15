<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        // Get form data
        $firstName = $_POST['firstName'];
        $lastName = $_POST['lastName'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $department = $_POST['department'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $hireDate = date('Y-m-d');

        // Begin transaction
        $pdo->beginTransaction();

        // Insert into teachers table
        $stmt = $pdo->prepare("INSERT INTO teachers (first_name, last_name, email, phone, department, hire_date, password_hash) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$firstName, $lastName, $email, $phone, $department, $hireDate,$password]);
        
        $teacherId = $pdo->lastInsertId();

        // Commit transaction
        $pdo->commit();

        // Redirect to teacher login page
        header("Location: teacher_login.html");
        exit(); // Ensure script stops execution after redirection

        // Return success response
        //echo json_encode([
          //  'status' => 'success',
            //'message' => 'Teacher registered successfully!',
            //'teacher_id' => $teacherId
        //]);

    } catch (Exception $e) {
        // Rollback transaction on error
        $pdo->rollBack();
        
        // Return error response
        echo json_encode([
            'status' => 'error',
            'message' => 'Registration failed: ' . $e->getMessage()
        ]);
    }
} else {
    // If not POST request, redirect to registration page
    header("Location: register.html");
    exit();
}
?> 