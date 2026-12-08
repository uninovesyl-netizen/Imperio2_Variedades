<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location:../login.php");
    exit;
}

include("../config/conexao.php");

$resultado = $conn->query("
SELECT
    p.*,
    c.nome AS categoria
FROM produtos p
LEFT JOIN categorias c
    ON c.id = p.categoria_id
ORDER BY p.id DESC
");

?>

<!DOCTYPE html>

<html lang="pt-br">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Lista de Produtos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.img-produto{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:8px;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="d-flex justify-content-between align-items-center mb-3">

<h2>Produtos Cadastrados</h2>

<div>

<a href="dashboard.php" class="btn btn-secondary">
Dashboard
</a>

<a href="produtos.php" class="btn btn-success">
Novo Produto
</a>

</div>

</div>

<div class="table-responsive">

<table class="table table-bordered table-striped table-hover">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Imagem</th>
<th>Nome</th>
<th>Categoria</th>
<th>Preço</th>
<th>Estoque</th>
<th>Status</th>
<th>Ações</th>
</tr>

</thead>

<tbody>

<?php while($produto = $resultado->fetch_assoc()){ ?>

<tr>

<td>
<?php echo $produto['id']; ?>
</td>

<td>

<?php if(!empty($produto['imagem'])){ ?>

<img
src="../uploads/<?php echo htmlspecialchars($produto['imagem']); ?>"
class="img-produto">

<?php }else{ ?>

<span class="text-muted">
Sem imagem
</span>

<?php } ?>

</td>

<td>
<?php echo htmlspecialchars($produto['nome']); ?>
</td>

<td>
<?php echo !empty($produto['categoria']) ? htmlspecialchars($produto['categoria']) : 'Sem categoria'; ?>
</td>

<td>
R$ <?php echo number_format($produto['preco'],2,',','.'); ?>
</td>

<td>

<strong>
<?php echo $produto['estoque']; ?>
</strong>

</td>

<td>

<?php

$estoqueMinimo = isset($produto['estoque_minimo'])
    ? $produto['estoque_minimo']
    : 5;

if($produto['estoque'] <= $estoqueMinimo){

    echo "<span class='badge bg-danger'>
            Estoque Baixo
          </span>";

}else{

    echo "<span class='badge bg-success'>
            Normal
          </span>";

}

?>

</td>

<td>

<a
href="editar_produto.php?id=<?php echo $produto['id']; ?>"
class="btn btn-warning btn-sm">

Editar

</a>

<a
href="excluir_produto.php?id=<?php echo $produto['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Deseja excluir este produto?')">

Excluir

</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</div>

</body>
</html>
