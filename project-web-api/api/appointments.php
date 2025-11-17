<?php
include 'db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

// Decide "created_by" from frontend query param
$created_by = $_GET['created_by'] ?? 'humaira'; // default if not passed

// Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

switch($method) {
    case 'GET':

    // Check if ?created_by= is provided
    if (isset($_GET['created_by']) && $_GET['created_by'] !== '') {
        $cb = strtolower($_GET['created_by']);
        $stmt = $conn->prepare("SELECT * FROM appointments WHERE LOWER(created_by)=? ORDER BY date, time");
        $stmt->bind_param("s", $cb);
    }
    // Default: Get ALL appointments
    else {
        $stmt = $conn->prepare("SELECT * FROM appointments ORDER BY date, time");
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $appointments = $result->fetch_all(MYSQLI_ASSOC);

    echo json_encode($appointments);
    break;


    case 'POST':

    $status = $data['status'] ?? 'Pending'; // <-- create variable dulu

    $stmt = $conn->prepare("
        INSERT INTO appointments 
        (name, email, phone, service, date, time, status, created_by)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "ssssssss",
        $data['name'],
        $data['email'],
        $data['phone'],
        $data['service'],
        $data['date'],
        $data['time'],
        $status,       // <-- now pass variable, not expression
        $created_by
    );

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Appointment created"]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => $stmt->error]);
    }

    break;


    case 'PUT':
    if (!$id) { 
        http_response_code(400); 
        echo json_encode(["success"=>false,"message"=>"ID required"]); 
        exit; 
    }

    // Assign values to variables
    $name    = $data['name'] ?? '';
    $email   = $data['email'] ?? '';
    $phone   = $data['phone'] ?? '';
    $service = $data['service'] ?? '';
    $date    = $data['date'] ?? '';
    $time    = $data['time'] ?? '';
    $status  = $data['status'] ?? 'Pending';

    $stmt = $conn->prepare("UPDATE appointments SET status=? WHERE appointment_id=?");
$stmt->bind_param("si", $status, $id);


    if ($stmt->execute()) {
        echo json_encode(["success"=>true,"message"=>"Appointment updated"]);
    } else {
        http_response_code(500);
        echo json_encode(["success"=>false,"message"=>"Update failed: ".$stmt->error]);
    }
    break;


    case 'DELETE':
        if (!$id) { http_response_code(400); echo json_encode(["success"=>false,"message"=>"ID required"]); exit; }
        $stmt = $conn->prepare("DELETE FROM appointments WHERE appointment_id=?");
        $stmt->bind_param("i",$id);
        echo json_encode($stmt->execute() 
            ? ["success"=>true,"message"=>"Appointment deleted"] 
            : ["success"=>false,"message"=>"Delete failed"]);
        break;

    default:
        http_response_code(405);
        echo json_encode(["success"=>false,"message"=>"Method not allowed"]);
        break;
}
?>


    