<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Content-Type: application/json");

require_once '../../config/Database.php';

$database = new Database();
$db = $database->getConnection();

if(!isset($_FILES['file'])) {

    echo json_encode([
        "success" => false,
        "message" => "Arquivo não enviado"
    ]);

    exit;
}

$file = $_FILES['file']['tmp_name'];

$handle = fopen($file, 'r');

if($handle === false) {

    echo json_encode([
        "success" => false,
        "message" => "Erro ao abrir CSV"
    ]);

    exit;
}

$linha = 0;

while(($data = fgetcsv($handle, 1000, ";")) !== false) {

    // pula cabeçalho
    if($linha == 0) {
        $linha++;
        continue;
    }

    $nome = isset($data[0]) ? $data[0] : '';
    $cpf = isset($data[1]) ? $data[1] : '';
    $email = isset($data[2]) ? $data[2] : '';
    $telefone = isset($data[3]) ? $data[3] : '';
    $endereco = isset($data[4]) ? $data[4] : '';
    $valor = isset($data[5]) ? str_replace(',', '.', $data[5]) : 0;

    $query = "INSERT INTO registros
    (
        nome,
        cpf,
        email,
        telefone,
        endereco,
        valor
    )
    VALUES
    (
        :nome,
        :cpf,
        :email,
        :telefone,
        :endereco,
        :valor
    )";

    $stmt = $db->prepare($query);

    $stmt->bindParam(':nome', $nome);
    $stmt->bindParam(':cpf', $cpf);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':telefone', $telefone);
    $stmt->bindParam(':endereco', $endereco);
    $stmt->bindParam(':valor', $valor);

    $stmt->execute();

    $linha++;
}

fclose($handle);

echo json_encode([
    "success" => true,
    "message" => "CSV importado com sucesso"
]);