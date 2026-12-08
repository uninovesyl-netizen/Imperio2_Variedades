<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// CORRIGIDO: Usa $_SESSION['cliente_id']
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

include("config/conexao.php");

if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
    header("Location: carrinho.php");
    exit;
}

$total = 0;

foreach ($_SESSION['carrinho'] as $produto_id => $qtd) {
    $produto = $conn->query("SELECT * FROM produtos WHERE id=$produto_id")->fetch_assoc();

    if (!$produto) {
        die("Produto não encontrado.");
    }

    if ($produto['estoque'] < $qtd) {
        die("Estoque insuficiente para " . $produto['nome']);
    }

    $total += ($produto['preco'] * $qtd);
}

$pedido_finalizado = false;
$pedido_id = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientes_id = $_SESSION['cliente_id']; // Sincronizado com a coluna 'clientes_id' da tabela pedidos
    $endereco = trim($_POST['endereco'] ?? '');
    $pagamento = $_POST['pagamento'] ?? 'PIX';
    $status = "Pendente";

    // Insere na tabela pedidos usando 'clientes_id'
    $stmt = $conn->prepare("INSERT INTO pedidos (clientes_id, total, endereco, forma_pagamento, status, data_pedido) VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->bind_param("idsss", $clientes_id, $total, $endereco, $pagamento, $status);
    $stmt->execute();

    $pedido_id = $conn->insert_id;

    foreach ($_SESSION['carrinho'] as $produto_id => $qtd) {
        $produto = $conn->query("SELECT * FROM produtos WHERE id=$produto_id")->fetch_assoc();
        $preco = $produto['preco'];

        // Insere na tabela de itens do pedido
        $item = $conn->prepare("INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco) VALUES (?, ?, ?, ?)");
        $item->bind_param("iiid", $pedido_id, $produto_id, $qtd, $preco);
        $item->execute();

        // Atualiza o estoque do produto
        $conn->query("UPDATE produtos SET estoque = estoque - $qtd WHERE id = $produto_id");
    }

    // Limpa o carrinho
    unset($_SESSION['carrinho']);
    $pedido_finalizado = true;
}

include("includes/header.php");
?>

<div class="container my-5 text-white" style="max-width: 600px;">
    <div class="card bg-dark text-white border-warning p-4 shadow text-center">
        <?php if ($pedido_finalizado): ?>
            <h2 class="text-success mb-3">Pedido realizado com sucesso!</h2>
            <p class="fs-5">Número do Pedido: <strong class="text-warning">#<?= $pedido_id; ?></strong></p>
            <a href="index.php" class="btn btn-warning fw-bold mt-3 px-4">Voltar para a Loja</a>
        <?php else: ?>
            <h3 class="text-warning">Erro ao processar</h3>
            <p>Ocorreu um erro ao finalizar o seu pedido. Tente novamente.</p>
            <a href="carrinho.php" class="btn btn-warning fw-bold mt-3">Voltar ao Carrinho</a>
        <?php endif; ?>
    </div>
</div>

<?php include("includes/footer.php"); ?>