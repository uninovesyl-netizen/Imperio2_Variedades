<?php

session_start();
include("config/conexao.php");

if(!isset($_POST['id'])){
    header("Location:index.php");
    exit;
}

$id = intval($_POST['id']);
$qtd = intval($_POST['quantidade'] ?? 1);

if($id <= 0){
    header("Location:index.php");
    exit;
}

if($qtd <= 0){
    $qtd = 1;
}

/* BUSCA PRODUTO */

$resultado = $conn->query(
"SELECT * FROM produtos WHERE id = $id"
);

if($resultado->num_rows == 0){
    die("Produto não encontrado.");
}

$produto = $resultado->fetch_assoc();

/* VALIDA ESTOQUE */

if($produto['estoque'] <= 0){
    die("Produto esgotado.");
}

if($qtd > $produto['estoque']){
    die(
    "Quantidade solicitada maior que o estoque disponível. Estoque atual: "
    . $produto['estoque']
    );
}

/* CARRINHO */

if(!isset($_SESSION['carrinho'])){
    $_SESSION['carrinho'] = [];
}

if(isset($_SESSION['carrinho'][$id])){

    $novaQtd = $_SESSION['carrinho'][$id] + $qtd;

    if($novaQtd > $produto['estoque']){
        die(
        "Quantidade total no carrinho excede o estoque disponível."
        );
    }

    $_SESSION['carrinho'][$id] = $novaQtd;

}else{

    $_SESSION['carrinho'][$id] = $qtd;

}

header("Location:carrinho.php");
exit;

?>
