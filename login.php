<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Império Variedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #050505; color: #fff; }
        .login-box { max-width: 500px; margin: 60px auto; }
        .card { background: #0d0d0d; border: 1px solid #d4af37; border-radius: 15px; }
        .logo { max-height: 120px; }
        .gold { color: #d4af37; }
        p { color: #d4af37; }
        label { color: #d4af37; font-weight: 600; }
        .form-control { background: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus { background: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
        .btn-login { background: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-login:hover { background: #f0c44c; }
        a { text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="login-box">
        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <img src="img/uploads/logo_imperio.png" class="logo mb-3" alt="Império Variedades">
                    <h2 class="gold">Império Variedades</h2>
                    <p class="gold">Acesse sua conta</p>
                </div>

                <?php if(isset($_SESSION['erro_login'])): ?>
                    <div class="alert alert-danger">
                        <?= $_SESSION['erro_login']; ?>
                    </div>
                    <?php unset($_SESSION['erro_login']); ?>
                <?php endif; ?>

                <form action="validar_login.php" method="POST">
                    <div class="mb-3">
                        <label>Email ou Celular</label>
                        <input type="text" name="login" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Senha</label>
                        <input type="password" name="senha" class="form-control" required>
                    </div>

                    <!-- Botão de Entrar -->
                    <button type="submit" class="btn btn-login w-100 py-2 mb-3">
                        <i class="fa-solid fa-lock"></i> Entrar
                    </button>

                    <!-- Link de Esqueceu a Senha -->
                    <div class="text-center">
                        <a href="esqueci_senha.php" class="text-warning small text-decoration-underline">
                            Esqueceu a senha?
                        </a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
</body>
</html>