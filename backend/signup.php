<?php
session_start();
// Include the database connection configuration
require_once 'backend/db_config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 1. Data Retrieval and Sanitization
    $full_name = trim($_POST['full_name']);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    // 2. Initial Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        header("Location: signup.html?error=fields_required");
        exit;
    }
    
    // Check password strength (a good practice, e.g., min length)
    if (strlen($password) < 8) {
        header("Location: signup.html?error=password_too_short");
        exit;
    }

    try {
        // 3. Check if Email Already Exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->rowCount() > 0) {
            header("Location: signup.html?error=email_exists");
            exit;
        }

        // 4. Securely Hash the Password
        // This is CRITICAL for security. Never store plain text passwords.
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        
        // 5. Generate Avatar Initials (for the profile page display)
        $names = explode(' ', $full_name);
        $initials = strtoupper(substr($names[0], 0, 1));
        if (count($names) > 1) {
            $initials .= strtoupper(substr(end($names), 0, 1));
        } else {
             // Use two letters from the first name if no last name is provided
             $initials = strtoupper(substr($full_name, 0, 2));
        }

        // 6. Insert New User into Database
        $sql = "INSERT INTO users (full_name, email, password_hash, avatar_initials, created_at) 
                VALUES (:full_name, :email, :password_hash, :initials, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':full_name' => $full_name,
            ':email' => $email,
            ':password_hash' => $password_hash,
            ':initials' => $initials
        ]);
        
        $new_user_id = $pdo->lastInsertId();
        
        // 7. Auto-Login and Redirect on Success
        $_SESSION['user_id'] = $new_user_id;
        $_SESSION['user_name'] = $full_name;
        $_SESSION['logged_in'] = true;
        
        header("Location: userprofile.php?welcome=true"); // Redirect to profile page
        exit;
        
    } catch (PDOException $e) {
        // Log the error and redirect to an error page
        // error_log("Registration DB Error: " . $e->getMessage()); 
        header("Location: signup.html?error=db_error");
        exit;
    }

} else {
    // If accessed via GET
    header("Location: signup.html");
    exit;
}
?>