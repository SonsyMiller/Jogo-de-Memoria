<?php

$conn = new mysqli("localhost", "root", "", "memorygame");

if($conn->connect_error){
    die("Erro: ". $conn->connect_error);
}

?>