<?php

include("../config/conexao.php");

$id = $_POST['id'];
$nome_loja = $_POST['nome_loja'];
$email_contato = $_POST['email_contato'];
$telefone = $_POST['telefone'];
$endereco = $_POST['endereco'];

$logo = "";

if(!empty($_FILES['logo']['name'])){

    $logo = time()."_".$_FILES['logo']['name'];

    move_uploaded_file(
        $_FILES['logo']['tmp_name'],
        "../img/uploads/".$logo
    );

    $sql = "
    UPDATE configuracoes SET
    nome_loja='$nome_loja',
    email_contato='$email_contato',
    telefone='$telefone',
    endereco='$endereco',
    logo='$logo'
    WHERE id='$id'
    ";

}else{

    $sql = "
    UPDATE configuracoes SET
    nome_loja='$nome_loja',
    email_contato='$email_contato',
    telefone='$telefone',
    endereco='$endereco'
    WHERE id='$id'
    ";
}

$conn->query($sql);

header("Location: configuracoes.php?ok=1");
exit;