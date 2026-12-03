<?php
session_start();

if (isset($_GET["id"])) {

    $id = $_GET["id"];

    if (isset($_SESSION["contatos"][$id])) {
        unset($_SESSION["contatos"][$id]);
    }
}


require_once "view_relatorio.php";
?>
