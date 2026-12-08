<?php

include("../config/conexao.php");

$id = intval($_POST['id']);
$status = $_POST['status'];

$stmt = $conn->prepare("
UPDATE clientes
SET status = ?
WHERE id = ?
");

$stmt->bind_param(
"si",
$status,
$id
);

$stmt->execute();

header("Location: clientes.php");

exit;