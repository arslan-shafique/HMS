<?php
// api/complete_appointment.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include_once 'config.php';
header("Content-Type: application/json");

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Method not allowed");
    }

    $input = file_get_contents("php://input");
    $data = json_decode($input);

    if (!$data) throw new Exception("Invalid JSON");
    
    // Validation
    if (empty($data->appointment_id) || empty($data->amount)) {
        throw new Exception("Missing appointment_id or amount");
    }

    // Start Transaction
    $pdo->beginTransaction();

    // 1. Insert Visit
    $sqlVisit = "INSERT INTO visits (appointment_id, visit_datetime, diagnosis, prescription, notes) VALUES (?, NOW(), ?, ?, ?)";
    $stmtVisit = $pdo->prepare($sqlVisit);
    $stmtVisit->execute([
        $data->appointment_id, 
        $data->diagnosis ?? '', 
        $data->prescription ?? '', 
        $data->notes ?? ''
    ]);
    $visitId = $pdo->lastInsertId();

    if (!$visitId) throw new Exception("Failed to create visit record");

    // 2. Insert Bill
    $sqlBill = "INSERT INTO billing (visit_id, amount, paid_status) VALUES (?, ?, ?)";
    $stmtBill = $pdo->prepare($sqlBill);
    if (!$stmtBill->execute([$visitId, $data->amount, 'UNPAID'])) {
        throw new Exception("Failed to create billing record");
    }

    // 3. Update Appointment
    $sqlUpdate = "UPDATE appointments SET status='Completed' WHERE appointment_id=?";
    $pdo->prepare($sqlUpdate)->execute([$data->appointment_id]);

    // Commit
    $pdo->commit();

    echo json_encode([
        "status" => "success", 
        "message" => "Appointment completed, Visit and Bill generated.",
        "visit_id" => $visitId
    ]);

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>
