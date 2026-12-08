<?php

session_start();

if (
    !isset($_SESSION['admin']) ||
    $_SESSION['admin'] !== true
){
    header("Location: ../index.php");
    exit;
}

include("../config/conexao.php");

$nome = trim($_POST['nome']);
$descricao = trim($_POST['descricao']);
if($preco < 0){
    die("Preço inválido.");
}

if($estoque < 0){
    die("Estoque inválido.");
}
$categoria_id = $_POST['categoria_id'];

$imagem = "";

if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){

    // Formatos permitidos
    $permitidos = [
        'jpg',
        'jpeg',
        'png',
        'gif',
        'webp',
        'avif',
        'bmp',
         'jfif'
    ];

    // Tamanho máximo: 5MB
    $tamanhoMaximo = 5 * 1024 * 1024;

    if($_FILES['imagem']['size'] > $tamanhoMaximo){
        die("A imagem deve ter no máximo 5MB.");
    }

    $nomeOriginal = $_FILES['imagem']['name'];

    $extensao = strtolower(
        pathinfo($nomeOriginal, PATHINFO_EXTENSION)
    );

    if(!in_array($extensao, $permitidos)){
        die(
            "Formato não permitido. Utilize JPG, JPEG, PNG, GIF, WEBP, AVIF ou BMP."
        );
    }

    // Nome único para evitar duplicidade
    $imagem = uniqid("produto_", true) . "." . $extensao;

    if(!move_uploaded_file(
        $_FILES['imagem']['tmp_name'],
        "../uploads/" . $imagem
    )){
        die("Erro ao fazer upload da imagem.");
    }
}

$sql = $conn->prepare("
INSERT INTO produtos
(
    categoria_id,
    nome,
    descricao,
    preco,
    estoque,
    imagem,
    status
)
VALUES
(
    ?, ?, ?, ?, ?, ?, 'ativo'
)
");

$sql->bind_param(
    "issdis",
    $categoria_id,
    $nome,
    $descricao,
    $preco,
    $estoque,
    $imagem
);

if($sql->execute()){

    header("Location:listar_produtos.php?sucesso=1");
    exit;

}else{

    echo "Erro ao salvar produto: " . $sql->error;
}
?>