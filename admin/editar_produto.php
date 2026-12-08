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

if (!in_array($nivel_logado, ['admin', 'gerente', 'monitor'])) {
    header("Location: dashboard.php");
    exit;
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$produto = ['nome' => '', 'preco' => '', 'estoque' => '', 'descricao' => '', 'imagem' => '', 'status' => 'ativo', 'categoria_id' => ''];

if ($id > 0) {
    $res = $conn->query("SELECT * FROM produtos WHERE id = $id");
    if ($res && $res->num_rows > 0) {
        $produto = $res->fetch_assoc();
    }
}

// Buscar categorias disponíveis
$categorias = $conn->query("SELECT * FROM categorias ORDER BY nome ASC");

$erro = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $preco = str_replace(',', '.', $_POST['preco'] ?? '0');
    $estoque = (int)($_POST['estoque'] ?? 0);
    $status = trim($_POST['status'] ?? 'ativo');
    $descricao = trim($_POST['descricao'] ?? '');
    $categoria_id = !empty($_POST['categoria_id']) ? (int)$_POST['categoria_id'] : null;

    $nome_imagem = $produto['imagem'];
    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION);
        $nome_imagem = uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['imagem']['tmp_name'], "../img/uploads/" . $nome_imagem);
    }

    if (empty($nome) || empty($preco)) {
        $erro = "O nome e o preço do produto são obrigatórios.";
    } else {
        if ($id > 0) {
            $stmt = $conn->prepare("UPDATE produtos SET nome = ?, preco = ?, estoque = ?, status = ?, descricao = ?, imagem = ?, categoria_id = ? WHERE id = ?");
            $stmt->bind_param("sdssssii", $nome, $preco, $estoque, $status, $descricao, $nome_imagem, $categoria_id, $id);
        } else {
            $stmt = $conn->prepare("INSERT INTO produtos (nome, preco, estoque, status, descricao, imagem, categoria_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sdssssi", $nome, $preco, $estoque, $status, $descricao, $nome_imagem, $categoria_id);
        }
        
        if ($stmt->execute()) {
            header("Location: produtos.php");
            exit;
        } else {
            $erro = "Erro ao salvar o produto.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $id > 0 ? 'Editar Produto' : 'Novo Produto' ?> - Admin</title>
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

    <div class="container my-5" style="max-width: 700px;">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="gold-text"><i class="fa-solid fa-box-archive me-2"></i><?= $id > 0 ? 'Editar Produto' : 'Cadastrar Novo Produto' ?></h3>
            <a href="produtos.php" class="btn btn-outline-warning btn-sm"><i class="fa-solid fa-arrow-left me-1"></i> Voltar</a>
        </div>

        <?php if (!empty($erro)): ?><div class="alert alert-danger"><?= $erro ?></div><?php endif; ?>

        <div class="card card-dark p-4">
            <form method="POST" enctype="multipart/form-data">
                <div class="mb-3">
                    <label class="form-label gold-text">Nome do Produto</label>
                    <input type="text" name="nome" class="form-control" value="<?= htmlspecialchars($produto['nome']) ?>" required>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label gold-text">Preço (R$)</label>
                        <input type="text" name="preco" class="form-control" value="<?= htmlspecialchars($produto['preco']) ?>" required placeholder="Ex: 49.90">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label gold-text">Quantidade em Estoque</label>
                        <input type="number" name="estoque" class="form-control" value="<?= htmlspecialchars($produto['estoque']) ?>" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label gold-text">Categoria</label>
                        <select name="categoria_id" class="form-select" required>
                            <option value="">Selecione a Categoria</option>
                            <?php if ($categorias && $categorias->num_rows > 0): ?>
                                <?php while($cat = $categorias->fetch_assoc()): ?>
                                    <option value="<?= $cat['id'] ?>" <?= (isset($produto['categoria_id']) && $produto['categoria_id'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['nome']) ?>
                                    </option>
                                <?php endwhile; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label gold-text">Status</label>
                        <select name="status" class="form-select">
                            <option value="ativo" <?= ($produto['status'] ?? 'ativo') === 'ativo' ? 'selected' : '' ?>>Ativo (Visível na loja)</option>
                            <option value="inativo" <?= ($produto['status'] ?? '') === 'inativo' ? 'selected' : '' ?>>Inativo (Oculto)</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label gold-text">Imagem do Produto</label>
                    <input type="file" name="imagem" class="form-control">
                </div>

                <div class="mb-4">
                    <label class="form-label gold-text">Descrição</label>
                    <textarea name="descricao" class="form-control" rows="4"><?= htmlspecialchars($produto['descricao'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn btn-gold w-100 py-2">Salvar Produto</button>
            </form>
        </div>
    </div>

</body>
</html>