<?php
session_start();
include("connexion.php");

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
<style>
    body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    margin:0;
    padding:0;
}

h1{
    text-align:center;
    margin-top:30px;
}

table{
    width:85%;
    margin:30px auto;
    border-collapse:collapse;
    background:white;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

th{
    background:#222;
    color:white;
    padding:15px;
}

td{
    padding:15px;
    text-align:center;
    border-bottom:1px solid #ddd;
}

tr:hover{
    background:#f9f9f9;
}

.btn-action{
    text-decoration:none;
    background:#222;
    color:white;
    padding:5px 10px;
    border-radius:4px;
    margin:0 5px;
}

.btn-action:hover{
    background:#444;
}

.btn-delete{
    text-decoration:none;
    background:#c1121f;
    color:white;
    padding:8px 12px;
    border-radius:5px;
}

.btn-delete:hover{
    background:#9b0d18;
}

h2{
    text-align:center;
    color:#c1121f;
}

.retour{
    display:block;
    width:220px;
    margin:25px auto;
    text-align:center;
    background:#222;
    color:white;
    text-decoration:none;
    padding:12px;
    border-radius:5px;
}

.retour:hover{
    background:#444;
}
</style>
</head>
<body>

<h1>Mon Panier</h1>

<table>
    <tr>
        <th>Produit</th>
        <th>Prix</th>
        <th>Quantité</th>
        <th>Sous Total</th>
        <th>Action</th>
    </tr>

<?php

if(isset($_SESSION['panier']) && !empty($_SESSION['panier']))
{
    foreach($_SESSION['panier'] as $id => $qte)
    {
        $req = $pdo->prepare("SELECT * FROM produits WHERE id=?");
        $req->execute([$id]);

        $p = $req->fetch(PDO::FETCH_ASSOC);

        if($p)
        {
            $sousTotal = $p['prix'] * $qte;
            $total += $sousTotal;
?>

<tr>

<td><?php echo $p['nom']; ?></td>

<td><?php echo $p['prix']; ?> DH</td>

<td>
    <a class="btn-action"
       href="diminuer.php?id=<?php echo $id; ?>">-</a>

    <?php echo $qte; ?>

    <a class="btn-action"
       href="augment.php?id=<?php echo $id; ?>">+</a>
</td>

<td><?php echo $sousTotal; ?> DH</td>

<td>
    <a class="btn-delete"
       href="supprimer_panier.php?id=<?php echo $id; ?>">
       Supprimer
    </a>
</td>

</tr>

<?php
        }
    }
}
?>

</table>

<h2>Total : <?php echo $total; ?> DH</h2>

<a href="index.php" class="retour">
    Continuer les achats
</a>

</body>
</html>