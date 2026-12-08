<?php
session_start();

if (
    !isset($_SESSION['id']) ||
    $_SESSION['tipo'] != 'admin'
)

{
    header("Location: ../login.php");
    exit;
}

include("../config/conexao.php");

$usuarios = $conn->query("
SELECT *
FROM clientes
ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Clientes</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-4">

<h2>Clientes Cadastrados</h2>

<table class="table table-bordered table-striped">

<thead class="table-dark">

<tr>
<th>ID</th>
<th>Nome</th>
<th>Email</th>
<th>Celular</th>
<th>Tipo</th>
<th>Status</th>
<th>Ações</th>
</tr>

</thead>

<tbody>

<?php while($clientes = $clientes->fetch_assoc()){ ?>

<tr>

<td><?php echo $clientes['id']; ?></td>
<td><?php echo $clientes['nome']; ?></td>
<td><?php echo $clientes['email']; ?></td>
<td><?php echo $clientes['celular']; ?></td>
<td><?php echo $clientes['tipo']; ?></td>
<td><?php echo $clientes['status']; ?></td>

<td>

<a
href="alterar_clientes.php?id=<?php echo $clientes['id']; ?>"
class="btn btn-warning btn-sm">
Alterar Status
</a>

</td>

</tr>

<?php } ?>

</tbody>

</table>

</div>

</body>
</html>