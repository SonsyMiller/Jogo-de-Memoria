<?php

require 'db.php';

$user = $_POST["nome"];
$email = $_POST["email"];
$senha = $_POST["senha"];

$stmt = $conn->prepare("SELECT * FROM user WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();
$userVer = $result->fetch_assoc();

if($userVer)
    {
        header("Location: cadastro.php?existente=1");
        exit;
    }
else
    {
        $stmt = $conn->prepare("INSERT INTO user (nome,email,senha) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $user, $email, $senha);
        $stmt->execute();

        header("Location: login.php");
        exit;
    }

?>