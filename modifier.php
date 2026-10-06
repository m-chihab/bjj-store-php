<?php
session_start();
include("connexion.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
$stmt->execute([$id]);
$produit = $stmt->fetch();

if(isset($_POST['modifier'])){

    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];

    if(!empty($_FILES['image']['name'])){
        $imageName = $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "images/" . $imageName);

        $sql = "UPDATE produits 
                SET nom=?, prix=?, description=?, image=? 
                WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prix, $description, $imageName, $id]);

    } else {
        $sql = "UPDATE produits 
                SET nom=?, prix=?, description=? 
                WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $prix, $description, $id]);
    }

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier Produit</title>
    <style>
        body {
    font-family: "Segoe UI", sans-serif;
    background: #f4f6fb;
    margin: 0;
    padding: 0;
}

.container {
    width: 500px;
    margin: 50px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
}

h1 {
    text-align: center;
    margin-bottom: 20px;
}

label {
    display: block;
    margin-top: 12px;
    font-weight: 600;
}

input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
}

textarea {
    height: 100px;
    resize: none;
}

button {
    width: 100%;
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #4a90e2, #007bff);
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    transform: translateY(-2px);
}

/* links (modifier / supprimer) */
a {
    text-decoration: none;
}

/* modifier button */
a[href*="modifier"] {
    background: #28a745;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
}

/* supprimer button */
a[href*="supprimer"] {
    background: #dc3545;
    color: white;
    padding: 6px 10px;
    border-radius: 5px;
}

a[href*="modifier"]:hover,
a[href*="supprimer"]:hover {
    opacity: 0.85;
}

/* dashboard table */
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #222;
    color: white;
    padding: 12px;
}

td {
    padding: 12px;
    border-bottom: 1px solid #eee;
}

tr:hover {
    background: #f1f1f1;
}
    </style>
</head>

<body>

<div class="container">

<h1>Modifier Produit</h1>

<form method="POST" enctype="multipart/form-data">

    <label>Nom</label>
    <input type="text" name="nom" value="<?= $produit['nom'] ?>" required>

    <label>Prix</label>
    <input type="number" name="prix" value="<?= $produit['prix'] ?>" required>

    <label>Description</label>
    <textarea name="description"><?= $produit['description'] ?></textarea>

    <label>Image actuelle</label><br>
    <img src="images/<?= $produit['image'] ?>" width="100"><br><br>

    <label>Changer image</label>
    <input type="file" name="image">

    <button type="submit" name="modifier">Modifier</button>

</form>

<a href="dashboard.php">Retour</a>

</div>

</body>
</html>