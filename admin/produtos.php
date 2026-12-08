<?php
session_start();
include("../config/conexao.php");

// 1. Proteção: Verifica se está logado
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];

// 2. Busca os dados atualizados do usuário diretamente no banco para evitar perda de sessão
$res_user = $conn->query("SELECT nome, nivel FROM admins WHERE id = $admin_id");
if (!$res_user || $res_user->num_rows === 0) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}
$dados_user = $res_user->fetch_assoc();
$nivel_logado = strtolower($dados_user['nivel']);
$nome_logado = $dados_user['nome'];

// 3. Restrição de Cargo: Apenas Admin, Gerente e Monitor (Operadores são bloqueados)
if (!in_array($nivel_logado, ['admin', 'gerente', 'monitor'])) {
    header("Location: dashboard.php");
    exit;
}

// Ação de Excluir Produto (Direta e com Registro em Log)
if (isset($_GET['excluir'])) {
    $id_exc = (int)$_GET['excluir'];
    
    // Buscar nome do produto para o log antes de excluir
    $res_p = $conn->query("SELECT nome FROM produtos WHERE id = $id_exc");
    $prod_nome = ($res_p && $res_p->num_rows > 0) ? $res_p->fetch_assoc()['nome'] : "ID #$id_exc";

    // Executar exclusão
    if ($conn->query("DELETE FROM produtos WHERE id = $id_exc")) {
        // Registrar log de quem excluiu (Gerente, Monitor ou Admin)
        $detalhes_log = "O usuário {$nome_logado} (Cargo: " . ucfirst($nivel_logado) . ") excluiu o produto: '{$prod_nome}' (ID: {$id_exc})";
        @$conn->query("INSERT INTO logs (acao, data) VALUES ('" . $conn->real_escape_string($detalhes_log . " em " . date('Y-m-d H:i:s')) . "', NOW())");
    }

    header("Location: produtos.php");
    exit;
}

// Listar produtos
$lista_produtos = $conn->query("SELECT * FROM produtos ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos e Estoque - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #050505; color: #fff; }
        .card-dark { background-color: #0d0d0d; border: 1px solid #d4af37; border-radius: 12px; }
        .gold-text { color: #d4af37; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #f0c44c; }
        .table-dark { background-color: #0d0d0d; color: #fff; }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="gold-text mb-1"><i class="fa-solid fa-boxes-stacked me-2"></i>Controle de Produtos & Estoque</h3>
                <span class="text-secondary small">Logado como: <strong><?= htmlspecialchars($nome_logado) ?></strong> (<span class="text-warning"><?= ucfirst($nivel_logado) ?></span>)</span>
            </div>
            <div class="d-flex gap-2">
                <a href="editar_produto.php" class="btn btn-gold"><i class="fa-solid fa-plus me-1"></i> Novo Produto</a>
                <a href="dashboard.php" class="btn btn-outline-warning"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-dark table-striped border-warning align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Imagem</th>
                        <th>Nome do Produto</th>
                        <th>Preço</th>
                        <th>Estoque</th>
                        <th>Status</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($lista_produtos && $lista_produtos->num_rows > 0): ?>
                        <?php while($prod = $lista_produtos->fetch_assoc()): ?>
                            <tr>
                                <td>#<?= $prod['id'] ?></td>
                                <td>
                                    <?php 
                                        $img = !empty($prod['imagem']) ? "../img/uploads/" . $prod['imagem'] : "../img/uploads/1 (10).avif";
                                    ?>
                                    <img src="<?= $img ?>" alt="" style="width: 45px; height: 45px; object-fit: cover; border-radius: 6px;">
                                </td>
                                <td class="fw-bold"><?= htmlspecialchars($prod['nome']) ?></td>
                                <td class="text-warning">R$ <?= number_format($prod['preco'], 2, ',', '.') ?></td>
                                <td>
                                    <?php if ($prod['estoque'] <= 2): ?>
                                        <span class="badge bg-danger">Baixo: <?= $prod['estoque'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?= $prod['estoque'] ?> un.</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="badge <?= ($prod['status'] ?? 'ativo') === 'ativo' ? 'bg-success' : 'bg-secondary' ?>">
                                        <?= ucfirst($prod['status'] ?? 'ativo') ?>
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="editar_produto.php?id=<?= $prod['id'] ?>" class="btn btn-outline-warning btn-sm">Editar</a>
                                    <a href="produtos.php?excluir=<?= $prod['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Deseja realmente excluir este produto? A ação será registrada.');">Excluir</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center text-muted">Nenhum produto cadastrado.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>