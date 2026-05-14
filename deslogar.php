<?php

session_start();

//Verificação
/*if(!isset($_SESSION['user_id']))
        {
            $_SESSION = [];
            session_destroy();
            header("Location: index.php");
            exit;
        }*/

$_SESSION = [];

session_destroy();

header("Location: index.php");
exit;

?>