<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include("config/conexao.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$usuario_id = $_SESSION['id'];

if($id <= 0){
    die("Pedido inválido.");
}

/*
VERIFICA SE O PEDIDO PERTENCE AO USUÁRIO
*/

$pedido = $conn->query("
SELECT id
FROM pedidos
WHERE id = $id
AND usuario_id = $usuario_id
LIMIT 1
");

if(!$pedido || $pedido->num_rows == 0){
    die("Pedido não encontrado.");
}

/*
CANCELA O PEDIDO
*/

$conn->query("
UPDATE pedidos
SET status = 'cancelado'
WHERE id = $id
");

/*
OPCIONAL:
DEVOLVER ESTOQUE DOS PRODUTOS
*/

$itens = $conn->query("
SELECT produto_id, quantidade
FROM itens_pedido
WHERE pedido_id = $id
");

while($item = $itens->fetch_assoc()){

    $produto_id = $item['produto_id'];
    $quantidade = $item['quantidade'];

    $conn->query("
    UPDATE produtos
    SET estoque = estoque + $quantidade
    WHERE id = $produto_id
    ");
}

header("Location: meus_pedidos.php");
exit;

?>
