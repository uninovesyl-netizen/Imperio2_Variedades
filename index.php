<?php

session_start();

include("config/conexao.php");

// Configuração da Paginação (6 colunas * 8 filas = 48 produtos por página)
$itens_por_pagina = 48;
$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_atual < 1) {
    $pagina_atual = 1;
}
$offset = ($pagina_atual - 1) * $itens_por_pagina;

// Contar o total de produtos ativos para calcular as páginas
$sql_total = "SELECT COUNT(*) as total FROM produtos WHERE status = 'ativo'";
$total_resultado = $conn->query($sql_total)->fetch_assoc();
$total_produtos = $total_resultado['total'];
$total_paginas = ceil($total_produtos / $itens_por_pagina);

// Buscar produtos com limite e deslocamento (offset)
$sql = "
SELECT *
FROM produtos
WHERE status = 'ativo'
ORDER BY id DESC
LIMIT $itens_por_pagina OFFSET $offset
";

$produtos = $conn->query($sql);

include("includes/header.php");

?>

<!-- Seção do Banner Principal (Logo na Esquerda / Texto na Direita) -->
<section class="hero">
    <div class="banner-container">

        <!-- TEXTOS (Fica no lado direito) -->
        <div class="text-box">
            <h2>Os melhores produtos com entrega rápida</h2>
            <p><strong>💰 5% de desconto no Pix à Vista!</strong></p>
            <p>✔ Até 5x sem juros no cartão</p>
            <p>✔ Ou até 10x com juros da operadora</p>
        </div>

        <!-- LOGO (Fica no lado esquerdo) -->
        <div class="logo-box">
            <img
                src="img/uploads/logo_imperio.png"
                class="banner-logo"
                alt="Império Variedades">
        </div>

    </div>
</section>

<!-- Seção de Produtos em Destaque -->
<section class="container-fluid my-5 px-4">
    <h2 class="gold mb-4 text-center">
        Produtos em Destaque
    </h2>

    <div class="row">

        <?php if ($produtos && $produtos->num_rows > 0): ?>
            <?php while($produto = $produtos->fetch_assoc()) : ?>

                <?php
                $imagem = "img/uploads/6aea6d6a53f5e.png";

                if (!empty($produto['imagem']) && file_exists("img/uploads/" . $produto['imagem'])) {
    $imagem = "img/uploads/" . $produto['imagem'];
}
                ?>

                <!-- col-lg-2 garante 6 itens por linha em telas grandes (12 / 6 = 2) -->
                <div class="col-lg-2 col-md-4 col-sm-6 mb-4">

                    <div class="produto-card text-center p-2 border rounded h-100 d-flex flex-column justify-content-between">

                        <div>
                            <img
                                src="<?= $imagem ?>"
                                alt="<?= htmlspecialchars($produto['nome']) ?>"
                                class="img-fluid mb-2" style="max-height: 180px; object-fit: cover;">

                            <h5 class="mt-2 text-white" style="font-size: 1rem;">
                                <?= htmlspecialchars($produto['nome']) ?>
                            </h5>
                        </div>

                        <div>
                            <div class="preco text-warning fw-bold mb-2">
                                R$ <?= number_format($produto['preco'], 2, ',', '.') ?>
                            </div>

                            <a
                                href="produto.php?id=<?= (int)$produto['id'] ?>"
                                class="btn btn-warning btn-sm w-100 fw-bold">
                                COMPRAR
                            </a>
                        </div>

                    </div>

                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center text-white">
                <p>Nenhum produto cadastrado no momento.</p>
            </div>
        <?php endif; ?>

    </div>

    <!-- Paginação (1, 2, 3...) -->
    <?php if ($total_paginas > 1): ?>
        <nav aria-label="Navegação de páginas" class="my-4">
            <ul class="pagination justify-content-center">
                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <li class="page-item <?= ($i == $pagina_atual) ? 'active' : '' ?>">
                        <a class="page-link bg-dark text-warning border-warning" href="?pagina=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

</section>

<?php include("includes/footer.php"); ?>
