<?php
session_start();

$id = $_GET['id'];

if($_SESSION['panier'][$id] > 1)
{
    $_SESSION['panier'][$id]--;
}
else
{
    unset($_SESSION['panier'][$id]);
}

header("Location: panier.php");
exit();
?>