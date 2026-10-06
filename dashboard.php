<?php
session_start();
include("connexion.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}

$req = $pdo->query("SELECT * FROM produits");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background: #f4f6f8;
    margin: 0;
    padding: 20px;
    color: #333;
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

a {
    text-decoration: none;
    color: white;
    background: #007bff;
    padding: 8px 12px;
    border-radius: 5px;
    margin-bottom: 15px;
    display: inline-block;
}

a:hover {
    background: #0056b3;
}

/* Table style */
table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-top: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    border-radius: 8px;
    overflow: hidden;
}

th {
    background: #343a40;
    color: white;
    padding: 12px;
    text-align: left;
}

td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

tr:hover {
    background: #f1f1f1;
}

/* Buttons links */
td a {
    padding: 6px 10px;
    border-radius: 4px;
    margin-right: 5px;
    font-size: 14px;
}

/* Modifier */
td a[href*="modifier"] {
    background: #28a745;
}

/* Supprimer */
td a[href*="supprimer"] {
    background: #dc3545;
}

td a:hover {
    opacity: 0.85;
}
    </style>
</head>
<body>
        <h1>Dashboard Admin</h1>

<a href="ajouter.php">Ajouter Produit</a>

<table border="1">

<tr>
<th>ID</th>
<th>Nom</th>
<th>Prix</th>
<th>Actions</th>
</tr>

<?php while($p = $req->fetch()){ ?>

<tr>

<td><?php echo $p['id']; ?></td>
<td><?php echo $p['nom']; ?></td>
<td><?php echo $p['prix']; ?></td>

<td>

<a href="modifier.php?id=<?php echo $p['id']; ?>">Modifier</a>

<a href="supprimer.php?id=<?php echo $p['id']; ?>">Supprimer</a>

</td>

</tr>

<?php } ?>

</table>
</body>
</html>

