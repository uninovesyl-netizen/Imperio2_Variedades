<?php
session_start();
include("../config/conexao.php");

// Proteção: apenas administradores/funcionários logados têm acesso
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit;
}

// Estatísticas Rápidas
$total_produtos = 0;
$res_p = $conn->query("SELECT COUNT(*) as total FROM produtos");
if ($res_p) { $total_produtos = $res_p->fetch_assoc()['total']; }

$total_pedidos = 0;
$res_ped = $conn->query("SELECT COUNT(*) as total FROM pedidos");
if ($res_ped) { $total_pedidos = $res_ped->fetch_assoc()['total']; }

$produtos_baixo_estoque = 0;
$res_est = $conn->query("SELECT COUNT(*) as total FROM produtos WHERE estoque <= 5");
if ($res_est) { $produtos_baixo_estoque = $res_est->fetch_assoc()['total']; }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Império Variedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background-color: #050505; color: #fff; }
        .navbar-admin { background-color: #111; border-bottom: 1px solid #d4af37; }
        .card-dash { background-color: #0d0d0d; border: 1px solid #d4af37; border-radius: 12px; transition: transform 0.2s; }
        .card-dash:hover { transform: translateY(-3px); }
        .gold-text { color: #d4af37; }
        .btn-gold { background-color: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background-color: #f0c44c; }
    </style>
</head>
<body>

    <!-- Menu Superior Administrativo -->
    <nav class="navbar navbar-expand-lg navbar-admin px-4 py-3">
        <div class="container-fluid">
            <a class="navbar-brand gold-text fw-bold fs-4" href="dashboard.php">
                👑 Admin - Império Variedades
            </a>

<div class="d-flex align-items-center gap-3">
                <span class="text-secondary small">Olá, <strong><?= htmlspecialchars($_SESSION['admin_nome'] ?? 'Admin') ?></strong></span>
                
                <!-- Botão Meu Perfil (Visível para qualquer funcionário logado) -->
                <a href="perfil.php" class="btn btn-outline-light btn-sm fw-bold px-3">
                    <i class="fa-solid fa-user me-1"></i> Meu Perfil
                </a>

                <!-- Botão Voltar para a Loja -->
                <a href="../index.php" class="btn btn-outline-warning btn-sm fw-bold px-3">
                    <i class="fa-solid fa-store me-1"></i> Voltar à Loja
                </a>

                <!-- Sair do Admin -->
                <a href="../logout.php" class="btn btn-danger btn-sm fw-bold">
                    <i class="fa-solid fa-right-from-bracket"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h3 class="gold-text mb-4"><i class="fa-solid fa-gauge me-2"></i>Painel de Controle</h3>

        <!-- Cards de Métricas -->
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="card card-dash p-3 text-center">
                    <h5 class="text-secondary">Total de Produtos</h5>
                    <h2 class="gold-text mb-0"><?= $total_produtos ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-dash p-3 text-center">
                    <h5 class="text-secondary">Pedidos Realizados</h5>
                    <h2 class="gold-text mb-0"><?= $total_pedidos ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-dash p-3 text-center">
                    <h5 class="text-secondary">Alerta de Estoque Baixo</h5>
                    <h2 class="text-danger mb-0"><?= $produtos_baixo_estoque ?></h2>
                </div>
            </div>
        </div>

        <!-- Módulos de Gestão -->
        <h4 class="gold-text mb-3">Gerenciamento</h4>
        <div class="row g-4">
            
            <!-- Produtos e Estoque -->
            <div class="col-md-4">
                <div class="card card-dash p-4 text-center">
                    <i class="fa-solid fa-boxes-stacked fa-3x gold-text mb-3"></i>
                    <h5 class="gold-text">Produtos & Estoque</h5>
                    <p class="text-secondary small">Cadastre novos produtos, ajuste preços e controle o estoque disponível.</p>
                    <a href="produtos.php" class="btn btn-gold w-100 mt-2">Gerenciar Produtos</a>
                </div>
            </div>

            <!-- Pedidos dos Clientes -->
            <div class="col-md-4">
                <div class="card card-dash p-4 text-center">
                    <i class="fa-solid fa-cart-shopping fa-3x gold-text mb-3"></i>
                    <h5 class="gold-text">Pedidos dos Clientes</h5>
                    <p class="text-secondary small">Acompanhe compras, altere status de entrega e verifique pagamentos.</p>
                    <a href="pedidos.php" class="btn btn-gold w-100 mt-2">Ver Pedidos</a>
                </div>
            </div>

     <!-- Funcionários & Equipe -->
            <div class="col-md-4">
                <div class="card card-dash p-4 text-center">
                    <i class="fa-solid fa-users-gear fa-3x gold-text mb-3"></i>
                    <h5 class="gold-text">Funcionários & Equipe</h5>
                    <p class="text-secondary small">Gerencie usuários do sistema, cadastre funcionários e permissões.</p>
                    <a href="funcionarios.php" class="btn btn-gold w-100 mt-2">Gerenciar Equipe</a>
                </div>
            </div>

        </div>
    </div>

</body>
</html>