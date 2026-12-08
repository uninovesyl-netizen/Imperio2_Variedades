<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$sucesso = "";
$erro = "";

// Processar atualização do próprio perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome        = trim($_POST['nome'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $nova_senha  = trim($_POST['nova_senha'] ?? '');

    if (empty($nome) || empty($email)) {
        $erro = "O nome e o e-mail são obrigatórios.";
    } else {
        if (!empty($nova_senha)) {
            // Atualiza com nova senha
            $stmt = $conn->prepare("UPDATE admins SET nome = ?, email = ?, senha = ? WHERE id = ?");
            $stmt->bind_param("sssi", $nome, $email, $nova_senha, $admin_id);
        } else {
            // Mantém a senha atual
            $stmt = $conn->prepare("UPDATE admins SET nome = ?, email = ? WHERE id = ?");
            $stmt->bind_param("ssi", $nome, $email, $admin_id);
        }

        if ($stmt->execute()) {
            $_SESSION['admin_nome'] = $nome; // Atualiza na sessão
            $sucesso = "Perfil atualizado com sucesso!";
        } else {
            $erro = "Erro ao atualizar perfil (E-mail pode já estar em uso).";
        }
    }
}

// Buscar dados atuais do funcionário logado
$res = $conn->query("SELECT * FROM admins WHERE id = $admin_id");
$dados_admin = $res->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Perfil - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #050505; color: #fff; }
        .card-dark { background-color: #0d0d0d; border: 1px solid #d4af37; border-radius: 12px; }
        .gold-text { color: #d4af37; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #f0c44c; }
        .form-control { background-color: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus { background-color: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
    </style>
</head>
<body>

    <div class="container my-5" style="max-width: 600px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="gold-text"><i class="fa-solid fa-user-gear me-2"></i>Meu Perfil</h3>
            <a href="dashboard.php" class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Painel</a>
        </div>

        <?php if (!empty($sucesso)): ?><div class="alert alert-success"><?= $sucesso ?></div><?php endif; ?>
        <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>

        <div class="card card-dark p-4">
            <form method="POST">
                <div class="mb-3">
                    <label class="form-label gold-text">Nome Completo</label>
                    <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($dados_admin['nome']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label gold-text">E-mail de Acesso</label>
                    <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($dados_admin['email']) ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label gold-text">Nova Senha <span class="text-muted small">(Deixe em branco para manter a atual)</span></label>
                    <input type="password" name="nova_senha" class="form-control" placeholder="Digite apenas se quiser alterar">
                </div>

                <div class="mb-3">
                    <label class="form-label text-secondary">Cargo Atribuído</label>
                    <input type="text" class="form-control" value="<?= ucfirst($dados_admin['nivel']) ?>" disabled>
                </div>

                <button type="submit" class="btn btn-gold w-100 py-2">Salvar Alterações</button>
            </form>
        </div>
    </div>

</body>
</html>