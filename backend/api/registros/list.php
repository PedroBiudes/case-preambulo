<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

require_once '../../config/Database.php';

$database = new Database();

$db = $database->getConnection();

$query = "SELECT * FROM registros ORDER BY id DESC";

$stmt = $db->prepare($query);

$stmt->execute();

$registros = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($registros);