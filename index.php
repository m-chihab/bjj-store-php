<?php
include("connexion.php");

$req = $pdo->query("SELECT * FROM produits");
$produits = $req->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MMA Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <nav class="navbar">
        <h2><i>ATHLETE ZONE</i></h2>

        <div class="menu">
            <a href="index.php">Accueil</a>
            <a href="panier.php"> Panier</a>
            <a href="admin.php">Admin Login</a>
        </div>
    </nav>

    <div class="container">

        <?php foreach($produits as $p){ ?>

            <div class="card">

                <img
                    src="photos/<?php echo $p['image']; ?>"alt="">

                <h3><?php echo $p['nom']; ?></h3>

                <p class="prix">
                    <?php echo $p['prix']; ?> DH
                </p>

                <a
                    class="btn"
                    href="ajouter_panier.php?id=<?php echo $p['id']; ?>"
                >
                    Ajouter au panier
                </a>
                 <br><br>

                <a class="btn"
                    href="detail.php?id=<?php echo $p['id']; ?>">
                    More Information
                </a>



            </div>

        <?php } ?>

    </div>

</body>
</html>