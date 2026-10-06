<?php
session_start();
include("connexion.php");

if(!isset($_SESSION['admin'])){
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST['ajouter'])){

    $nom = $_POST['nom'];
    $prix = $_POST['prix'];
    $description = $_POST['description'];

    // image upload
    $imageName = $_FILES['image']['name'];
    $tmp = $_FILES['image']['tmp_name'];

    $folder = "images/";
    move_uploaded_file($tmp, $folder . $imageName);

    $sql = "INSERT INTO produits(nom, prix, description, image)
            VALUES(:nom, :prix, :description, :image)";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        "nom" => $nom,
        "prix" => $prix,
        "description" => $description,
        "image" => $imageName
    ]);

    $message = "Produit ajouté avec succès!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title></title>
    <style>
        body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: #f5f7fb;
    margin: 0;
    padding: 0;
    color: #333;
}

/* container */
.container {
    width: 500px;
    margin: 60px auto;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
}

/* title */
h1 {
    text-align: center;
    margin-bottom: 20px;
    font-size: 26px;
}

/* labels */
label {
    font-weight: 600;
    display: block;
    margin-top: 12px;
}

/* inputs */
input, textarea {
    width: 100%;
    padding: 10px 12px;
    margin-top: 6px;
    border: 1px solid #ddd;
    border-radius: 8px;
    outline: none;
    transition: 0.3s;
    font-size: 14px;
}

input:focus, textarea:focus {
    border-color: #4a90e2;
    box-shadow: 0 0 0 3px rgba(74,144,226,0.15);
}

/* textarea */
textarea {
    resize: none;
    height: 100px;
}

/* button */
button {
    width: 100%;
    margin-top: 18px;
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
    box-shadow: 0 8px 20px rgba(0,123,255,0.3);
}

/* success message */
.success {
    background: #e6ffed;
    color: #1a7f37;
    padding: 10px;
    border-radius: 8px;
    text-align: center;
    margin-bottom: 15px;
}

/* back link */
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #007bff;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}
    </style>
</head>

<body>

<h1>Ajouter Produit</h1>

<?php if($message) echo "<p style='color:green;'>$message</p>"; ?>

<form method="POST" enctype="multipart/form-data" class="container">

    <label>Nom:</label><br>
    <input type="text" name="nom" required><br><br>

    <label>Prix:</label><br>
    <input type="number" name="prix" required><br><br>

    <label>Description:</label><br>
    <textarea name="description" required></textarea><br><br>

    <label>Image:</label><br>
    <input type="file" name="image" required><br><br>

    <button type="submit" name="ajouter">Ajouter</button>

</form>

<br>
<a href="dashboard.php">Retour</a>

</body>
</html>