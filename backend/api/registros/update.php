<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

require_once '../../config/Database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if(!$data || !isset($data->id)) {
    echo json_encode([
        "success" => false,
        "message" => "Dados inválidos ou ID não informado."
    ]);
    exit;
}

$query = "UPDATE registros SET
    nome = :nome,
    cpf = :cpf,
    email = :email,
    telefone = :telefone,
    endereco = :endereco, 
    valor = :valor
WHERE id = :id";

$stmt = $db->prepare($query);

$success = $stmt->execute([
    ':nome'      => $data->nome,
    ':cpf'       => $data->cpf,
    ':email'     => $data->email,
    ':telefone'  => $data->telefone,
    ':endereco'  => $data->endereco,
    ':valor'     => $data->valor,
    ':id'        => $data->id
]);

echo json_encode([
    "success" => $success,
    "message" => $success ? "Registro atualizado com sucesso" : "Erro ao executar a atualização no banco de dados."
]);

$success = $stmt->execute();

echo json_encode([
    "success" => $success,
    "message" => $success ? "Registro atualizado com sucesso" : "Erro ao executar a atualização no banco de dados."
]);