<?php

include("../config/conexao.php");

$id = $_GET['id'];

$conn->query(
"DELETE FROM produtos
WHERE id=$id"
);

header("Location:listar_produtos.php");