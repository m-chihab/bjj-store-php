<?php
session_start();

$id = $_GET['id'];

if(isset($_SESSION['panier'][$id]))
{
    $_SESSION['panier'][$id]++;
}

header("Location: panier.php");
exit();
?>