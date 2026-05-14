<?php

session_start();
require_once "db.php";

if(isset($_POST["tentativas"]) && isset($_SESSION["user_id"]))
{
    $tentativas = $_POST["tentativas"];
    $id = $_SESSION["user_id"];

    $stmt = $conn->prepare("UPDATE user SET score= score + ? WHERE Id=?");
    $stmt->bind_param("ii", $tentativas, $id);

    if($stmt->execute())
    {
        header("Location: index.php");
        exit;
    }
    else
    {
        header("Location: index.php?nosave");
        exit;
    }
}