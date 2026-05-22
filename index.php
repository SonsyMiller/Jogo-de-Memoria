<?php
    session_start();
    if(!isset($_SESSION["user_id"])): ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
        <p>Bem-vindo! Entre para salvar sua pontuação.</p>
        <div class="header-actions">
            <a href="login.php"><button class="outline">Entrar</button></a>
            <a href="cadastro.php"><button>Cadastrar</button></a>
        </div>
    </header>

    <div class="main-content">
        <div class="info">Tentativas: <strong id="tentativas">0</strong></div>
        <div class="tabuleiro" id="tabuleiro"></div>
        <button onclick="reiniciar()">Reiniciar</button>
    </div>

    <script src="script.js"></script>
</body>
</html>

<?php else:
    require_once "db.php";
    $id   = $_SESSION["user_id"];
    $stmt = $conn->prepare("SELECT id, nome, tipo, score FROM user WHERE Id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
        <p>
            Bem-vindo, <?= htmlspecialchars($user["nome"]) ?>!
            <?php if($user["tipo"] == "admin"): ?>
                <strong>(Admin)</strong>
            <?php endif; ?>
            — Pontos: <?= $user["score"] ?>
        </p>
        <div class="header-actions">
            <a href="ranking.php"><button class="outline">Ranking</button></a>
            <?php if($user["tipo"] == "admin"): ?>
                <a href="admir.php"><button>Dashboard</button></a>
            <?php endif; ?>
            <form action="deslogar.php" method="post">
                <button type="submit" class="outline">Sair</button>
            </form>
        </div>
    </header>

    <div class="main-content">
        <div class="info">Tentativas: <strong id="tentativas">0</strong></div>
        <div class="tabuleiro" id="tabuleiro"></div>
        <button onclick="reiniciar()">Reiniciar</button>
    </div>

    <script src="script.js"></script>
</body>
</html>
<?php endif; ?>