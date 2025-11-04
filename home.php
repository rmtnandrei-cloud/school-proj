<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/db_connect.php';

$items = [];
$sql = "SELECT id, user_id, name, description, image, created_at FROM products ORDER BY created_at DESC";
$res = $conn->query($sql);
if ($res) {
    while ($r = $res->fetch_assoc()) $items[] = $r;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>AROMANAO - Home</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<!-- menu button -->
<button id="menuBtn" class="menu-toggle" aria-label="Toggle menu">☰</button>

<header class="banner"><h1>AROMANAO</h1></header>

<!-- unified sidebar with id="sidebar" -->
<nav id="sidebar">
  <ul>
    <li><a href="profile.php">Profile</a></li>
    <li><a href="home.php" class="active">Home</a></li>
    <li><a href="trade.php">Trade</a></li>
    <li><a href="logout.php">Logout</a></li>
  </ul>
</nav>

<main>
  <h1 class="market-title">MARKET PLACE</h1>
  <div class="product-grid">
    <?php if (!empty($items)): foreach ($items as $row): ?>
      <div class="product-card">
        <a href="product.php?id=<?php echo (int)$row['id']; ?>">
          <?php if (!empty($row['image'])): ?>
            <img src="<?php echo 'uploads/' . htmlspecialchars($row['image']); ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
          <?php endif; ?>
          <h3><?php echo htmlspecialchars($row['name']); ?></h3>
          <p><?php echo htmlspecialchars(strlen($row['description']) > 80 ? substr($row['description'],0,80).'...' : $row['description']); ?></p>
        </a>
      </div>
    <?php endforeach; else: ?>
      <p>No items uploaded yet. Upload from your <a href="profile.php">Profile</a>.</p>
    <?php endif; ?>
  </div>
</main>

<!-- robust JS toggle: only runs if elements exist -->
<script>
document.addEventListener('DOMContentLoaded', function () {
  const btn = document.getElementById('menuBtn');
  const sidebar = document.getElementById('sidebar');
  const main = document.querySelector('main');

  if (!btn) return console.warn('menuBtn not found');
  if (!sidebar) return console.warn('sidebar not found');
  if (!main) return console.warn('main element not found');

  btn.addEventListener('click', function () {
    sidebar.classList.toggle('hidden'); // CSS uses #sidebar.hidden
    main.classList.toggle('full');      // CSS uses main.full to remove left margin
  });
});
</script>
</body>
</html>
