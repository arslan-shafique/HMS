<?php
include_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $stmt = $pdo->prepare("SELECT * FROM patients WHERE patient_id = ?");
            $stmt->execute([$_GET['id']]);
            $patient = $stmt->fetch(PDO::FETCH_ASSOC);
            echo json_encode($patient ? $patient : ["message" => "Patient not found"]);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM patients ORDER BY created_at DESC");
            $stmt->execute();
            $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($patients);
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->first_name) && !empty($data->last_name) && !empty($data->phone)) {
            $sql = "INSERT INTO patients (first_name, last_name, phone, date_of_birth, address) VALUES (?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            try {
                if($stmt->execute([$data->first_name, $data->last_name, $data->phone, $data->date_of_birth ?? null, $data->address ?? null])) {
                    http_response_code(201);
                    echo json_encode(["message" => "Patient created successfully", "id" => $pdo->lastInsertId()]);
                } else {
                    http_response_code(503);
                    echo json_encode(["message" => "Unable to create patient."]);
                }
            } catch(PDOException $e) {
                 http_response_code(500);
                 echo json_encode(["message" => "Error: " . $e->getMessage()]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data. Names and phone are required."]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->patient_id)) {
            $sql = "UPDATE patients SET first_name=?, last_name=?, phone=?, date_of_birth=?, address=? WHERE patient_id=?";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->first_name, $data->last_name, $data->phone, $data->date_of_birth, $data->address, $data->patient_id])) {
                echo json_encode(["message" => "Patient updated."]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to update patient."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Missing patient_id."]);
        }
        break;

    case 'DELETE':
         // Handle both query param or body
         $id = isset($_GET['id']) ? $_GET['id'] : (json_decode(file_get_contents("php://input"))->patient_id ?? null);
         if($id) {
             $stmt = $pdo->prepare("DELETE FROM patients WHERE patient_id = ?");
             if($stmt->execute([$id])) {
                 echo json_encode(["message" => "Patient deleted."]);
             } else {
                 http_response_code(503);
                 echo json_encode(["message" => "Unable to delete patient."]);
             }
         } else {
             http_response_code(400);
             echo json_encode(["message" => "Missing ID."]);
         }
         break;
}
?>
