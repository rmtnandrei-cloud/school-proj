<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB connection
$servername = "localhost";
$db_username = "root";
$db_password = "";
$dbname = "aromanao"; // ✅ make sure this matches your database

$conn = new mysqli($servername, $db_username, $db_password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_input = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password_input = $_POST['password'] ?? '';

    // Basic validation
    if ($username_input === '' || $email === '' || $password_input === '') {
        die("⚠ Please fill out all fields.");
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("⚠ Invalid email format.");
    }
    if (strlen($password_input) < 6) {
        die("⚠ Password must be at least 6 characters.");
    }

    // Check if username or email already exists
    $check = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username_input, $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        die("⚠ Username or Email already taken. Please try another.");
    }
    $check->close();

    // Hash password
    $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);

    // Insert into database
    $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if ($stmt === false) {
        die("SQL error: " . $conn->error);
    }
    $stmt->bind_param("sss", $username_input, $email, $hashed_password);

    if ($stmt->execute()) {
        // Redirect to login after success
        header("Location: login.php?registered=1");
        exit();
    } else {
        die("❌ Error: " . $stmt->error);
    }

    $stmt->close();
}

$conn->close();
?>
