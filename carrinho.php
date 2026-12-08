<?php

session_start();
require_once("config/conexao.php");

$carrinho = $_SESSION['carrinho'] ?? [];

include("includes/header.php");

?>

<div class="container py-5">

<h2 class="gold mb-4">
Meu Carrinho
</h2>

<?php

$total = 0;

if(empty($carrinho)):

?>

<div class="alert alert-warning">
Seu carrinho está vazio.
</div>

<a href="index.php" class="btn btn-warning">
Continuar Comprando
</a>

<?php else: ?>

<div class="table-responsive">

<table class="table table-dark table-striped align-middle">

<thead>

<tr>

<th>Imagem</th>
<th>Produto</th>
<th>Preço</th>
<th>Qtd</th>
<th>Subtotal</th>
<th>Ação</th>

</tr>

</thead>

<tbody>

<?php

foreach($carrinho as $id => $qtd):

$resultado = $conn->query(
"SELECT * FROM produtos WHERE id = $id LIMIT 1"
);

if(!$resultado || $resultado->num_rows == 0){
    continue;
}

$produto = $resultado->fetch_assoc();

$subtotal = $produto['preco'] * $qtd;

$total += $subtotal;

$imagem = "img/uploads/logo_imperio.png";

if(
!empty($produto['imagem']) &&
file_exists("uploads/".$produto['imagem'])
){
    $imagem = "uploads/".$produto['imagem'];
}

?>

<tr>

<td width="100">

<img
src="<?= $imagem ?>"
style="width:80px;height:80px;object-fit:cover;">

</td>

<td>

<?= htmlspecialchars($produto['nome']) ?>

</td>

<td>

R$ <?= number_format($produto['preco'],2,',','.') ?>

</td>

<td>

<?= $qtd ?>

</td>

<td>

R$ <?= number_format($subtotal,2,',','.') ?>

</td>

<td>

<a
href="remover_item.php?id=<?= $produto['id'] ?>"
class="btn btn-danger btn-sm">

Remover

</a>

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<div class="text-end">

<h3 class="gold">

Total:
R$ <?= number_format($total,2,',','.') ?>

</h3>

<a
href="checkout.php"
class="btn btn-success btn-lg">

Finalizar Compra

</a>

</div>

<?php endif; ?>

</div>

<?php include("includes/footer.php"); ?>
