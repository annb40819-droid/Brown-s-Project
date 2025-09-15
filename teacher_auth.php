<?php
require_once 'config.php';

// Start session
session_start();

// Function to sanitize input
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

try {
    // Check if request method is POST
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    // Get and sanitize input
    $email = sanitize_input($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    // Validate input
    if (empty($email) || empty($password)) {
        throw new Exception('Please fill in all fields');
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new Exception('Invalid email format');
    }

    // Query to get teacher
    $query = "SELECT 
                teacher_id,
                first_name,
                last_name,
                email,
                password_hash
              FROM teachers 
              WHERE email = ?";

    $stmt = $pdo->prepare($query);
    $stmt->execute([$email]);
    $teacher = $stmt->fetch(PDO::FETCH_ASSOC);

    // Verify teacher exists and password is correct
    if (!$teacher || !password_verify($password, $teacher['password_hash'])) {
        throw new Exception('Invalid email or password');
    }

    // Set session variables
    $_SESSION['teacher_id'] = $teacher['teacher_id'];
    $_SESSION['teacher_name'] = $teacher['first_name'] . ' ' . $teacher['last_name'];
    $_SESSION['teacher_email'] = $teacher['email'];
    $_SESSION['user_type'] = 'teacher';

    // Set remember me cookie if requested (30 days expiration)
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (30 * 24 * 60 * 60);

        // Store token in database
        $tokenQuery = "INSERT INTO auth_tokens (user_id, token, expiry, user_type) 
                      VALUES (?, ?, ?, 'teacher')";
        $tokenStmt = $pdo->prepare($tokenQuery);
        $tokenStmt->execute([$teacher['teacher_id'], $token, date('Y-m-d H:i:s', $expiry)]);

        // Set cookie
        setcookie('remember_token', $token, $expiry, '/', '', true, true);
    }

    // Return success response
    echo json_encode([
        'status' => 'success',
        'message' => 'Login successful'
    ]);

} catch (Exception $e) {
    // Return error response
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?> 