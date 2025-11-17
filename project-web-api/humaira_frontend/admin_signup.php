<?php
session_start();
include '../api/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isApi = false;
    if (stripos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
        $data = json_decode(file_get_contents("php://input"), true);
        $name = trim($data['name'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');
        header('Content-Type: application/json');
        $isApi = true;
    } else {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');
    }

    if (!$name || !$email || !$password) {
        if ($isApi) { http_response_code(400); echo json_encode(["success"=>false,"message"=>"All fields required"]); exit; }
        else { $error = "❌ All fields required"; }
    } else {
        $stmt = $conn->prepare("SELECT id FROM admin WHERE email=?");
        $stmt->bind_param("s",$email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows>0) {
            if ($isApi) { http_response_code(409); echo json_encode(["success"=>false,"message"=>"Email exists"]); exit; }
            else { $error = "❌ Email exists"; }
        } else {
            $stmt = $conn->prepare("INSERT INTO admin (name,email,password,created_at) VALUES (?,?,?,NOW())");
            $stmt->bind_param("sss",$name,$email,$password);
            if ($stmt->execute()) {
                if ($isApi) { echo json_encode(["success"=>true,"message"=>"Admin registered"]); exit; }
                else { $success = "✅ Registered successfully! <a href='admin_login.php'>Login</a>"; }
            } else {
                if ($isApi) { http_response_code(500); echo json_encode(["success"=>false,"message"=>"Signup failed"]); exit; }
                else { $error = "❌ Signup failed"; }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Sign Up - SmileBright</title>
  <link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
      display: flex;
      flex-direction: column;
      background-color: #f9fafb;
      font-family: 'Comic Sans MS', cursive, sans-serif;
    }
    main {
      flex: 1;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px 0;
    }
    .navbar {
      padding-top: 6px !important;
      padding-bottom: 6px !important;
      background-color: #5dc0b6 !important;
      border-radius: 0 0 15px 15px;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }
    .active-admin {
    background-color: #6c7b8b; /* grey-blue */
    color: #fff;               /* keep text light */
    border-color: #6c7b8b;     /* match border */
}
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">SmileBright</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="faq.php">FAQ</a></li>
          <li class="nav-item"><a class="nav-link" href="services.php">Services</a></li>
          <li class="nav-item"><a class="nav-link" href="add_appointment.php">Appointment</a></li>
          <li class="nav-item"><a class="btn btn-outline-light ms-lg-3 px-3 active-admin" href="admin_login.php">Admin</a></li>
        </ul>
      </div>
    </div>
  </nav>
  </nav>

  <main>
    <div class="card shadow p-4" style="max-width: 400px; width: 100%;">
      <h3 class="text-center text-success mb-4">Register as Admin</h3>

      <?php if($error): ?>
        <div class="alert alert-danger text-center"><?php echo $error; ?></div>
      <?php endif; ?>

      <?php if($success): ?>
        <div class="alert alert-success text-center"><?php echo $success; ?></div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="mb-3">
          <label class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success w-100">Sign Up</button>
      </form>

      <p class="text-center mt-3 mb-0">
        or <br>
        <a href="admin_login.php">Continue to Login</a>
      </p>
    </div>
  </main>

</body>
</html>
