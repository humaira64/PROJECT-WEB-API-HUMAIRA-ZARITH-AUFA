<?php
session_start();
include '../api/db.php';

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = trim($_POST["name"]);
  $email = trim($_POST["email"]);
  $password = trim($_POST["password"]);

  // Validate inputs
  if (empty($name) || empty($email) || empty($password)) {
    $error = "All fields are required!";
  } else {

    // Check if email already exists
    $check = $conn->prepare("SELECT id FROM admin WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
      $error = "Email already registered!";
    } else {

      // Insert new account
      $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

      $stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
      $stmt->bind_param("sss", $name, $email, $hashedPassword);

      if ($stmt->execute()) {
        echo "<script>
          alert('Account created successfully!');
          window.location.href = 'login.php';
        </script>";
        exit();
      } else {
        $error = "Error creating account. Please try again.";
      }

      $stmt->close();
    }

    $check->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Sign Up - Moshi Dental Clinic</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom, #d4e7f8, #b8d2f2);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
      margin: 0;
    }

    .signup-box {
      background: white;
      padding: 40px;
      border-radius: 12px;
      box-shadow: 0 8px 24px rgba(0,0,0,0.1);
      width: 380px;
      text-align: center;
    }

    h2 {
      color: #0056b3;
      margin-bottom: 24px;
    }

    input {
      width: 100%;
      padding: 12px;
      margin-bottom: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
    }

    button {
      background-color: #0056b3;
      color: white;
      border: none;
      padding: 12px 20px;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      width: 100%;
    }

    button:hover { background-color: #00448a; }

    .error {
      color: red;
      margin-bottom: 10px;
      font-size: 14px;
    }

    a { color: #0056b3; }
  </style>
</head>
<body>

  <div class="signup-box">
    <h2>Admin Sign Up</h2>

    <?php if (!empty($error)): ?>
      <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="password" name="password" placeholder="Password" required>

      <button type="submit">Create Account</button>
    </form>

    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>

</body>
</html>
