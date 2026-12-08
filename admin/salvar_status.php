<?php

session_start();

if(
    !isset($_SESSION['id']) ||
    $_SESSION['tipo'] != 'admin'
){
    header("Location:../login.php");
    exit;
}

include("../config/conexao.php");

if($_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: pedidos.php");
    exit;
}

$id = intval($_POST['id']);
$status = trim($_POST['status']);

$statusPermitidos = [
    'Pendente',
    'Pago',
    'Enviado',
    'Entregue',
    'Cancelado'
];

if(!in_array($status, $statusPermitidos)){
    die("Status inválido.");
}

$stmt = $conn->prepare("
UPDATE pedidos
SET status = ?
WHERE id = ?
");

$stmt->bind_param(
    "si",
    $status,
    $id
);

if($stmt->execute()){

    $_SESSION['mensagem_sucesso'] =
    "Status do pedido atualizado com sucesso!";

}else{

    $_SESSION['mensagem_erro'] =
    "Erro ao atualizar o pedido.";

}

$stmt->close();
$conn->close();

header("Location: pedidos.php");
exit;

?>