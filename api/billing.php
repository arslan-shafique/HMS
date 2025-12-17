<?php
// api/billing.php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include_once 'config.php';
header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

try {
    if ($method === 'GET') {
        $sql = "SELECT b.*, v.visit_datetime, p.first_name, p.last_name 
                FROM billing b
                JOIN visits v ON b.visit_id = v.visit_id
                JOIN appointments a ON v.appointment_id = a.appointment_id
                JOIN patients p ON a.patient_id = p.patient_id
                ORDER BY b.created_at DESC";
        $stmt = $pdo->query($sql);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    }
    elseif ($method === 'POST') {
        $input = file_get_contents("php://input");
        $data = json_decode($input);

        if (!$data) {
            throw new Exception("Invalid JSON received: " . substr($input, 0, 50));
        }

        if (empty($data->visit_id) || !isset($data->amount)) {
            throw new Exception("Missing required fields: visit_id or amount");
        }

        $stmt = $pdo->prepare("INSERT INTO billing (visit_id, amount, paid_status) VALUES (?,?,?)");
        $status = $data->paid_status ?? 'UNPAID';

        if ($stmt->execute([$data->visit_id, $data->amount, $status])) {
            echo json_encode(["message" => "Bill generated successfully", "id" => $pdo->lastInsertId()]);
        } else {
            throw new Exception("Database Insert Failed: " . implode(" ", $stmt->errorInfo()));
        }
    }
    elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->bill_id)) {
            $pdo->prepare("UPDATE billing SET paid_status=? WHERE bill_id=?")->execute([$data->paid_status, $data->bill_id]);
            echo json_encode(["message" => "Bill updated."]);
        }
    }
} catch (Exception $e) {
    http_response_code(400); // Bad Request
    echo json_encode(["message" => "Error: " . $e->getMessage()]);
}
?>
