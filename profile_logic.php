<?php
// Start session only if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once "db_connect.php"; // <-- include DB connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];

    $name = trim($_POST['product-name'] ?? '');
    $description = trim($_POST['product-description'] ?? '');
    $image = $_FILES['product-image'] ?? null;

    if ($name === '' || $description === '' || !$image) {
        die("⚠ Please fill all fields and upload an image.");
    }

    // Ensure uploads directory exists
    $uploadDir = "uploads/";
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $imageName = time() . "_" . basename($image['name']);
    $targetPath = $uploadDir . $imageName;

    if (!move_uploaded_file($image['tmp_name'], $targetPath)) {
        die("❌ Failed to upload image.");
    }

    // Insert into database
    $sql = "INSERT INTO products (user_id, name, description, image) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL error: " . $conn->error);
    }

    $stmt->bind_param("isss", $user_id, $name, $description, $imageName);

    if ($stmt->execute()) {
        header("Location: profile.php");
        exit();
    } else {
        die("❌ Error saving product: " . $stmt->error);
    }
}
