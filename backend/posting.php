<?php
session_start();
require_once 'backend/db_config.php'; // 1. Connect to the database

// --- Check if the user is logged in ---
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if user isn't authenticated
    header("Location: login.html?redirect=posting");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id = $_SESSION['user_id'];
    
    // 2. Data Retrieval and Basic Sanitization
    $name = trim($_POST['name']);
    $condition = $_POST['condition'];
    // Filter price to ensure it's a valid number
    $price = filter_var($_POST['price'], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $phone_number = $_POST['phone_number']; 
    $description = trim($_POST['description']);
    
    // 3. Simple Data Validation (Add more complex checks later)
    if (empty($name) || empty($price) || empty($description)) {
        header("Location: posting.html?error=fields_required");
        exit;
    }

    // 4. File Upload Handling
    $upload_dir = 'uploads/'; // Make sure this folder exists and is writable!
    $image_urls = [];
    
    // Helper function for file upload
    function handle_upload($file_key, $upload_dir) {
        if (isset($_FILES[$file_key]) && $_FILES[$file_key]['error'] === UPLOAD_ERR_OK) {
            $file_tmp_path = $_FILES[$file_key]['tmp_name'];
            $file_extension = pathinfo($_FILES[$file_key]['name'], PATHINFO_EXTENSION);
            $new_file_name = uniqid('img_') . '.' . $file_extension;
            $dest_path = $upload_dir . $new_file_name;

            if (move_uploaded_file($file_tmp_path, $dest_path)) {
                return $dest_path; // Return the path to be saved in the database
            }
        }
        return null;
    }
    
    $image_urls[0] = handle_upload('photo1', $upload_dir);
    $image_urls[1] = handle_upload('photo2', $upload_dir);
    
    // Check if the required first photo was uploaded successfully
    if (empty($image_urls[0])) {
        header("Location: posting.html?error=upload_failed");
        exit;
    }

    // 5. Insert into Database (Prepared Statement for security)
    try {
        $sql = "INSERT INTO products (user_id, name, condition, price, contact_phone, description, image_url_1, image_url_2, posted_at) 
                VALUES (:user_id, :name, :condition, :price, :phone, :description, :img1, :img2, NOW())";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':name' => $name,
            ':condition' => $condition,
            ':price' => $price,
            ':phone' => $phone_number,
            ':description' => $description,
            ':img1' => $image_urls[0],
            ':img2' => $image_urls[1] // Will be null if no second image uploaded
        ]);
        
        // 6. Success Redirect
        $product_id = $pdo->lastInsertId();
        header("Location: publish.html?product_id=" . $product_id); // Redirect to success page
        exit;
        
    } catch (PDOException $e) {
        // Log the error and redirect to an error page
        // error_log("Database Error: " . $e->getMessage()); 
        header("Location: posting.html?error=db_error");
        exit;
    }
}
?>