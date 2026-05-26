<?php

require_once 'config/Database.php';

$database = new Database();

$db = $database->getConnection();

if($db){
    echo "Conexão com banco funcionando!";
} else {
    echo "Erro na conexão";
}