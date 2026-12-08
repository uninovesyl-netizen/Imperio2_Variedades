<?php

session_start();
require_once("config/conexao.php");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT *
    FROM produtos
    WHERE id = ?
    LIMIT 1
");

$stmt->bind_param("i", $id);
$stmt->execute();

$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("Produto não encontrado.");
}

$produto = $resultado->fetch_assoc();

$imagem = "assets/img/sem-foto.png";

if (!empty($produto['imagem'])) {

    $arquivo = "img/uploads/" . $produto['imagem'];

    if (file_exists($arquivo)) {
        $imagem = $arquivo;
    }
}

include("includes/header.php");
?>

<div class="container py-5">


<div class="row">

    <div class="col-lg-5 mb-4">

        <img
            src="<?= $imagem ?>"
            class="img-fluid rounded shadow"
            alt="<?= htmlspecialchars($produto['nome']) ?>">

    </div>

    <div class="col-lg-7">

        <h1>
            <?= htmlspecialchars($produto['nome']) ?>
        </h1>

        <h2 class="gold mb-3">
            R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
        </h2>

        <hr>

        <p>
            <?= nl2br(htmlspecialchars($produto['descricao'])) ?>
        </p>

        <?php if (isset($produto['estoque'])) : ?>

            <div class="mb-3">
                <strong>Estoque:</strong>
                <?= $produto['estoque'] ?>
            </div>

        <?php endif; ?>

        <form action="adicionar_carrinho.php" method="POST">

            <input
                type="hidden"
                name="id"
                value="<?= $produto['id'] ?>">

            <div class="mb-3">

                <label class="form-label">
                    Quantidade
                </label>

                <input
                    type="number"
                    name="quantidade"
                    value="1"
                    min="1"
                    max="<?= !empty($produto['estoque']) ? $produto['estoque'] : 999 ?>"
                    class="form-control"
                    style="width:140px;">

            </div>

            <button
                type="submit"
                class="btn btn-success btn-lg">

                <i class="fa fa-cart-shopping"></i>
                Adicionar ao Carrinho

            </button>

            <a
                href="index.php"
                class="btn btn-outline-warning btn-lg">

                Continuar Comprando

            </a>

        </form>

    </div>

</div>


</div>

<?php include("includes/footer.php"); ?>
