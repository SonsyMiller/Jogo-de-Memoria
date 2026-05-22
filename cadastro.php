<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise — Cadastro</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
    </header>

    <div class="auth-card">
        <h2>Cadastro</h2>

        <form action="cadastrar.php" method="post">
            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" placeholder="Seu nome">
            </div>
            <div class="form-group">
                <label for="email">E-mail</label>
                <input type="text" id="email" name="email" placeholder="seu@email.com">
            </div>
            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" id="senha" name="senha" placeholder="********">
            </div>

            <?php if(isset($_GET["existente"])): ?>
                <p class="msg-error">Este e-mail já está cadastrado.</p>
            <?php endif; ?>

            <button type="submit">Cadastrar</button>
        </form>

        <p class="footer-link">Já tem conta? <a href="login.php">Entrar</a></p>
    </div>
</body>
</html>