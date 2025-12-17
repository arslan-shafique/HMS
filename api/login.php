<?php
include_once 'config.php';

$data = json_decode(file_get_contents("php://input"));

if(isset($data->username) && isset($data->password)) {
    try {
        $query = "SELECT id, username, password, role FROM users WHERE username = :username LIMIT 1";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(":username", $data->username);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if($data->password === $row['password']) {
                unset($row['password']);
                echo json_encode([
                    "status" => "success",
                    "message" => "Login successful",
                    "user" => $row
                ]);
            } else {
                 http_response_code(401);
                 echo json_encode(["status" => "error", "message" => "Invalid password."]);
            }
        } else {
            http_response_code(401);
            echo json_encode(["status" => "error", "message" => "User not found."]);
        }
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
    }
} else {
    http_response_code(400);
    echo json_encode(["status" => "error", "message" => "Incomplete data. Provide username and password."]);
}
?>
