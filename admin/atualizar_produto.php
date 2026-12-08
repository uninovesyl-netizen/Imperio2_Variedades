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

$id = intval($_POST['id']);

$nome = trim($_POST['nome']);
$categoria_id = intval($_POST['categoria_id']);
$descricao = trim($_POST['descricao']);
$preco = floatval($_POST['preco']);
$estoque = intval($_POST['estoque']);
$estoque_minimo = intval($_POST['estoque_minimo']);

$produtoAtual = $conn->query("
SELECT imagem
FROM produtos
WHERE id = $id
")->fetch_assoc();

$imagem = $produtoAtual['imagem'];

if(
    isset($_FILES['imagem']) &&
    $_FILES['imagem']['error'] == 0
){

    if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){

    $permitidos = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp',
        'avif',
        'bmp'
    ];

    $nomeOriginal = $_FILES['imagem']['name'];

    $extensao = strtolower(
        pathinfo($nomeOriginal, PATHINFO_EXTENSION)
    );

    if(!in_array($extensao, $permitidos)){
        die("Formato de imagem não permitido.");
    }

    $novoNome = uniqid() . "." . $extensao;

    move_uploaded_file(
        $_FILES['imagem']['tmp_name'],
        "uploads/" . $novoNome
    );

}else{

    $novoNome = "";
}

$sql = $conn->prepare("
UPDATE produtos
SET
    categoria_id = ?,
    nome = ?,
    descricao = ?,
    preco = ?,
    estoque = ?,
    estoque_minimo = ?,
    imagem = ?
WHERE id = ?
");

$sql->bind_param(
    "issdiisi",
    $categoria_id,
    $nome,
    $descricao,
    $preco,
    $estoque,
    $estoque_minimo,
    $imagem,
    $id
);

if($sql->execute()){

    header("Location:listar_produtos.php?sucesso=1");
    exit;

}else{

    echo "Erro ao atualizar produto: " . $conn->error;

}
?>