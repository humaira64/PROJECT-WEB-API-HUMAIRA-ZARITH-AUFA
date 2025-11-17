<?php
session_start();
include '../api/db.php'; // database connection

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $created_at = date("Y-m-d H:i:s");

    if ($name && $email && $password) {

        // Insert into database (NO HASH — as requested)
        $stmt = $conn->prepare("INSERT INTO admin (name, email, password, created_at) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $email, $password, $created_at);

        if ($stmt->execute()) {
            $success = "✅ Admin account created successfully!";
        } else {
            $error = "❌ Failed to create account: " . $stmt->error;
        }
    } else {
        $error = "❌ All fields are required!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Sign Up - Dr. Zarith Dental Care</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
/* (same CSS as before) */
body { background: linear-gradient(135deg, #EAD2AC, #F6EFE7); font-family: "Poppins", sans-serif; color: #4a4a4a; margin: 0; padding: 40px 0; }
.container { max-width: 600px; background: #fffefb; padding: 50px; border-radius: 25px; box-shadow: 0 8px 20px rgba(112, 141, 129, 0.15); }
h2 { color: #708D81; font-family: "Playfair Display", serif; font-weight: 600; text-align: center; margin-bottom: 10px; }
.subtitle { text-align: center; font-style: italic; color: #7a6c5d; margin-bottom: 40px; }
label { font-weight: 500; color: #385648; margin-top: 10px; }
input { border-radius: 10px; border: 1px solid #ccc; padding: 10px; width: 100%; margin-top: 5px; margin-bottom: 15px; }
.btn-primary { background: #708D81; border: none; padding: 10px 22px; border-radius: 10px; font-weight: 500; width: 100%; transition: 0.3s; }
.btn-primary:hover { background: #8DAA91; transform: scale(1.03); }
.back-btn { display: block; margin: 20px auto 0; background: #708D81; color: white; padding: 10px 22px; border-radius: 10px; text-decoration: none; font-weight: 500; text-align: center; width: fit-content; transition: 0.3s; }
.back-btn:hover { background: #8DAA91; transform: scale(1.05); }
.login-link { text-align: center; margin-top: 15px; font-size: 0.9rem; }
.login-link a { color: #708D81; font-weight: 600; text-decoration: none; }
.login-link a:hover { color: #B8926A; }
</style>
</head>

<body>
<div class="container">
    <h2>Admin Sign Up</h2>
    <p class="subtitle">Register a new admin account to access the system.</p>

    <?php if($error): ?>
        <div class="alert alert-danger text-center"><?= $error ?></div>
    <?php endif; ?>
    <?php if($success): ?>
        <div class="alert alert-success text-center"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST">
      <label>Full Name</label>
      <input type="text" name="name" placeholder="Enter full name" required>

      <label>Email</label>
      <input type="email" name="email" placeholder="Enter email" required>

      <label>Password</label>
      <input type="password" name="password" placeholder="Create password" required>

      <button type="submit" class="btn-primary">Sign Up</button>
    </form>

    <div class="login-link">
      Already have an account? <a href="admin.php">Log in here</a>
    </div>

    <a href="index.php" class="back-btn">← Back Home</a>
</div>
</body>
</html>
