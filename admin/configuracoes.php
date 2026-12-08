<?php
session_start();

if(
   !isset($_SESSION['id']) ||
   $_SESSION['tipo'] != 'admin'
){
   header("Location: ../login.php");
   exit;
}

include("../config/conexao.php");

$config = $conn->query("
SELECT *
FROM configuracoes
ORDER BY id DESC
LIMIT 1
")->fetch_assoc();

if(!$config){
    die("Nenhuma configuração cadastrada.");
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Configurações</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.box{
    background:white;
    border-radius:15px;
    padding:25px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

.logo{
    max-width:180px;
}

</style>

</head>

<body>

<div class="container mt-4">

<div class="box">

<h2>⚙ Configurações da Loja</h2>

<hr>

<form
action="salvar_configuracoes.php"
method="post"
enctype="multipart/form-data">

<input
type="hidden"
name="id"
value="<?= $config['id']; ?>">

<div class="mb-3">

<label>Nome da Loja</label>

<input
type="text"
name="nome_loja"
class="form-control"
value="<?= $config['nome_loja']; ?>">

</div>

<div class="mb-3">

<label>Email</label>

<input
type="email"
name="email_contato"
class="form-control"
value="<?= $config['email_contato']; ?>">

</div>

<div class="mb-3">

<label>Telefone</label>

<input
type="text"
name="telefone"
class="form-control"
value="<?= $config['telefone']; ?>">

</div>

<div class="mb-3">

<label>Endereço</label>

<textarea
name="endereco"
class="form-control"
rows="3"><?= $config['endereco']; ?></textarea>

</div>

<div class="mb-3">

<label>Logo Atual</label>

<br>

<img
src="../img/uploads/<?= $config['logo']; ?>"
class="logo">

</div>

<div class="mb-3">

<label>Trocar Logo</label>

<input
type="file"
name="logo"
class="form-control">

</div>

<button
type="submit"
class="btn btn-success">

Salvar Configurações

</button>

<a
href="dashboard.php"
class="btn btn-secondary">

Voltar

</a>

</form>

</div>

</div>

</body>
</html>