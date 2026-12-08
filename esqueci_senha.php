<?php
session_start();
include("config/conexao.php");

$mensagem = "";
$erro = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $erro = "Por favor, informe o seu e-mail.";
    } else {
        // Verifica se o e-mail existe na base de dados (tabela clientes)
        $stmt = $conn->prepare("SELECT id, nome_completo FROM clientes WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows === 1) {
            $cliente = $res->fetch_assoc();
            // Como estamos em ambiente local (localhost) sem servidor de email configurado (SMTP),
            // simulamos o envio ou permitimos redefinir diretamente.
            $_SESSION['recupera_cliente_id'] = $cliente['id'];
            header("Location: redefinir_senha.php");
            exit;
        } else {
            $erro = "E-mail não encontrado na nossa base de dados.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Senha - Império Variedades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        body { background: #050505; color: #fff; }
        .box { max-width: 500px; margin: 60px auto; }
        .card { background: #0d0d0d; border: 1px solid #d4af37; border-radius: 15px; }
        .logo { max-height: 100px; }
        .gold { color: #d4af37; }
        label { color: #d4af37; font-weight: 600; }
        .form-control { background: #111; border: 1px solid #333; color: #fff; }
        .form-control:focus { background: #111; color: #fff; border-color: #d4af37; box-shadow: none; }
        .btn-gold { background: #d4af37; color: #000; font-weight: bold; border: none; }
        .btn-gold:hover { background: #f0c44c; }
        a { text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <div class="box">
        <div class="card">
            <div class="card-body p-4">
                <div class="text-center mb-4">
                    <h3 class="gold mb-2">Recuperar Senha</h3>
                    <p class="text-muted small">Insira o seu e-mail cadastrado para redefinir a senha</p>
                </div>

                <?php if (!empty($erro)): ?>
                    <div class="alert alert-danger"><?= $erro; ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>E-mail Cadastrado</label>
                        <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
                    </div>

                    <button type="submit" class="btn btn-gold w-100 py-2 mb-3">
                        Avançar
                    </button>

                    <div class="text-center">
                        <a href="login.php" class="text-warning small text-decoration-underline">Voltar para o Login</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>