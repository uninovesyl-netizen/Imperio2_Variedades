<?php

session_start();

include("config/conexao.php");

// Detecta celular para exibir 10 fileiras de 3 produtos (30 por página); no desktop usa 48 (6x8)
$eh_celular = isset($_SERVER['HTTP_USER_AGENT']) && preg_match(
    '/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i',
    $_SERVER['HTTP_USER_AGENT']
);
$itens_por_pagina = $eh_celular ? 30 : 48;

$pagina_atual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
if ($pagina_atual < 1) {
    $pagina_atual = 1;
}
$offset = ($pagina_atual - 1) * $itens_por_pagina;

// Contar o total de produtos ativos para calcular as páginas
$sql_total = "SELECT COUNT(*) AS total FROM produtos WHERE status = 'ativo'";
$res_total = $conn->query($sql_total);
$total_produtos = 0;
if ($res_total && ($linha_total = $res_total->fetch_assoc())) {
    $total_produtos = (int)$linha_total['total'];
}
$total_paginas = ($total_produtos > 0) ? (int)ceil($total_produtos / $itens_por_pagina) : 1;
if ($pagina_atual > $total_paginas) {
    $pagina_atual = $total_paginas;
    $offset = ($pagina_atual - 1) * $itens_por_pagina;
}

// Buscar produtos com limite e deslocamento (offset) seguros como inteiros
$limite_sql = (int)$itens_por_pagina;
$offset_sql = (int)$offset;
$sql = "
SELECT *
FROM produtos
WHERE status = 'ativo'
ORDER BY id DESC
LIMIT {$limite_sql} OFFSET {$offset_sql}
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
<section class="container-fluid my-5 px-2 px-md-4">
    <h2 class="gold mb-4 text-center">
        Produtos em Destaque
    </h2>

    <div class="row g-2 g-md-4">

        <?php if ($produtos && $produtos->num_rows > 0): ?>
            <?php while ($produto = $produtos->fetch_assoc()): ?>

                <?php
                $imagem = "img/uploads/logo_imperio.png";

                if (!empty($produto['imagem'])) {
                    $arquivo = preg_replace('#^(?:\./|/)?(?:img/)?uploads/#i', '', trim($produto['imagem']));
                    if (preg_match('#^https?://#i', $arquivo)) {
                        $imagem = $arquivo;
                    } elseif ($arquivo !== '' && file_exists("img/uploads/" . $arquivo)) {
                        $imagem = "img/uploads/" . rawurlencode($arquivo);
                    }
                }
                ?>

                <!-- col-4 = 3 por linha no celular | col-md-4 = 3 no tablet | col-lg-2 = 6 no desktop -->
                <div class="col-4 col-md-4 col-lg-2 mb-3 mb-md-4">

                    <div class="produto-card text-center p-1 p-md-2 border rounded h-100 d-flex flex-column justify-content-between">

                        <div>
                            <img
                                src="<?= htmlspecialchars($imagem) ?>"
                                alt="<?= htmlspecialchars($produto['nome'] ?? '') ?>"
                                class="img-fluid mb-1 mb-md-2 w-100"
                                style="height: 110px; object-fit: cover;">

                            <h5 class="mt-1 text-white" style="font-size: 0.78rem; line-height: 1.15;">
                                <?= htmlspecialchars($produto['nome'] ?? '') ?>
                            </h5>
                        </div>

                        <div>
                            <div class="preco text-warning fw-bold mb-1 mb-md-2" style="font-size: 0.8rem;">
                                R$ <?= number_format((float)($produto['preco'] ?? 0), 2, ',', '.') ?>
                            </div>

                            <a
                                href="produto.php?id=<?= (int)($produto['id'] ?? 0) ?>"
                                class="btn btn-warning btn-sm w-100 fw-bold"
                                style="font-size: 0.72rem; padding: 4px 6px;">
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
            <ul class="pagination justify-content-center flex-wrap">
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
