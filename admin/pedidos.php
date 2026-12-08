<?php
session_start();
include("../config/conexao.php");

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

$admin_id = $_SESSION['admin_id'];
$res_user = $conn->query("SELECT nivel FROM admins WHERE id = $admin_id");
if (!$res_user || $res_user->num_rows === 0) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}
$nivel_logado = strtolower($res_user->fetch_assoc()['nivel']);

// Restrição: Apenas Admin, Gerente e Monitor
if (!in_array($nivel_logado, ['admin', 'gerente', 'monitor'])) {
    header("Location: dashboard.php");
    exit;
}

// Ação de Excluir Pedido
if (isset($_GET['excluir'])) {
    $id_exc = (int)$_GET['excluir'];
    $conn->query("DELETE FROM pedidos WHERE id = $id_exc");
    header("Location: pedidos.php");
    exit;
}

// Atualizar status se enviado via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pedido_id'], $_POST['novo_status'])) {
    $id_ped = (int)$_POST['pedido_id'];
    $status = trim($_POST['novo_status']);
    
    $stmt = $conn->prepare("UPDATE pedidos SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $id_ped);
    $stmt->execute();
    header("Location: pedidos.php");
    exit;
}

// Consulta listando apenas pedidos ativos (excluindo os cancelados para não poluírem a tela)
$sql = "SELECT * FROM pedidos WHERE status != 'cancelado' ORDER BY id DESC";
$lista_pedidos = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pedidos dos Clientes - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #050505; color: #fff; }
        .card-dark { background-color: #0d0d0d; border: 1px solid #d4af37; border-radius: 12px; }
        .gold-text { color: #d4af37; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #f0c44c; }
        .table-dark { background-color: #0d0d0d; color: #fff; }
        .form-select { background-color: #111; color: #fff; border-color: #333; }
    </style>
</head>
<body>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="gold-text"><i class="fa-solid fa-cart-shopping me-2"></i>Pedidos dos Clientes</h3>
            <a href="dashboard.php" class="btn btn-outline-warning"><i class="fa-solid fa-arrow-left me-1"></i> Voltar ao Painel</a>
        </div>

        <?php if ($lista_pedidos && $lista_pedidos->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-dark table-striped border-warning align-middle">
                    <thead>
                        <tr>
                            <th>Pedido #</th>
                            <th>Total</th>
                            <th>Status Atual</th>
                            <th class="text-end">Ações / Atualizar Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($ped = $lista_pedidos->fetch_assoc()): ?>
                            <tr>
                                <td class="fw-bold">#<?= $ped['id'] ?></td>
                                <td class="text-warning fw-bold">R$ <?= number_format($ped['total'] ?? 0, 2, ',', '.') ?></td>
                                <td>
                                    <?php 
                                        $st = strtolower($ped['status'] ?? 'pendente');
                                        $badge_bg = 'bg-secondary';
                                        if($st === 'pago') $badge_bg = 'bg-info text-dark';
                                        elseif($st === 'enviado') $badge_bg = 'bg-primary';
                                        elseif($st === 'concluido') $badge_bg = 'bg-success';
                                    ?>
                                    <span class="badge <?= $badge_bg ?>"><?= ucfirst($st) ?></span>
                                </td>
                                <td class="text-end">
                                    <div class="d-inline-flex gap-2 justify-content-end align-items-center">
                                        <form method="POST" class="d-inline-flex gap-2 align-items-center m-0">
                                            <input type="hidden" name="pedido_id" value="<?= $ped['id'] ?>">
                                            <select name="novo_status" class="form-select form-select-sm w-auto">
                                                <option value="pendente" <?= $st === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                                                <option value="pago" <?= $st === 'pago' ? 'selected' : '' ?>>Pago</option>
                                                <option value="enviado" <?= $st === 'enviado' ? 'selected' : '' ?>>Enviado</option>
                                                <option value="concluido" <?= $st === 'concluido' ? 'selected' : '' ?>>Concluído</option>
                                                <option value="cancelado" <?= $st === 'cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                            </select>
                                            <button type="submit" class="btn btn-gold btn-sm">Salvar</button>
                                        </form>
                                        <a href="pedidos.php?excluir=<?= $ped['id'] ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Deseja realmente excluir este pedido?');" title="Excluir Pedido">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <!-- Tela elegante exibindo "Sem pedidos no momento" -->
            <div class="card card-dark text-center py-5">
                <div class="card-body">
                    <i class="fa-solid fa-box-open fa-3x text-secondary mb-3"></i>
                    <h4 class="text-white">Sem pedidos no momento</h4>
                    <p class="text-muted">Assim que os clientes realizarem compras ativas, elas aparecerão aqui.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>