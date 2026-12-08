<?php
session_start();
include("config/conexao.php");

$msg = "";

if(isset($_POST['email'])){

    $email = trim($_POST['email']);
    $novaSenha = substr(md5(time()),0,8);

    $hash = password_hash(
        $novaSenha,
        PASSWORD_DEFAULT
    );

    $sql = $conn->prepare("
    UPDATE usuarios
    SET senha=?
    WHERE email=?
    ");

    $sql->bind_param(
        "ss",
        $hash,
        $email
    );

    $sql->execute();

    if($sql->affected_rows > 0){

        $msg = "
        <div class='alert alert-success'>
        Nova senha temporária:
        <strong>$novaSenha</strong>
        </div>";
    }else{

        $msg = "
        <div class='alert alert-danger'>
        E-mail não encontrado.
        </div>";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Recuperar Senha</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#050505;
color:#fff;
}

.box{
max-width:500px;
margin:80px auto;
padding:30px;
background:#111;
border:1px solid #d4af37;
border-radius:15px;
}

h2{
color:#d4af37;
text-align:center;
margin-bottom:25px;
}

.form-control{
background:#000;
color:#fff;
border:1px solid #333;
}

.form-control:focus{
background:#000;
color:#fff;
border-color:#d4af37;
box-shadow:none;
}

.btn-gold{
background:#d4af37;
border:none;
color:#000;
font-weight:bold;
}

</style>

</head>
<body>

<div class="box">

<h2>Recuperar Senha</h2>

<?= $msg ?>

<form method="post">

<label>E-mail cadastrado</label>

<input
type="email"
name="email"
class="form-control mb-3"
required>

<button
type="submit"
class="btn btn-gold w-100">

Gerar Nova Senha

</button>

</form>

</div>

</body>
</html>