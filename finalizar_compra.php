<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include("config/conexao.php");

// Protege a página: se não estiver logado, redireciona para o login
if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$cliente_id = (int)$_SESSION['cliente_id'];

// Busca o carrinho do cliente logado usando 'clientes_id'
$sql_carrinho = "SELECT id FROM carrinho WHERE clientes_id = ?";
$stmt_c = $conn->prepare($sql_carrinho);
$stmt_c->bind_param("i", $cliente_id);
$stmt_c->execute();
$res_c = $stmt_c->get_result();

$subtotal = 0;
$itens = [];

if ($res_c->num_rows > 0) {
    $carrinho = $res_c->fetch_assoc();
    $carrinho_id = $carrinho['id'];

    $sql_itens = "SELECT ci.*, p.nome, p.preco FROM carrinho_itens ci JOIN produtos p ON ci.produto_id = p.id WHERE ci.carrinho_id = ?";
    $stmt_i = $conn->prepare($sql_itens);
    $stmt_i->bind_param("i", $carrinho_id);
    $stmt_i->execute();
    $res_i = $stmt_i->get_result();

    while ($item = $res_i->fetch_assoc()) {
        $subtotal += $item['preco'] * $item['quantidade'];
        $itens[] = $item;
    }
}

// Se o carrinho estiver vazio, volta para a loja
if ($subtotal <= 0) {
    header("Location: index.php");
    exit;
}

include("includes/header.php");
?>

<div class="container my-5" style="max-width: 800px;">
    <div class="card bg-dark text-white border-warning p-4 shadow">
        <h2 class="text-warning text-center mb-4">Finalizar Compra</h2>

        <!-- Resumo -->
        <div class="mb-4 p-3 border border-secondary rounded bg-black">
            <h5 class="text-warning">Resumo do Pedido</h5>
            <p class="mb-1">Subtotal: R$ <?= number_format($subtotal, 2, ',', '.') ?></p>
            <hr class="border-secondary">
            <h4 class="text-warning mb-0">Total Final: R$ <span id="total-final"><?= number_format($subtotal, 2, ',', '.') ?></span></h4>
        </div>

        <form action="processar_pedido.php" method="POST">
            <h5 class="text-warning mb-3">Forma de Pagamento</h5>

            <!-- Pix com 5% de desconto -->
            <div class="mb-3 form-check">
                <input class="form-check-input" type="radio" name="forma_pagamento" id="pix" value="pix" checked onchange="calcularPagamento()">
                <label class="form-check-label text-white" for="pix">
                    💚 <strong>Pix à Vista</strong> <span class="text-success fw-bold">(5% de desconto calculado na hora)</span>
                </label>
            </div>

            <!-- Cartão de Crédito -->
            <div class="mb-3 form-check">
                <input class="form-check-input" type="radio" name="forma_pagamento" id="credito" value="credito" onchange="calcularPagamento()">
                <label class="form-check-label text-white" for="credito">
                    💳 <strong>Cartão de Crédito</strong> (Até 5x sem juros ou até 10x com juros da operadora)
                </label>
                <div id="box-credito" class="mt-2 ps-4" style="display: none;">
                    <label class="form-label text-secondary small">Selecione as parcelas:</label>
                    <select name="parcelas" class="form-select form-select-sm bg-black text-white border-secondary">
                        <?php for($i=1; $i<=10; $i++): ?>
                            <?php 
                                $juros_texto = ($i <= 5) ? "Sem juros" : "Com juros da operadora";
                                $valor_parc = ($i <= 5) ? ($subtotal / $i) : (($subtotal * 1.15) / $i);
                            ?>
                            <option value="<?= $i ?>"><?= $i ?>x de R$ <?= number_format($valor_parc, 2, ',', '.') ?> (<?= $juros_texto ?>)</option>
                        <?php endfor; ?>
                    </select>
                </div>
            </div>

            <!-- Cartão de Débito -->
            <div class="mb-4 form-check">
                <input class="form-check-input" type="radio" name="forma_pagamento" id="debito" value="debito" onchange="calcularPagamento()">
                <label class="form-check-label text-white" for="debito">
                    🏦 <strong>Cartão de Débito</strong>
                </label>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 fs-5">Confirmar Pedido</button>
        </form>
    </div>
</div>

<script>
const valorOriginal = <?= $subtotal ?>;

function calcularPagamento() {
    const pix = document.getElementById('pix').checked;
    const credito = document.getElementById('credito').checked;
    const boxCredito = document.getElementById('box-credito');
    
    let total = valorOriginal;

    if (pix) {
        total = valorOriginal * 0.95; // Desconto de 5%
        boxCredito.style.display = 'none';
    } else if (credito) {
        boxCredito.style.display = 'block';
    } else {
        boxCredito.style.display = 'none';
    }

    document.getElementById('total-final').innerText = total.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}
</script>

<?php include("includes/footer.php"); ?>