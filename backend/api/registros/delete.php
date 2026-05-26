<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: DELETE");
header("Content-Type: application/json");

require_once '../../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? $_GET['id'] : null;

if(!$id) {

    echo json_encode([
        "success" => false,
        "message" => "ID não informado"
    ]);

    exit;
}

$query = "DELETE FROM registros WHERE id = :id";

$stmt = $db->prepare($query);

$stmt->bindParam(':id', $id);

$success = $stmt->execute();

echo json_encode([
    "success" => $success
]);