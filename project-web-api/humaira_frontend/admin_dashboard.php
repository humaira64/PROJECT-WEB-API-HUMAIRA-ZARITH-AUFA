<?php
session_start();
include '../api/db.php';

// Check admin session
if(!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true){
    header("Location: admin_login.php");
    exit;
}

// Assuming 'admin' table has admin usernames, and appointments.created_by stores the username
$result = $conn->query("
    SELECT * 
    FROM appointments 
    WHERE created_by = 'humaira' 
    ORDER BY date, time
");

$appointments = [];
while($row = $result->fetch_assoc()){
    $appointments[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - SmileBright</title>
<link href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.2/dist/minty/bootstrap.min.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
<style>
.navbar { padding-top: 6px; padding-bottom: 6px; background-color: #5dc0b6; border-radius: 0 0 15px 15px; box-shadow: 0 3px 10px rgba(0,0,0,0.1); }
.navbar-brand { font-size: 1.3rem; }
.navbar-nav .nav-link { font-size: 0.95rem; padding: 6px 12px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.html">SmileBright</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav align-items-center">
        <li class="nav-item"><a class="btn btn-outline-light ms-3 px-3" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <h2 class="text-center text-primary fw-bold mb-4">Admin Dashboard</h2>

  <div class="card shadow p-4">
    <h4 class="mb-3">Appointments List</h4>
    <table class="table table-hover align-middle text-center">
      <thead class="table-primary">
        <tr>
          <th>#</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Service</th>
          <th>Date</th>
          <th>Time</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody id="adminTable">
        <?php if(empty($appointments)): ?>
          <tr><td colspan="9">No appointments found.</td></tr>
        <?php else: ?>
          <?php foreach($appointments as $index => $item): ?>
          <tr>
            <td><?= $index+1 ?></td>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['email']) ?></td>
            <td><?= htmlspecialchars($item['phone'] ?: '-') ?></td>
            <td><?= htmlspecialchars($item['service']) ?></td>
            <td><?= htmlspecialchars($item['date']) ?></td>
            <td><?= htmlspecialchars($item['time']) ?></td>
            <td>
              <?php
                $statusClass = match($item['status']) {
                    'Confirmed' => 'bg-success text-white',
                    'Pending' => 'bg-warning text-dark',
                    'Completed' => 'bg-primary text-white',
                    'Cancelled' => 'bg-secondary text-white',
                    default => 'bg-light'
                };
              ?>
              <span class="badge <?= $statusClass ?>"><?= $item['status'] ?></span>
            </td>
            <td>
              <a href="admin_update_appointment.php?id=<?= $item['appointment_id'] ?>" class="btn btn-sm btn-outline-primary me-2">Update</a>
              <button class="btn btn-sm btn-outline-danger delete-btn" data-id="<?= $item['appointment_id'] ?>">Delete</button>
            </td>
          </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<script>
// DELETE FUNCTIONALITY
const API_URL = "../api/appointments.php";

document.querySelectorAll(".delete-btn").forEach(btn => {
    btn.addEventListener("click", async () => {
        const id = btn.getAttribute("data-id");
        if (!confirm("⚠️ Are you sure you want to delete this appointment?")) return;

        try {
            const res = await fetch(`${API_URL}?id=${id}`, {
                method: "DELETE",
                headers: { "Content-Type": "application/x-www-form-urlencoded" }
            });

            const data = await res.json();
            if (res.ok && data.success) {
                alert("🗑️ Appointment deleted successfully!");
                btn.closest("tr").remove(); // remove row from table
            } else {
                alert("❌ Failed to delete appointment: " + (data.message || ""));
            }
        } catch (err) {
            console.error(err);
            alert("⚠️ Cannot connect to server!");
        }
    });
});
</script>

</body>
</html>
