<?php
include_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
            $stmt->execute([$_GET['id']]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $sql = "SELECT a.*, p.first_name as p_first, p.last_name as p_last, d.first_name as d_first, d.last_name as d_last 
                    FROM appointments a 
                    LEFT JOIN patients p ON a.patient_id = p.patient_id 
                    LEFT JOIN doctors d ON a.doctor_id = d.doctor_id 
                    ORDER BY a.appointment_datetime DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->patient_id) && !empty($data->doctor_id) && !empty($data->appointment_datetime)) {
            $sql = "INSERT INTO appointments (patient_id, doctor_id, appointment_datetime, reason, status) VALUES (?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->patient_id, $data->doctor_id, $data->appointment_datetime, $data->reason ?? '', $data->status ?? 'Scheduled'])) {
                http_response_code(201);
                echo json_encode(["message" => "Appointment scheduled.", "id" => $pdo->lastInsertId()]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Error scheduling appointment."]);
            }
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->appointment_id)) {
            $sql = "UPDATE appointments SET appointment_datetime=?, status=?, reason=? WHERE appointment_id=?";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->appointment_datetime, $data->status, $data->reason, $data->appointment_id])) {
                echo json_encode(["message" => "Appointment updated."]);
            }
        }
        break;

    case 'DELETE':
        $id = isset($_GET['id']) ? $_GET['id'] : (json_decode(file_get_contents("php://input"))->appointment_id ?? null);
        if($id) {
            $pdo->prepare("DELETE FROM appointments WHERE appointment_id=?")->execute([$id]);
            echo json_encode(["message" => "Appointment deleted."]);
        }
        break;
}
?>
