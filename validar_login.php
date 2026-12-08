<?php
session_start();
include("config/conexao.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $senha = $_POST['senha'] ?? '';

    if (empty($login) || empty($senha)) {
        $_SESSION['erro_login'] = "Preencha todos os campos.";
        header("Location: login.php");
        exit;
    }

    // 1. Verifica na tabela 'admins' pelo e-mail
    $stmt_adm = $conn->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
    if ($stmt_adm) {
        $stmt_adm->bind_param("s", $login);
        $stmt_adm->execute();
        $res_adm = $stmt_adm->get_result();

        if ($res_adm && $res_adm->num_rows === 1) {
            $user = $res_adm->fetch_assoc();
            
            // Aceita senha direta ou hash
            if ($senha === $user['senha'] || password_verify($senha, $user['senha'])) {
                $_SESSION['admin_id']    = $user['id'];
                $_SESSION['admin_nome']  = $user['nome'];
                $_SESSION['admin_nivel'] = $user['nivel'] ?? 'admin';
                
                header("Location: admin/dashboard.php");
                exit;
            }
        }
    }

    // 2. Se não for admin, verifica na tabela 'clientes'
    $stmt_cli = $conn->prepare("SELECT * FROM clientes WHERE email = ? OR whatsapp = ? LIMIT 1");
    if ($stmt_cli) {
        $stmt_cli->bind_param("ss", $login, $login);
        $stmt_cli->execute();
        $res_cli = $stmt_cli->get_result();

        if ($res_cli && $res_cli->num_rows === 1) {
            $cliente = $res_cli->fetch_assoc();
            
            if ($senha === $cliente['senha'] || password_verify($senha, $cliente['senha'])) {
                $_SESSION['cliente_id']   = $cliente['id'];
                $_SESSION['cliente_nome'] = $cliente['nome_completo'];

                header("Location: index.php");
                exit;
            }
        }
    }

    $_SESSION['erro_login'] = "E-mail/Celular ou senha incorretos.";
    header("Location: login.php");
    exit;
} else {
    header("Location: login.php");
    exit;
}
?>