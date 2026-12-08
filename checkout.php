<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("config/conexao.php");

if (!isset($_SESSION['cliente_id'])) {
    header("Location: login.php");
    exit;
}

$cliente_id = (int)$_SESSION['cliente_id'];

$stmt_cli = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt_cli->bind_param("i", $cliente_id);
$stmt_cli->execute();
$cliente = $stmt_cli->get_result()->fetch_assoc();

$carrinho = $_SESSION['carrinho'] ?? [];
if (empty($carrinho)) {
    header("Location: carrinho.php");
    exit;
}

$total = 0;
foreach ($carrinho as $id => $qtd) {
    $sql = $conn->query("SELECT * FROM produtos WHERE id = $id LIMIT 1");
    if ($sql && $sql->num_rows > 0) {
        $produto = $sql->fetch_assoc();
        $total += ($produto['preco'] * $qtd);
    }
}

// Cálculos de Pagamento
$total_pix  = $total * 0.95;       // Desconto de 5% no Pix
$parcela5   = $total / 5;          // 5x sem juros
$total10    = $total * 1.10;       // 10% de juros totais
$parcela10  = $total10 / 10;       // 10x com juros

// --- FUNÇÃO PIX ESTÁTICO COMPATÍVEL COM TODOS OS BANCOS ---
function gerarPayloadPixEstatico($pix_chave, $merchant_name, $merchant_city) {
    $gui = "0014br.gov.bcb.pix";
    $key_len = str_pad(strlen($pix_chave), 2, '0', STR_PAD_LEFT);
    $sub_key = "01" . $key_len . $pix_chave;
    
    $tag26_val = $gui . $sub_key;
    $tag26 = "26" . str_pad(strlen($tag26_val), 2, '0', STR_PAD_LEFT) . $tag26_val;
    
    $payload = "000201";
    $payload .= $tag26;
    $payload .= "52040000";
    $payload .= "5303986";
    // Tag 54 omitida para evitar rejeição de valor fixo nos bancos
    $payload .= "5802BR";
    
    $name_len = str_pad(strlen($merchant_name), 2, '0', STR_PAD_LEFT);
    $payload .= "59" . $name_len . $merchant_name;
    
    $city_len = str_pad(strlen($merchant_city), 2, '0', STR_PAD_LEFT);
    $payload .= "60" . $city_len . $merchant_city;
    
    $tag62_val = "0503***";
    $tag62 = "62" . str_pad(strlen($tag62_val), 2, '0', STR_PAD_LEFT) . $tag62_val;
    $payload .= $tag62;
    
    $payload .= "6304";

    // Cálculo do CRC16-CCITT
    $polinomio = 0x1021;
    $resultado = 0xFFFF;
    for ($i = 0; $i < strlen($payload); $i++) {
        $resultado ^= (ord($payload[$i]) << 8);
        for ($j = 0; $j < 8; $j++) {
            if (($resultado & 0x8000) != 0) {
                $resultado = (($resultado << 1) ^ $polinomio) & 0xFFFF;
            } else {
                $resultado = ($resultado << 1) & 0xFFFF;
            }
        }
    }
    $crc = strtoupper(str_pad(dechex($resultado), 4, '0', STR_PAD_LEFT));
    return $payload . $crc;
}

// Gera a string oficial do Pix estático com a chave aleatória da loja
$payload_pix = gerarPayloadPixEstatico(
    "29cffa04-ed7e-46f6-b79f-1b252e4d557c", 
    "IMPERIO VARIEDADES", 
    "SAO PAULO"
);

$qr_code_url = "https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=" . urlencode($payload_pix); 

include("includes/header.php");
?>

