<?php
session_start();
require_once(__DIR__ . '/../db_config.php');


if (!isset($_SESSION['user_id'])) {
    // ✅ CORRECT LOGIN LOCATION
header("Location: ../backend/login.php");
exit;

}

$user_id = $_SESSION['user_id'];

try {
    // Fetch user
    $stmt = $pdo->prepare("
        SELECT full_name, email, contact_number
        FROM users
        WHERE id = :id
    ");
    $stmt->execute(['id' => $user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found");
    }

    // Fetch listings
    $stmt = $pdo->prepare("
        SELECT id, name, price, image_url_1, posted_at
        FROM products
        WHERE user_id = :id
        ORDER BY posted_at DESC
    ");
    $stmt->execute(['id' => $user_id]);
    $listings = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Profile</title>
    <link rel="stylesheet" href="css/userprofile.css">
</head>
<body>

<h1><?php echo htmlspecialchars($user['full_name']); ?></h1>
<p>Email: <?php echo htmlspecialchars($user['email']); ?></p>
<p>Phone: <?php echo htmlspecialchars($user['contact_number']); ?></p>

<h2>My Listings</h2>

<?php if ($listings): ?>
    <?php foreach ($listings as $item): ?>
        <div>
            <img src="<?php echo htmlspecialchars($item['image_url_1']); ?>" width="80">
            <strong><?php echo htmlspecialchars($item['name']); ?></strong>
            Rs.<?php echo number_format($item['price']); ?>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p>No listings yet.</p>
<?php endif; ?>

</body>
</html>
