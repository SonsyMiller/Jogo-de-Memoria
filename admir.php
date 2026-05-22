<?php
session_start();
require_once "db.php";

if(!isset($_SESSION['user_id'])) 
    { 
        header("Location: index.php"); 
        exit; 
    }

$id   = $_SESSION["user_id"];
$stmt = $conn->prepare("SELECT id, nome, tipo, score FROM user WHERE Id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

//htmlspecialchars($row["email"])

if($user["tipo"] != "admin") 
    { 
        header("Location: index.php"); 
        exit; 
    }

$users   = $conn->prepare("SELECT Id, nome, email, tipo, score FROM user");
$users->execute();
$uResult = $users->get_result();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Memerise — Dashboard</title>
</head>
<body>
    <header>
        <h1>Memerise</h1>
        <p>Bem-vindo, <?= $user["nome"] ?>! (Admin)</p>
        <div class="header-actions">
            <a href="index.php"><button class="outline">Jogar</button></a>
            <form action="deslogar.php" method="post">
                <button type="submit" class="outline">Sair</button>
            </form>
        </div>
    </header>

    <div class="dashboard">
        <h2>Usuários cadastrados</h2>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nome</th>
                    <th>E-mail</th>
                    <th>Pontos</th>
                    <th>Tipo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $uResult->fetch_assoc()): ?>
                <tr>
                    <td><?= $row["Id"] ?></td>
                    <td><?= $row["nome"] ?></td>
                    <td><?= $row["email"] ?></td>
                    <td><?= $row["score"] ?></td>
                    <td><?= $row["tipo"] ?></td>
                    <td>
                        <div class="actions">
                            <form action="delScore.php" method="post">
                                <input type="hidden" name="id" value="<?= $row["Id"] ?>">
                                <button type="submit" class="warn">Zerar pontos</button>
                            </form>
                            <form action="delUser.php" method="post">
                                <input type="hidden" name="id" value="<?= $row["Id"] ?>">
                                <button type="submit" class="danger">Apagar</button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>