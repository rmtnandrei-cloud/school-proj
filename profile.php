<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); 
    exit();
}

require_once "db_connect.php"; 

$userId = $_SESSION['user_id'];
$userProducts = [];

// Fetch products uploaded by this user
$sql = "SELECT * FROM products WHERE user_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $userProducts = $result->fetch_all(MYSQLI_ASSOC);
    }

    $stmt->close();
} else {
    die("Database error: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>AROMANAO - Profile</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <button class="menu-toggle" onclick="toggleMenu()">☰</button>
  <div class="banner">
    <h1>AROMANAO</h1>
    <p>Anao Pasalubong Center</p>
  </div>
</header>

<nav id="sidebar">
  <ul>
    <li><a href="profile.php" class="active">Profile</a></li>
    <li><a href="home.php">Home</a></li>
    <li><a href="trade.php">Trade</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>


<main>
  <!-- Upload Form -->
  <section class="upload-form-section">
    <div class="upload-form">
      <h2>Upload Your Product</h2>
      <form action="profile_logic.php" method="post" enctype="multipart/form-data">
        
        <label for="product-name">Product Name</label>
        <input type="text" id="product-name" name="product-name" placeholder="Enter product name" required>

        <label for="product-description">Description</label>
        <textarea id="product-description" name="product-description" rows="4" placeholder="Enter product description" required></textarea>

        <label for="product-image">Upload Image</label>
        <input type="file" id="product-image" name="product-image" accept="image/*" required>

        <button type="submit" class="submit-btn">Upload Product</button>
      </form>
    </div>
  </section>

  <!-- Show user uploaded items -->
  <section class="user-items">
    <h2>Your Uploaded Items</h2>
    <div class="product-grid">
      <?php if (count($userProducts) > 0): ?>
        <?php foreach ($userProducts as $product): ?>
          <div class="product-card">
            <img src="uploads/<?php echo htmlspecialchars($product['image']); ?>" 
                 alt="<?php echo htmlspecialchars($product['name']); ?>">
            <h3><?php echo htmlspecialchars($product['name']); ?></h3>
            <p><?php echo htmlspecialchars($product['description']); ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No items uploaded yet.</p>
      <?php endif; ?>
    </div>
  </section>

  <footer>
    <div class="topbar">
      <span>📧 rmtnandrei@gmail.com</span>
      <span>📞 0927-520-4895</span>
    </div>
  </footer>
</main>

<script>
function toggleMenu() {
  document.getElementById("sidebar").classList.toggle("hidden");
  document.querySelector("main").classList.toggle("full");
}
</script>
</body>
</html>