<div class="container py-5">
    <h2 class="text-warning mb-4 text-center">Finalizar Pedido</h2>

    <div class="row">
        <div class="col-lg-8">
            <div class="card bg-dark text-white border-warning p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h4 class="text-warning mb-0">Endereço de Entrega Cadastrado</h4>
                    <a href="editar_perfil.php" class="btn btn-outline-warning btn-sm">Alterar Endereço</a>
                </div>
                <p class="mb-1"><strong>Rua:</strong> <?= htmlspecialchars($cliente['rua'] ?? 'Não informado') ?>, Nº <?= htmlspecialchars($cliente['numero'] ?? 'S/N') ?></p>
                <p class="mb-1"><strong>Bairro:</strong> <?= htmlspecialchars($cliente['bairro'] ?? 'Não informado') ?> | <strong>Cidade:</strong> <?= htmlspecialchars($cliente['cidade'] ?? 'Não informado') ?></p>
                <p class="mb-0"><strong>CEP:</strong> <?= htmlspecialchars($cliente['cep'] ?? 'Não informado') ?> <?php if(!empty($cliente['complemento'])): ?>| <strong>Comp:</strong> <?= htmlspecialchars($cliente['complemento']) ?><?php endif; ?></p>
            </div>

            <div class="card bg-dark text-white border-warning">
                <div class="card-body">
                    <form action="finalizar_pedido.php" method="POST">
                        <input type="hidden" name="endereco" value="<?= htmlspecialchars(($cliente['rua']??'').', '.($cliente['numero']??'').' - '.($cliente['bairro']??'').', '.($cliente['cidade']??'').' - CEP: '.($cliente['cep']??'')) ?>">

                        <h5 class="text-warning mb-3">Forma de Pagamento</h5>

                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="radio" name="pagamento" id="opt_pix" value="PIX" checked onchange="mudarPagamento()">
                            <label class="form-check-label text-white" for="opt_pix">
                                💚 <strong>PIX à Vista</strong> <span class="text-success fw-bold">(5% de desconto aplicado)</span>
                            </label>
                        </div>

                        <!-- Caixa do QR Code Estático Universal -->
                        <div id="pix-box" class="card bg-black border-secondary p-3 mb-3 text-center">
                            <p class="text-warning mb-2 fw-bold">Escaneie o QR Code abaixo com o app do seu banco:</p>
                            <div class="mb-2">
                                <img src="<?= $qr_code_url ?>" alt="QR Code Pix" style="background:#fff; padding:10px; border-radius:8px; max-width:140px;">
                            </div>
                            <small class="text-info">Escaneie e digite o valor final do pedido no app do banco.</small>
                        </div>

                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="radio" name="pagamento" id="opt_cred5" value="Cartao 5x" onchange="mudarPagamento()">
                            <label class="form-check-label text-white" for="opt_cred5">
                                💳 <strong>Cartão de Crédito (Até 5x sem juros)</strong> - 5x de R$ <?= number_format($parcela5, 2, ',', '.') ?>
                            </label>
                        </div>

                        <div class="mb-3 form-check">
                            <input class="form-check-input" type="radio" name="pagamento" id="opt_cred10" value="Cartao 10x" onchange="mudarPagamento()">
                            <label class="form-check-label text-white" for="opt_cred10">
                                💳 <strong>Cartão de Crédito (10x com juros)</strong> - 10x de R$ <?= number_format($parcela10, 2, ',', '.') ?> <span class="text-secondary small">(Total R$ <?= number_format($total10, 2, ',', '.') ?>)</span>
                            </label>
                        </div>

                        <div class="mb-4 form-check">
                            <input class="form-check-input" type="radio" name="pagamento" id="opt_boleto" value="Boleto" onchange="mudarPagamento()">
                            <label class="form-check-label text-white" for="opt_boleto">
                                📄 <strong>Boleto Bancário</strong>
                            </label>
                        </div>

                        <button type="submit" class="btn btn-warning w-100 fw-bold py-2 fs-5">Confirmar e Concluir Pedido</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card bg-black border-warning">
                <div class="card-body">
                    <h4 class="text-warning">Resumo do Pedido</h4>
                    <hr class="border-secondary">
                    <p class="mb-1">Subtotal: R$ <?= number_format($total, 2, ',', '.') ?></p>
                    <div id="resumo-detalhe" class="text-success fw-bold mb-2">Desconto Pix (5%): - R$ <?= number_format($total * 0.05, 2, ',', '.') ?></div>
                    <hr class="border-secondary">
                    <p class="mb-1">Total Final:</p>
                    <h3 class="text-warning" id="total-final">R$ <?= number_format($total_pix, 2, ',', '.') ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const valorSubtotal = <?= $total ?>;
const valorPix      = <?= $total_pix ?>;
const valor10x      = <?= $total10 ?>;

function mudarPagamento() {
    const isPix    = document.getElementById('opt_pix').checked;
    const isCred10 = document.getElementById('opt_cred10').checked;
    const pixBox   = document.getElementById('pix-box');
    const totalEl  = document.getElementById('total-final');
    const detEl    = document.getElementById('resumo-detalhe');

    if (isPix) {
        pixBox.style.display = 'block';
        detEl.className = 'text-success fw-bold mb-2';
        detEl.innerText = 'Desconto Pix (5%): - R$ ' + (valorSubtotal * 0.05).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        detEl.style.display = 'block';
        totalEl.innerText = 'R$ ' + valorPix.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    } else if (isCred10) {
        pixBox.style.display = 'none';
        detEl.className = 'text-danger fw-bold mb-2';
        detEl.innerText = 'Juros (10%): + R$ ' + (valorSubtotal * 0.10).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        detEl.style.display = 'block';
        totalEl.innerText = 'R$ ' + valor10x.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    } else {
        pixBox.style.display = 'none';
        detEl.style.display = 'none';
        totalEl.innerText = 'R$ ' + valorSubtotal.toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    }
}
</script>

<?php include("includes/footer.php"); ?>