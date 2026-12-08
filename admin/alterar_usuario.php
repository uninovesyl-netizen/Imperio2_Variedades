<?php

include("../config/conexao.php");

$id = intval($_GET['id']);

$usuario = $conn->query("
SELECT *
FROM usuarios
WHERE id = $id
")->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
<meta charset="UTF-8">
<title>Alterar Usuário</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container mt-5">

<h2><?php echo $usuario['nome']; ?></h2>

<form action="salvar_usuario.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $usuario['id']; ?>">

<label>Status</label>

<select
name="status"
class="form-select mb-3">

<option value="ativo">Ativo</option>
<option value="inativo">Inativo</option>

</select>

<button class="btn btn-success">
Salvar
</button>

</form>

</div>

</body>
</html>