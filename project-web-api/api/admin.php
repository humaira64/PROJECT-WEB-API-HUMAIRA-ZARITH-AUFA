<?php
header("Content-Type: application/json");
include '../api/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // GET all admins (for Talend testing)
    $result = $conn->query("SELECT id, name, email, created_at FROM admin");
    $admins = [];
    while($row = $result->fetch_assoc()) {
        $admins[] = $row;
    }
    echo json_encode($admins);

} elseif ($method === 'POST') {
    // Create admin (signup)
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data['name'] ?? '';
    $email = $data['email'] ?? '';
    $password = $data['password'] ?? '';

    if (!$name || !$email || !$password) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO admin (name, email, password, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $name, $email, $password);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Admin created"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
}
elseif ($method === 'PUT') {

    $data = json_decode(file_get_contents("php://input"), true);
    $id = $data['id'] ?? '';
    $old = $data['old_password'] ?? '';
    $new = $data['new_password'] ?? '';

    if (!$id || !$old || !$new) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "ID, old_password & new_password required"]);
        exit;
    }

    // Check old password
    $check = $conn->prepare("SELECT password FROM admin WHERE id=?");
    $check->bind_param("i", $id);
    $check->execute();
    $result = $check->get_result()->fetch_assoc();

    if (!$result || $result['password'] !== $old) {
        http_response_code(400);
        echo json_encode(["success" => false, "message" => "Old password incorrect"]);
        exit;
    }

    // Update new password
    $stmt = $conn->prepare("UPDATE admin SET password=? WHERE id=?");
    $stmt->bind_param("si", $new, $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Password updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
}
elseif ($method === 'DELETE') {

    if (!isset($_GET['id'])) {
        echo json_encode(["success" => false, "message" => "ID required"]);
        exit;
    }

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM admin WHERE id=?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Admin deleted"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }
}
?>
