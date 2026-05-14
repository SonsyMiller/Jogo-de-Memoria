
<?php
    session_start();
    if(!isset($_SESSION["user_id"])): ?>
    <!DOCTYPE html>
    <html lang="pt-Br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>Memerise</title>
    </head>
    <body>
        <header>
            <h1>Memerise</h1>
            <p>Entre ou cadastre-se para salvar os seus pontos.</p>
            <a href="cadastro.php"><button class="submitBtt">Cadastrar</button></a>
            <a href="login.php"><button class="submitBtt">Logar</button></a>
        </header>
        <hr>
        <h3>Welcome to MEMERISE</h3>
        <div class="info">
            <span>Tentativas: </span>
            <span id="tentativas">0</span>
        </div>

        <div class="tabuleiro" id="tabuleiro"></div>
        <button onclick="reiniciar()">Reiniciar</button>

        <script src="script.js"></script>
    </body>
    </html>
<?php else: ?>
    <?php 
        require_once "db.php";

        $id = $_SESSION["user_id"];
        
        $stmt = $conn->prepare("SELECT id, nome, tipo, score FROM user WHERE Id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
    ?>

    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="stylesheet" href="style.css">
        <title>Memerise - inGame</title>
    </head>
    <body>
        <header>
            <h1>Memeriser: <?= $user["nome"]; ?> <?php if($user["tipo"] == "admin"): ?> admin <?php endif; ?> </h1>
                <p>Pontos: <?= $user["score"]; ?></p>
            <form  action="deslogar.php" method="post">
                <input type="submit" id="deslogar" value="Deslogar">
            </form>
            <hr>
        </header>

        <div class="info">
            <span>Tentativas: </span>
            <span id="tentativas">0</span>
        </div>

        <div class="tabuleiro" id="tabuleiro"></div>
        <button onclick="reiniciar()">Reiniciar</button>

        <script src="script.js"></script>
    </body>
    </html>
<?php endif; ?>