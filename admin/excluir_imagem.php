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

$id = intval($_GET['id']);

$stmt = $conn->prepare("
SELECT imagem
FROM produtos
WHERE id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if($resultado->num_rows > 0){

    $produto = $resultado->fetch_assoc();

    if(
        !empty($produto['imagem']) &&
        file_exists("../uploads/".$produto['imagem'])
    ){
        unlink("../uploads/".$produto['imagem']);
    }

    $update = $conn->prepare("
    UPDATE produtos
    SET imagem = NULL
    WHERE id = ?
    ");

    $update->bind_param("i", $id);
    $update->execute();
}

header("Location: editar_produto.php?id=".$id);
exit;