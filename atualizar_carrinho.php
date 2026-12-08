<?php

session_start();

if(
    isset($_GET['id']) &&
    isset($_GET['acao'])
){

    $id = intval($_GET['id']);
    $acao = $_GET['acao'];

    if(isset($_SESSION['carrinho'][$id])){

        if($acao == 'mais'){

            $_SESSION['carrinho'][$id]++;

        }

        if($acao == 'menos'){

            $_SESSION['carrinho'][$id]--;

            if($_SESSION['carrinho'][$id] <= 0){

                unset($_SESSION['carrinho'][$id]);

            }

        }

    }

}

header("Location:carrinho.php");
exit;