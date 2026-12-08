<?php
session_start();
include("../config/conexao.php");

// Proteção de Cargo: Apenas Admin e Gerente podem gerenciar a equipe
$nivel_logado = strtolower($_SESSION['admin_nivel'] ?? 'operador');
if (!in_array($nivel_logado, ['admin', 'gerente'])) {
    header("Location: dashboard.php");
    exit;
}

$sucesso = "";
$erro = "";

// Processar Cadastro ou Edição
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id    = $_POST['id'] ?? '';
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = trim($_POST['senha'] ?? '');
    $nivel = trim($_POST['nivel'] ?? 'operador');

    if (empty($nome) || empty($email)) {
        $erro = "O nome e o e-mail são obrigatórios.";
    } else {
        try {
            if (!empty($id)) {
                // Atualizar funcionário existente
                if (!empty($senha)) {
                    $stmt = $conn->prepare("UPDATE admins SET nome = ?, email = ?, senha = ?, nivel = ? WHERE id = ?");
                    $stmt->bind_param("ssssi", $nome, $email, $senha, $nivel, $id);
                } else {
                    $stmt = $conn->prepare("UPDATE admins SET nome = ?, email = ?, nivel = ? WHERE id = ?");
                    $stmt->bind_param("sssi", $nome, $email, $nivel, $id);
                }
                if ($stmt->execute()) {
                    $sucesso = "Funcionário atualizado com sucesso!";
                }
            } else {
                // Cadastrar novo funcionário (Senha padrão: 1234)
                if (empty($senha)) {
                    $senha = "1234";
                }
                $stmt = $conn->prepare("INSERT INTO admins (nome, email, senha, nivel) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("ssss", $nome, $email, $senha, $nivel);
                if ($stmt->execute()) {
                    $sucesso = "Funcionário cadastrado com sucesso!";
                }
            }
        } catch (mysqli_sql_exception $e) {
            if ($e->getCode() === 1062) {
                $erro = "Erro: Este e-mail já está cadastrado para outro funcionário.";
            } else {
                $erro = "Erro na base de dados: " . $e->getMessage();
            }
        }
    }
}

// Ação de Excluir
if (isset($_GET['excluir'])) {
    $id_exc = (int)$_GET['excluir'];
    if ($id_exc !== (int)$_SESSION['admin_id']) {
        $conn->query("DELETE FROM admins WHERE id = $id_exc");
        header("Location: funcionarios.php");
        exit;
    } else {
        $erro = "Você não pode excluir o seu próprio usuário logado.";
    }
}

// Buscar funcionário para edição, se solicitado
$editando = null;
if (isset($_GET['editar'])) {
    $id_ed = (int)$_GET['editar'];
    $res_ed = $conn->query("SELECT * FROM admins WHERE id = $id_ed");
    if ($res_ed && $res_ed->num_rows > 0) {
        $editando = $res_ed->fetch_assoc();
    }
}

// Listar todos os funcionários
$lista_equipe = $conn->query("SELECT * FROM admins ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestão de Equipe - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #050505; color: #fff; }
        .card-dark { background-color: #0d0d0d; border: 1px solid #d4af37; border-radius: 12px; }
        .gold-text { color: #d4af37; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #f0c44c; }
        .form-control, .form-select { background-color: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus, .form-select:focus { background-color: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="gold-text"><i class="fa-solid fa-users-gear me-2"></i>Gestão de Funcionários & Equipe</h3>
            <a href="dashboard.php" class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Painel</a>
        </div>

        <?php if (!empty($sucesso)): ?><div class="alert alert-success"><?= $sucesso ?></div><?php endif; ?>
        <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>

        <!-- Formulário de Cadastro / Edição -->
        <div class="card card-dark p-4 mb-5">
            <h4 class="gold-text mb-3"><?= $editando ? 'Editar Funcionário' : 'Cadastrar Novo Funcionário' ?></h4>
            <form method="POST">
                <input type="hidden" name="id" value="<?= $editando['id'] ?? '' ?>">
                
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label gold-text">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($editando['nome'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label gold-text">E-mail de Acesso</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($editando['email'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label gold-text">Senha</label>
                        <input type="text" name="senha" class="form-control" placeholder="<?= $editando ? 'Manter atual' : 'Padrão: 1234' ?>">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label gold-text">Cargo / Nível</label>
                        <select name="nivel" class="form-select">
                            <?php $niv = $editando['nivel'] ?? 'operador'; ?>
                            <option value="admin" <?= $niv === 'admin' ? 'selected' : '' ?>>Administrador</option>
                            <option value="gerente" <?= $niv === 'gerente' ? 'selected' : '' ?>>Gerente</option>
                            <option value="operador" <?= $niv === 'operador' ? 'selected' : '' ?>>Operador</option>
                            <option value="monitor" <?= $niv === 'monitor' ? 'selected' : '' ?>>Monitor / Suporte</option>
                        </select>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-gold px-4"><?= $editando ? 'Salvar Alterações' : 'Cadastrar Funcionário' ?></button>
                    <?php if ($editando): ?>
                        <a href="funcionarios.php" class="btn btn-outline-secondary">Cancelar</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabela de Listagem -->
        <h4 class="gold-text mb-3">Equipe Cadastrada</h4>
        <div class="table-responsive">
            <table class="table table-dark table-striped border-warning align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Cargo</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lista_equipe && $lista_equipe->num_rows > 0): ?>
                        <?php while($func = $lista_equipe->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $func['id'] ?></td>
                                <td><?= htmlspecialchars($func['nome']) ?></td>
                                <td><?= htmlspecialchars($func['email']) ?></td>
                                <td>
                                    <?php 
                                        $cargo = strtolower($func['nivel'] ?? 'operador');
                                        $badge = 'bg-secondary';
                                        if($cargo === 'admin') $badge = 'bg-danger';
                                        elseif($cargo === 'gerente') $badge = 'bg-warning text-dark';
                                        elseif($cargo === 'operador') $badge = 'bg-info text-dark';
                                        elseif($cargo === 'monitor') $badge = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badge ?>"><?= ucfirst($cargo) ?></span>
                                </td>
                                <td class="text-end">
                                    <a href="funcionarios.php?editar=<?= $func['id'] ?>" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <a href="funcionarios.php?excluir=<?= $func['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Tem certeza que deseja remover este funcionário?');">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="5" class="text-center text-muted">Nenhum funcionário cadastrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>