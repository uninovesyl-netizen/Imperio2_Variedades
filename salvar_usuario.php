<?php
session_start();
include("config/conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome        = trim($_POST['nome'] ?? '');
    $cpf         = trim($_POST['cpf'] ?? '');
    $celular     = trim($_POST['celular'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $senha       = $_POST['senha'] ?? '';
    $cep         = trim($_POST['cep'] ?? '');
    $rua         = trim($_POST['rua'] ?? '');
    $numero      = trim($_POST['numero'] ?? '');
    $bairro      = trim($_POST['bairro'] ?? '');
    $cidade      = trim($_POST['cidade'] ?? '');
    $complemento = trim($_POST['complemento'] ?? '');

    if (empty($nome) || empty($cpf) || empty($celular) || empty($email) || empty($senha) || empty($cep) || empty($rua) || empty($numero) || empty($cidade)) {
        $_SESSION['erro_cadastro'] = "Por favor, preencha todos os campos obrigatórios.";
        header("Location: cadastro.php");
        exit;
    }

    $stmt = $conn->prepare("SELECT id FROM clientes WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        $_SESSION['erro_cadastro'] = "Este e-mail já está cadastrado.";
        header("Location: cadastro.php");
        exit;
    }

    $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
    $status = 'ativo';
    $ip_cadastro = $_SERVER['REMOTE_ADDR'] ?? '';

    $sql = "INSERT INTO clientes (nome_completo, cpf, whatsapp, email, senha, cep, rua, numero, bairro, cidade, complemento, status, ip_cadastro) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
    $stmt_insert = $conn->prepare($sql);
    $stmt_insert->bind_param("sssssssssssss", $nome, $cpf, $celular, $email, $senha_hash, $cep, $rua, $numero, $bairro, $cidade, $complemento, $status, $ip_cadastro);

    if ($stmt_insert->execute()) {
        $_SESSION['cliente_id']   = $stmt_insert->insert_id;
        $_SESSION['cliente_nome'] = $nome;
        header("Location: index.php?sucesso=cadastrado");
        exit;
    } else {
        $_SESSION['erro_cadastro'] = "Erro ao cadastrar. Tente novamente.";
        header("Location: cadastro.php");
        exit;
    }
} else {
    header("Location: cadastro.php");
    exit;
}
?>