<?php
session_start();
require_once 'db_config.php'; // Include the database connection

// Check for the product ID in the URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$product_id = $_GET['id'];
$product = null;

try {
    // 1. Prepare the SQL query to fetch product details and seller details
    $stmt = $pdo->prepare("
        SELECT 
            p.name, p.condition_status, p.description, p.image_url_1, 
            u.full_name AS seller_name, u.contact_number AS seller_contact, u.id AS seller_id
        FROM products p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = :id
    ");
    $stmt->execute([':id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    // 2. Handle case where product is not found
    if (!$product) {
        header("Location: index.php?error=not_found");
        exit;
    }
    
    // Check if the user is logged in
    $isLoggedIn = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;

    // Optional: Get user initials for the header (if logged in)
    $user_initials = '';
    if ($isLoggedIn && isset($_SESSION['user_name'])) {
        $names = explode(' ', $_SESSION['user_name']);
        $user_initials = strtoupper(substr($names[0], 0, 1));
        if (count($names) > 1) {
            $user_initials .= strtoupper(substr(end($names), 0, 1));
        }
    }

} catch (PDOException $e) {
    error_log("Product detail DB Error: " . $e->getMessage()); 
    die("An unexpected error occurred while loading this product.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> Listing - Swapcell</title>
    <link rel="stylesheet" href="description.css">
</head>
<body>
    <div class="header">
        <div class="logo-container">
            <img src="images/Screenshot_2025-11-17_090550-removebg-preview.png" alt="Swapcell Logo" class="logo-image">
        </div>
        
        <div class="search-bar">
            <span class="search-icon">🔍</span>
            <input type="text" placeholder="Search">
        </div>

        <div class="user-menu">
            <a href="<?php echo $isLoggedIn ? 'userprofile.php' : 'login.html'; ?>" class="profile-link" id="profileIconLink">
                <div class="profile-icon" style="<?php echo $isLoggedIn ? 'background-color: #ff6600; color: white; display: flex; align-items: center; justify-content: center; font-weight: bold;' : ''; ?>">
                     <?php echo $isLoggedIn ? $user_initials : ''; ?>
                </div>
            </a>
            
            <div class="menu-dropdown-container">
                <div class="menu-icon" id="moreOptionsBtn">
                    <div></div>
                    <div></div>
                    <div></div>
                </div>
                <div class="dropdown-content" id="myDropdown">
                    <?php if ($isLoggedIn): ?>
                        <a href="userprofile.php">My Profile</a>
                        <a href="settings.html">Settings</a>
                        <a href="logout.php" class="logout-link">Logout</a>
                    <?php else: ?>
                        <a href="login.html" class="login-link">Sign In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content-container">
        <div class="listing-card">
            
            <div class="top-section">
                <div class="phone-image-container">
                    <img src="<?php echo htmlspecialchars($product['image_url_1']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> Listing" class="phone-image"> 
                </div>

                <div class="details-box">
                    <h2 class="phone-title-details"><?php echo htmlspecialchars($product['name']); ?></h2>
                    
                    <div class="detail-item">
                        <span class="detail-label">Condition</span>
                        <span class="detail-value">: <?php echo htmlspecialchars($product['condition_status']); ?></span>
                    </div>

                    <div class="detail-item">
                        <span class="detail-label">Seller</span>
                        <span class="detail-value">: <?php echo htmlspecialchars($product['seller_name']); ?></span>
                    </div>

                    <div class="detail-item view-profile-row">
                        <a href="userprofile.php?user_id=<?php echo htmlspecialchars($product['seller_id']); ?>" class="view-profile-link">View Seller Profile</a>
                    </div>
                    
                    <div class="detail-item contact-no-row">
                        <span class="detail-label contact-label">Contact no</span>
                        <span class="detail-value contact-value">: <?php echo htmlspecialchars($product['seller_contact']); ?></span>
                    </div>
                </div>
            </div>

            <div class="bottom-section">
                <h3 class="description-heading">Product Description</h3>
                
                <p class="description-text">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Toggle dropdown visibility
        document.getElementById("moreOptionsBtn").addEventListener("click", function() {
            document.getElementById("myDropdown").classList.toggle("show");
        });

        // Close the dropdown if the user clicks outside of it
        window.onclick = function(event) {
            if (!event.target.matches('#moreOptionsBtn') && !event.target.closest('.menu-icon')) {
                var dropdowns = document.getElementsByClassName("dropdown-content");
                for (var i = 0; i < dropdowns.length; i++) {
                    var openDropdown = dropdowns[i];
                    if (openDropdown.classList.contains('show')) {
                        openDropdown.classList.remove('show');
                    }
                }
            }
        }
    </script>
</body>
</html>