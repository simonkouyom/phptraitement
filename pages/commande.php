<?php
require('../config/db.php');
$prod= $conn->query("SELECT * FROM Produit");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/commande.css">
    <link rel="stylesheet" href="../style/include.css">
    <title>Commande</title>
</head>
<body>
    <?php
    include("../includes/navBar.php")
    ?>
    <div class="contener">
        <form action="../logique/analyse.php" method="POST" class="cmd">
            <h1>Commandes</h1>
            <div>
                <label for="nom">Nom du client</label>
                <input type="text" name="nom" id="nom">
            </div>
            <div>
                <label for="email">Email du client</label>
                <input type="email" name="email" id="email">
            </div>
            <div>
                <label for="tel">Tél</label>
                <input type="tel" name="tel" id="tel">
            </div>
            <div>
                <label for="nom_produit">Nom Produit</label>
                <select name="nom_produit" id="nom_produit">
                    <option value="">Choisie un produit</option>
                    <?php
                    while($produit= $prod->fetch()){?>
                        <option value="<?= $produit["Id_prod"] ?>"><?= $produit["Nom_prod"] ?></option>
                    <?php
                    }
                    ?>
                </select>
            </div>
            <div>
                <label for="qte">Quantité</label>
                <input type="number" name="qte" id="qte">
            </div>
            <div>
                <label for="color">Couleur</label>
                <select name="color" id="color">
                    <option value="">Choisie la couleur</option>
                    <option value="bleu">Bleu</option>
                    <option value="vert">vert</option>
                </select>
            </div>
            <div>
                <label for="prix">Prix</label>
                <input type="number" name="prix" id="prix" readonly>
            </div>
            <input type="submit" value="Commander" name="valider">
        </form>
    </div>
    <?php
    include("../includes/footer.php")
    ?>
</body>
</html>