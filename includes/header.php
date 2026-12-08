<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$nome_completo = $_SESSION['cliente_nome'] ?? 'Cliente';
$partes_nome = explode(' ', trim($nome_completo));
$primeiro_nome = $partes_nome[0];

// Calcula a quantidade total de itens no carrinho da sessão
$cart_count = 0;
if (isset($_SESSION['carrinho']) && is_array($_SESSION['carrinho'])) {
    foreach ($_SESSION['carrinho'] as $qtd) {
        $cart_count += (int)$qtd;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Império Variedades FOS</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Seu CSS Personalizado -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background: #050505; color: #fff;">

    <!-- Topo / Cabeçalho Principal -->
    <header class="topo-site d-flex align-items-center justify-content-between px-4 py-2" style="background: #111; border-bottom: 1px solid #d4af37;">
        
        <!-- Logo -->
        <div class="logo-container">
            <a href="index.php">
                <img src="img/uploads/logo_imperio.png" alt="Império Variedades" style="max-height: 60px;">
            </a>
        </div>

        <!-- Barra de Pesquisa Compacta -->
        <div class="busca mx-3" style="max-width: 400px; width: 100%;">
            <form action="busca.php" method="GET" class="input-group">
                <input type="text" name="q" class="form-control form-control-sm bg-dark text-white border-secondary" placeholder="Buscar produtos...">
                <button type="submit" class="btn btn-warning btn-sm">🔍</button>
            </form>
        </div>

   <!-- Área de Ações (Cadastro / Entrar / Carrinho) -->
        <div class="acoes d-flex align-items-center gap-3">
            <?php if (isset($_SESSION['admin_id'])): ?>
                <!-- Se for Funcionário/Admin navegando na loja -->
                <span class="text-warning small fw-bold d-none d-md-inline">👑 <?= htmlspecialchars($_SESSION['admin_nome'] ?? 'Staff') ?></span>
                <a href="admin/dashboard.php" class="btn btn-warning btn-sm fw-bold">Painel Admin</a>
                <a href="logout.php" class="btn btn-danger btn-sm" title="Sair"><i class="fa-solid fa-right-from-bracket"></i> Sair</a>

            <?php elseif (isset($_SESSION['cliente_id'])): ?>
                <!-- Menu do Cliente Logado -->
                <div class="dropdown">
                    <button class="btn btn-dark border-warning text-warning dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        Olá, <?= htmlspecialchars($primeiro_nome) ?>!
                    </button>
                    <ul class="dropdown-menu dropdown-menu-dark bg-black border-warning">
                        <li><a class="dropdown-item text-white" href="editar_perfil.php">Dados Pessoais</a></li>
                        <li><a class="dropdown-item text-white" href="meus_pedidos.php">Meus Pedidos</a></li>
                        <li><hr class="dropdown-divider border-secondary"></li>
                        <li><a class="dropdown-item text-danger" href="logout.php">Sair</a></li>
                    </ul>
                </div>
            <?php else: ?>
                <!-- Botões Visitante -->
                <a href="cadastro.php" class="btn btn-warning btn-sm fw-bold px-3">Cadastro</a>
                <a href="login.php" class="btn btn-outline-warning btn-sm fw-bold px-3">Entrar</a>
            <?php endif; ?>

            <!-- Carrinho -->
            <a href="carrinho.php" class="btn btn-dark border-warning text-warning btn-sm position-relative">
                🛒 <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"><?= $cart_count ?></span>
            </a>
        </div>    

    </header>