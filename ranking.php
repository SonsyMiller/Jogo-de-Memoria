<?php
session_start();
require_once "db.php";

$stmt = $conn->prepare("SELECT nome, score FROM user ORDER BY score DESC LIMIT 10");
$stmt->execute();
$ranking = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise — Ranking</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
        <?php if(isset($_SESSION["user_id"])): ?>
            <p>Bem-vindo de volta!</p>
        <?php else: ?>
            <p>Veja quem está no topo!</p>
        <?php endif; ?>
        <div class="header-actions">
            <a href="index.php"><button class="outline">Jogar</button></a>
        </div>
    </header>

    <div class="ranking-wrapper">
        <h2>Top 10 Jogadores</h2>

        <table>
            <thead>
                <tr>
                    <th>Posição</th>
                    <th>Jogador</th>
                    <th>Pontos</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $posicao = 1;
                while($row = $ranking->fetch_assoc()):
                    $medalha = match($posicao) {
                        1 => "🥇",
                        2 => "🥈",
                        3 => "🥉",
                        default => $posicao
                    };
                ?>
                <tr class="<?= $posicao <= 3 ? 'top-' . $posicao : '' ?>">
                    <td><?= $medalha ?></td>
                    <td><?= $row["nome"] ?></td>
                    <td><?= $row["score"] ?> pts</td>
                </tr>
                <?php $posicao++; endwhile; ?>
            </tbody>
        </table>

        <?php if(isset($_SESSION["user_id"])): ?>
            <?php
            $id   = $_SESSION["user_id"];
            $me   = $conn->prepare("SELECT nome, score, (SELECT COUNT(*)+1 FROM user u2 WHERE u2.score > u1.score) AS posicao FROM user u1 WHERE Id=?");
            $me->bind_param("i", $id);
            $me->execute();
            $meu  = $me->get_result()->fetch_assoc();
            ?>
            <div class="minha-posicao">
                Sua posição: <strong>#<?= $meu["posicao"] ?></strong>
                — <?= htmlspecialchars($meu["nome"]) ?>
                com <strong><?= $meu["score"] ?> pts</strong>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>