<?php
require_once 'config.php';

function check_teacher_session() {
    session_start();

    // Check if teacher is already logged in via session
    if (isset($_SESSION['teacher_id']) && $_SESSION['user_type'] === 'teacher') {
        return true;
    }

    // Check for remember-me cookie
    if (isset($_COOKIE['remember_token'])) {
        try {
            $token = $_COOKIE['remember_token'];
            
            // Query to get valid token
            $query = "SELECT user_id, expiry 
                     FROM auth_tokens 
                     WHERE token = ? AND user_type = 'teacher'
                     AND expiry > NOW()";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute([$token]);
            $tokenData = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($tokenData) {
                // Get teacher data
                $teacherQuery = "SELECT 
                                  teacher_id,
                                  first_name,
                                  last_name,
                                  email
                                FROM teachers 
                                WHERE teacher_id = ?";
                
                $teacherStmt = $pdo->prepare($teacherQuery);
                $teacherStmt->execute([$tokenData['user_id']]);
                $teacher = $teacherStmt->fetch(PDO::FETCH_ASSOC);

                if ($teacher) {
                    // Set session variables
                    $_SESSION['teacher_id'] = $teacher['teacher_id'];
                    $_SESSION['teacher_name'] = $teacher['first_name'] . ' ' . $teacher['last_name'];
                    $_SESSION['teacher_email'] = $teacher['email'];
                    $_SESSION['user_type'] = 'teacher';
                    return true;
                }
            }

            // If token is invalid or expired, remove it
            setcookie('remember_token', '', time() - 3600, '/', '', true, true);
            
            // Delete expired tokens
            $deleteQuery = "DELETE FROM auth_tokens WHERE expiry <= NOW()";
            $pdo->exec($deleteQuery);
        } catch (Exception $e) {
            // Log error if needed
            error_log('Error in remember-me authentication: ' . $e->getMessage());
        }
    }

    return false;
}

// Function to require teacher authentication
function require_teacher_auth() {
    if (!check_teacher_session()) {
        // Return JSON response for AJAX requests
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
            strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            echo json_encode([
                'status' => 'error',
                'message' => 'Authentication required',
                'redirect' => 'teacher_login.html'
            ]);
            exit;
        }
        
        // Redirect to login page for regular requests
        header('Location: teacher_login.html');
        exit;
    }
}
?> 