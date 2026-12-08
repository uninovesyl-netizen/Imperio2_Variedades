<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Cadastro - Império Variedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #050505; color: #fff; }
        .cadastro-box { max-width: 700px; margin: 40px auto; }
        .card { background: #0d0d0d; border: 1px solid #d4af37; border-radius: 15px; }
        label { color: #d4af37 !important; font-weight: 600; }
        p { color: #d4af37; }
        hr { border-color: #d4af37; }
        .logo { max-height: 120px; }
        .form-control { background: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus { background: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
        .btn-cadastrar { background: #d4af37; color: #000; border: none; font-weight: bold; }
        .btn-cadastrar:hover { background: #f0c44c; }
        a { text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="cadastro-box">
        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="uploads/logo_imperio.png" class="logo mb-3" alt="Império Variedades">
                    <h3 class="gold">Império Variedades</h3>
                    <p class="gold">Crie sua conta e Aproveite!</p>
                </div>

                <?php if(isset($_SESSION['erro_cadastro'])): ?>
                    <div class="alert alert-danger"><?= $_SESSION['erro_cadastro']; ?></div>
                    <?php unset($_SESSION['erro_cadastro']); ?>
                <?php endif; ?>

                <form action="salvar_usuario.php" method="POST">
                    <div class="mb-3">
                        <label class="gold">Nome Completo</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="gold">CPF</label>
                            <input type="text" name="cpf" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="gold">Celular / WhatsApp</label>
                            <input type="text" name="celular" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="gold">E-mail</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <hr class="border-warning my-4">
                    <h5 class="gold mb-3">Endereço de Entrega</h5>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="gold">CEP</label>
                            <input type="text" name="cep" class="form-control" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="gold">Rua / Logradouro</label>
                            <input type="text" name="rua" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="gold">Número</label>
                            <input type="text" name="numero" class="form-control" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="gold">Bairro</label>
                            <input type="text" name="bairro" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="gold">Cidade</label>
                            <input type="text" name="cidade" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="gold">Complemento (caso tenha)</label>
                            <input type="text" name="complemento" class="form-control">
                        </div>
                    </div>

                    <div class="mb-4 mt-2">
                        <label class="gold">Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-cadastrar w-100 py-2">
                        <i class="fa-solid fa-user-plus"></i> Cadastrar
                    </button>
                </form>

                <hr>
                <div class="text-center">
                    <p class="gold">Já possui uma conta?</p>
                    <a href="login.php" class="btn btn-outline-warning">Entrar</a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>