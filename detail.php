<?php
include("connexion.php");

$id = $_GET['id'];

$req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
$req->execute([$id]);
//info data base//
$produit = $req->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>

<h1><?php echo $produit['nom']; ?></h1>

<img width="300" src="images/<?php echo $produit['image']; ?>">

<p><?php echo $produit['description']; ?></p>

<h2><?php echo $produit['prix']; ?> DH</h2>

<a href="ajouter_panier.php?id=<?php echo $produit['id']; ?>">
Ajouter au panier
</a>

</body>
</html>