<?php

session_start();

if(!isset($_SESSION['id'])){
    header("Location:../login.php");
    exit;
}

include("../config/conexao.php");

if(isset($_POST['salvar'])){

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];

    $sql = $conn->prepare("
    INSERT INTO categorias(nome,descricao,status)
    VALUES(?,?, 'ativo')
    ");

    $sql->bind_param("ss",$nome,$descricao);
    $sql->execute();
}

$categorias = $conn->query("
SELECT *
FROM categorias
ORDER BY nome
");

?>

<!DOCTYPE html>
<html>
<head>

<meta charset="utf-8">

<title>Categorias</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Categorias</h2>

<form method="POST">

<div class="mb-3">
<label>Nome</label>
<input type="text" name="nome" class="form-control" required>
</div>

<div class="mb-3">
<label>Descrição</label>
<textarea name="descricao" class="form-control"></textarea>
</div>

<button type="submit" name="salvar" class="btn btn-success">
Salvar Categoria
</button>

</form>

<hr>

<table class="table table-bordered">

<tr>
<th>ID</th>
<th>Nome</th>
<th>Status</th>
</tr>

<?php while($cat = $categorias->fetch_assoc()){ ?>

<tr>
<td><?= $cat['id'] ?></td>
<td><?= $cat['nome'] ?></td>
<td><?= $cat['status'] ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>

