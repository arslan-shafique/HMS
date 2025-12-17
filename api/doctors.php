<?php
include_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
             $stmt = $pdo->prepare("SELECT * FROM doctors WHERE doctor_id = ?");
             $stmt->execute([$_GET['id']]);
             echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
        } else {
            $stmt = $pdo->prepare("SELECT * FROM doctors ORDER BY last_name ASC");
            $stmt->execute();
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        }
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->first_name) && !empty($data->last_name)) {
            $sql = "INSERT INTO doctors (first_name, last_name, specialization, phone, email) VALUES (?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->first_name, $data->last_name, $data->specialization ?? '', $data->phone ?? '', $data->email ?? ''])) {
                http_response_code(201);
                echo json_encode(["message" => "Doctor added.", "id" => $pdo->lastInsertId()]);
            } else {
                http_response_code(503);
                echo json_encode(["message" => "Unable to add doctor."]);
            }
        } else {
            http_response_code(400);
            echo json_encode(["message" => "Incomplete data."]);
        }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        if(!empty($data->doctor_id)) {
            $sql = "UPDATE doctors SET first_name=?, last_name=?, specialization=?, phone=?, email=? WHERE doctor_id=?";
            $stmt = $pdo->prepare($sql);
            if($stmt->execute([$data->first_name, $data->last_name, $data->specialization, $data->phone, $data->email, $data->doctor_id])) {
                echo json_encode(["message" => "Doctor updated."]);
            }
        } else {
             http_response_code(400);
             echo json_encode(["message" => "Missing ID."]);
        }
        break;

    case 'DELETE':
        $id = isset($_GET['id']) ? $_GET['id'] : (json_decode(file_get_contents("php://input"))->doctor_id ?? null);
        if($id) {
            $stmt = $pdo->prepare("DELETE FROM doctors WHERE doctor_id = ?");
            $stmt->execute([$id]);
            echo json_encode(["message" => "Doctor deleted."]);
        }
        break;
}
?>
