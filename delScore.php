<?php

require_once "db.php";

$id = $_POST["id"];

$stmt = $conn->prepare("UPDATE user SET score=0 WHERE Id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admir.php");
exit;

?>