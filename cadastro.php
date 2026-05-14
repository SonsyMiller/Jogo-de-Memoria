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
    <h2>Cadastro</h2>
    <div id="entrar">
        <form class="form" action="cadastrar.php" method="post">
            <label for="nome">Nome:</label>
            <input type="text" name="nome">

            <label for="email">Email</label>
            <input type="text" name="email">

            <label for="senha">Senha:</label>
            <input type="password" name="senha">

            <input type="submit" value="Cadastrar">

            <?php if(isset($_GET["existente"])): ?>
                <p>Esse email já se encontra cadastrado</p>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>