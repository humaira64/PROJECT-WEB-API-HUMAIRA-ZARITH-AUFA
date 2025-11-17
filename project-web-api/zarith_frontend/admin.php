<?php
session_start();
include '../api/db.php'; // DB connection

$error = "";

// Handle login submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($email && $password) {

        // Query DB for email
        $stmt = $conn->prepare("SELECT id, name, email, password FROM admin WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        // If account found
        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();

            // Password is NOT hashed
            if ($password === $row['password']) {
                $_SESSION['admin_id'] = $row['id'];
                $_SESSION['admin_name'] = $row['name'];
                header("Location: admin-dashboard.php");
                exit;
            } else {
                $error = "❌ Incorrect password.";
            }

        } else {
            $error = "❌ Email not found.";
        }
    } else {
        $error = "❌ All fields are required.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Login - Monster Dental Clinic</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital@1&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>

<body class="p-4">
  <div class="container text-center">
    <h2>Admin Login</h2>
    <p class="tagline">Only authorized staff can access this area.</p>

    <?php if($error): ?>
      <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="login-box mx-auto">
      <form method="POST">
        <div class="mb-3 text-start">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>

        <div class="mb-3 text-start">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>

        <button class="btn mt-2">Login</button>
      </form>

      <div id="loginMessage" class="mt-3"></div>
    </div>

    <div class="login-link">
      Sign up as admin <a href="admin-signup.php">Sign up here</a>
    </div>

    <a href="index.php" class="btn mt-4">← Back Home</a>
  </div>
</body>
</html>
