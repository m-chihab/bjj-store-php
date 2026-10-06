<?php
session_start();

$id = $_GET['id'];

$key = array_search($id,$_SESSION['panier']);

if($key !== false){
    unset($_SESSION['panier'][$key]);
}

header("Location: panier.php");
?>