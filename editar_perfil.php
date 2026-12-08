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
$sucesso = "";
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_completo = trim($_POST['nome_completo'] ?? '');
    $cpf           = trim($_POST['cpf'] ?? '');
    $whatsapp      = trim($_POST['whatsapp'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $cep           = trim($_POST['cep'] ?? '');
    $rua           = trim($_POST['rua'] ?? '');
    $numero        = trim($_POST['numero'] ?? '');
    $bairro        = trim($_POST['bairro'] ?? '');
    $cidade        = trim($_POST['cidade'] ?? '');
    $complemento   = trim($_POST['complemento'] ?? '');

    if (empty($nome_completo) || empty($email)) {
        $erro = "Por favor, preencha os campos obrigatórios.";
    } else {
        $stmt = $conn->prepare("UPDATE clientes SET nome_completo = ?, cpf = ?, whatsapp = ?, email = ?, cep = ?, rua = ?, numero = ?, bairro = ?, cidade = ?, complemento = ? WHERE id = ?");
        $stmt->bind_param("ssssssssssi", $nome_completo, $cpf, $whatsapp, $email, $cep, $rua, $numero, $bairro, $cidade, $complemento, $cliente_id);

        if ($stmt->execute()) {
            $_SESSION['cliente_nome'] = $nome_completo;
            $sucesso = "Dados e endereço atualizados com sucesso!";
        } else {
            $erro = "Erro ao atualizar os dados.";
        }
    }
}

$stmt = $conn->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->bind_param("i", $cliente_id);
$stmt->execute();
$cliente = $stmt->get_result()->fetch_assoc();

include("includes/header.php");
?>

<div class="container my-5" style="max-width: 700px;">
    <div class="card bg-dark text-white border-warning p-4 shadow">
        <h2 class="text-warning text-center mb-4">Editar Meus Dados</h2>

        <?php if (!empty($sucesso)): ?>
            <div class="alert alert-success"><?= $sucesso ?></div>
        <?php endif; ?>

        <?php if (!empty($erro)): ?>
            <div class="alert alert-danger"><?= $erro ?></div>
        <?php endif; ?>

        <form method="POST">
            <h5 class="text-warning mb-3">Dados Pessoais</h5>
            <div class="mb-3">
                <label class="form-label text-warning">Nome Completo</label>
                <input type="text" name="nome_completo" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['nome_completo'] ?? '') ?>" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-warning">CPF</label>
                    <input type="text" name="cpf" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['cpf'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-warning">WhatsApp / Celular</label>
                    <input type="text" name="whatsapp" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['whatsapp'] ?? '') ?>">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label text-warning">E-mail</label>
                <input type="email" name="email" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['email'] ?? '') ?>" required>
            </div>

            <hr class="border-warning my-4">
            <h5 class="text-warning mb-3">Endereço de Entrega</h5>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label text-warning">CEP</label>
                    <input type="text" name="cep" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['cep'] ?? '') ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label text-warning">Rua / Logradouro</label>
                    <input type="text" name="rua" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['rua'] ?? '') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <label class="form-label text-warning">Número</label>
                    <input type="text" name="numero" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['numero'] ?? '') ?>">
                </div>
                <div class="col-md-8 mb-3">
                    <label class="form-label text-warning">Bairro</label>
                    <input type="text" name="bairro" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['bairro'] ?? '') ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label text-warning">Cidade</label>
                    <input type="text" name="cidade" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['cidade'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label text-warning">Complemento</label>
                    <input type="text" name="complemento" class="form-control bg-black text-white border-secondary" value="<?= htmlspecialchars($cliente['complemento'] ?? '') ?>">
                </div>
            </div>

            <button type="submit" class="btn btn-warning w-100 fw-bold py-2">Salvar Alterações</button>
        </form>
    </div>
</div>

<?php include("includes/footer.php"); ?>