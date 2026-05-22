<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise — Login</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
    </header>

    <div class="auth-card">
        <h2>Login</h2>

        <form action="logar.php" method="post">
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="text" id="email" name="email" placeholder="seu@email.com">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="********">
            </div>

            <?php if(isset($_GET["error"])): ?>
                <p class="msg-error">E-mail ou senha incorretos.</p>
            <?php endif; ?>

            <button type="submit">Entrar</button>
        </form>

        <p class="footer-link">Não tem conta? <a href="cadastro.php">Cadastre-se</a></p>
    </div>
</body>
</html>