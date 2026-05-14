<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
    </header>
    <hr>
    <h2>Login</h2>
    <div id="entrar">
        <form class="form" action="logar.php" method="post">
            <input type="text" name="email" placeholder="Email">

            <label for="senha">Senha:</label>
            <input type="password" name="senha" placeholder="Senha">

            <input type="submit" value="Logar">

            <?php if(isset($_GET["error"])): ?>
                <p>Erro ao logar</p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>