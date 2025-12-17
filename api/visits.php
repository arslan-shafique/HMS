<?php
include_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $sql = "SELECT v.*, a.appointment_datetime, p.first_name, p.last_name 
                FROM visits v
                JOIN appointments a ON v.appointment_id = a.appointment_id
                JOIN patients p ON a.patient_id = p.patient_id
                ORDER BY v.visit_datetime DESC";
        $stmt = $pdo->query($sql);
        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->appointment_id)) {
            $sql = "INSERT INTO visits (appointment_id, visit_datetime, diagnosis, prescription, notes) VALUES (?,NOW(),?,?,?)";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->appointment_id, $data->diagnosis, $data->prescription, $data->notes])) {
                // Update appointment status to Completed
                $pdo->prepare("UPDATE appointments SET status='Completed' WHERE appointment_id=?")->execute([$data->appointment_id]);
                echo json_encode(["message" => "Visit recorded.", "id" => $pdo->lastInsertId()]);
            }
        }
        break;
}
?>
