<?php
session_start();
include("config/conexao.php");

if (!isset($_SESSION['recupera_cliente_id'])) {
    header("Location: login.php");
    exit;
}

$erro = "";
$sucesso = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nova_senha = $_POST['nova_senha'] ?? '';
    $confirma_senha = $_POST['confirma_senha'] ?? '';

    if (empty($nova_senha) || empty($confirma_senha)) {
        $erro = "Preencha todos os campos.";
    } elseif ($nova_senha !== $confirma_senha) {
        $erro = "As senhas não coincidem.";
    } else {
        $cliente_id = $_SESSION['recupera_cliente_id'];
        $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE clientes SET senha = ? WHERE id = ?");
        $stmt->bind_param("si", $senha_hash, $cliente_id);
        
        if ($stmt->execute()) {
            unset($_SESSION['recupera_cliente_id']);
            $sucesso = "Senha redefinida com sucesso! Redirecionando...";
            header("refresh:2;url=login.php");
        } else {
            $erro = "Erro ao atualizar a senha.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nova Senha - Império Variedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #050505; color: #fff; }
        .box { max-width: 500px; margin: 60px auto; }
        .card { background: #0d0d0d; border: 1px solid #d4af37; border-radius: 15px; }
        .gold { color: #d4af37; }
        label { color: #d4af37; font-weight: 600; }
        .form-control { background: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus { background: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
        .btn-gold { background: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background: #f0c44c; }
    </style>
</head>
<body>
<div class="container">
    <div class="box">
        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h3 class="gold mb-2">Redefinir Senha</h3>
                    <p class="text-muted small">Insira a sua nova palavra-passe</p>
                </div>

                <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro; ?></div><?php endif; ?>
                <?php if (!empty($sucesso)): ?><div class="alert alert-success"><?= $sucesso; ?></div><?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Nova Senha</label>
                        <input type="password" name="nova_senha" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirmar Nova Senha</label>
                        <input type="password" name="confirma_senha" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2">Salvar Nova Senha</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>