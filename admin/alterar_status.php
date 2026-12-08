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

if(!isset($_GET['id'])){
    header("Location:pedidos.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
SELECT *
FROM pedidos
WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows == 0){
    die("Pedido não encontrado.");
}

$pedido = $resultado->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Alterar Status do Pedido</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.card-status{
    max-width:700px;
    margin:auto;
    border:none;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,.10);
}

.titulo{
    font-weight:bold;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="card card-status">

<div class="card-body">

<h2 class="titulo mb-4">
📦 Pedido #<?php echo $pedido['id']; ?>
</h2>

<form action="salvar_status.php" method="POST">

<input
type="hidden"
name="id"
value="<?php echo $pedido['id']; ?>">

<div class="mb-3">

<label class="form-label">
Status do Pedido
</label>

<select
name="status"
class="form-select"
required>

<option value="Pendente" <?php if($pedido['status']=='Pendente') echo 'selected'; ?>>
Pendente
</option>

<option value="Pago" <?php if($pedido['status']=='Pago') echo 'selected'; ?>>
Pago
</option>

<option value="Enviado" <?php if($pedido['status']=='Enviado') echo 'selected'; ?>>
Enviado
</option>

<option value="Entregue" <?php if($pedido['status']=='Entregue') echo 'selected'; ?>>
Entregue
</option>

<option value="Cancelado" <?php if($pedido['status']=='Cancelado') echo 'selected'; ?>>
Cancelado
</option>

</select>

</div>

<div class="mb-3">

<label class="form-label">
Valor do Pedido
</label>

<input
type="text"
class="form-control"
value="R$ <?php echo number_format($pedido['total'],2,',','.'); ?>"
readonly>

</div>

<div class="mb-3">

<label class="form-label">
Data do Pedido
</label>

<input
type="text"
class="form-control"
value="<?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?>"
readonly>

</div>

<div class="d-flex gap-2">

<button
type="submit"
class="btn btn-success">
Salvar Alterações
</button>

<a
href="pedidos.php"
class="btn btn-secondary">
Voltar
</a>

</div>

</form>

</div>

</div>

</div>

</body>

</html>