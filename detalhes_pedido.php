<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location: login.php");
    exit;
}

include("includes/header.php");
?>

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if($id <= 0){
    die("Pedido inválido.");
}

$usuario_id = $_SESSION['id'];

/*
VERIFICA SE O PEDIDO PERTENCE AO USUÁRIO
*/

$pedido = $conn->query("
SELECT *
FROM pedidos
WHERE id = $id
AND usuario_id = $usuario_id
LIMIT 1
");

if(!$pedido || $pedido->num_rows == 0){
    die("Pedido não encontrado.");
}

/*
BUSCA ITENS
*/

$itens = $conn->query("
SELECT
    i.*,
    p.nome
FROM itens_pedido i
INNER JOIN produtos p
    ON i.produto_id = p.id
WHERE i.pedido_id = $id
");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Detalhes do Pedido</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2 class="mb-4">
Pedido #<?= $id ?>
</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">
<tr>
    <th>Produto</th>
    <th>Quantidade</th>
    <th>Preço Unitário</th>
    <th>Subtotal</th>
</tr>
</thead>

<tbody>

<?php

$total = 0;

while($item = $itens->fetch_assoc()){

    $subtotal = $item['quantidade'] * $item['preco'];
    $total += $subtotal;

?>

<tr>

<td><?= htmlspecialchars($item['nome']) ?></td>

<td><?= $item['quantidade'] ?></td>

<td>
R$ <?= number_format($item['preco'], 2, ',', '.') ?>
</td>

<td>
R$ <?= number_format($subtotal, 2, ',', '.') ?>
</td>

</tr>

<?php } ?>

</tbody>

<tfoot>

<tr>

<th colspan="3" class="text-end">
Total
</th>

<th>
R$ <?= number_format($total, 2, ',', '.') ?>
</th>

</tr>

</tfoot>

</table>

<a href="meus_pedidos.php" class="btn btn-secondary">
Voltar
</a>

</div>

</body>
</html>

<?php include("includes/footer.php"); ?>