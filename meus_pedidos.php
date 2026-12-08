<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config/conexao.php");

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$cliente_id = (int)$_SESSION['cliente_id'];

// Ação de Cancelamento
if (isset($_GET['cancelar_id'])) {
    $cancelar_id = (int)$_GET['cancelar_id'];
    $stmt_cancela = $conn->prepare("UPDATE pedidos SET status = 'Cancelado' WHERE id = ? AND clientes_id = ? AND status = 'Pendente'");
    $stmt_cancela->bind_param("ii", $cancelar_id, $cliente_id);
    $stmt_cancela->execute();
    header("Location: meus_pedidos.php");
    exit;
}

// Consulta atualizada para EXCLUIR os pedidos cancelados da listagem do cliente
$sql = "SELECT * FROM pedidos WHERE clientes_id = ? AND (status != 'Cancelado' AND status != 'cancelado') ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$pedidos = $stmt->get_result();

include("includes/header.php");
?>

<div class="container my-5 text-white" style="min-height: 400px;">
    <h2 class="text-warning mb-4 text-center">Meus Pedidos</h2>

    <?php if ($pedidos && $pedidos->num_rows > 0): ?>
        <div class="table-responsive">
            <table class="table table-dark table-striped border-warning align-middle">
                <thead>
                    <tr>
                        <th>Nº do Pedido</th>
                        <th>Data</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($pedido = $pedidos->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $pedido['id'] ?></td>
                            <td><?= date('d/m/Y H:i', strtotime($pedido['data_pedido'] ?? $pedido['created_at'] ?? 'now')) ?></td>
                            <td>R$ <?= number_format($pedido['total'] ?? 0, 2, ',', '.') ?></td>
                            <td>
                                <?php 
                                    $st = strtolower($pedido['status'] ?? 'pendente');
                                    $badge_class = ($st === 'pago' || $st === 'concluido') ? 'bg-success' : 'bg-warning text-dark';
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= ucfirst($pedido['status'] ?? 'Pendente') ?></span>
                            </td>
                            <td class="text-end">
                                <?php if (strtolower($pedido['status'] ?? 'pendente') === 'pendente'): ?>
                                    <a href="meus_pedidos.php?cancelar_id=<?= $pedido['id'] ?>" 
                                       class="btn btn-outline-danger btn-sm fw-bold" 
                                       onclick="return confirm('Tem certeza que deseja cancelar este pedido?');">
                                        Cancelar
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <p class="text-warning fs-5">Você ainda não possui nenhum pedido ativo no momento.</p>
            <a href="index.php" class="btn btn-warning fw-bold mt-3 px-4">Ir para a Loja</a>
        </div>
    <?php endif; ?>
</div>

<?php include("includes/footer.php"); ?>