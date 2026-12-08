<?php

// Lê as variáveis do Railway se existirem; caso contrário, usa o XAMPP local
$host = getenv('MYSQLHOST') ?: 'localhost';
$usuario = getenv('MYSQLUSER') ?: 'root';
$senha = getenv('MYSQLPASSWORD') ?: '1978';
$banco = getenv('MYSQLDATABASE') ?: 'imperio2_variedades';
$porta = getenv('MYSQLPORT') ?: '3306';

$conn = new mysqli(
    $host,
    $usuario,
    $senha,
    $banco,
    (int)$porta
);

if ($conn->connect_error) {
    die("Erro de conexão: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>