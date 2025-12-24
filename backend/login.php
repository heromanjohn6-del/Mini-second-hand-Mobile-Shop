<?php
session_start();
require_once '../db_config.php'; // db_config.php is in root

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Get form data
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($email) || empty($password)) {
        die("Email and password are required.");
    }

    // Prepare SQL (prevent SQL injection)
    $sql = "SELECT id, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Database error.");
    }

    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify password
        if (password_verify($password, $user['password'])) {

            // Login success → store session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $email;

            // Redirect to user profile
            header("Location: ../frontend/userprofile.php");
            exit();

        } else {
            echo "❌ Incorrect password.";
        }
    } else {
        echo "❌ No account found with this email.";
    }

    $stmt->close();
    $conn->close();
}
?>
