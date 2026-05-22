<?php

require_once "db.php";

$id = $_POST["id"];

$stmt = $conn->prepare("DELETE FROM user WHERE Id=?");
$stmt->bind_param("i", $id);
$stmt->execute();

header("Location: admir.php");
exit;

?>