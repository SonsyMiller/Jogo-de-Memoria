<?php

require 'db.php';

$email = $_POST["email"];
$senha = $_POST["senha"];

$stmt = $conn->prepare("SELECT * FROM user WHERE email=?");
$stmt->bind_param("s",$email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if($user && $senha == $user["senha"])
    {
        session_start();
        $_SESSION["user_id"] = $user["Id"];
        $_SESSION["user_tipo"] = $user["tipo"];

        header("Location: index.php");
        exit;
    }
else
    {
        header("Location: login.php?error");
        exit;
    }

?>