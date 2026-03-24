<?php
include("../config/db.php");
/*
if($_SERVER["REQUEST_METHOD"]=='POST'){
    echo $_POST["nom"]."<br>";
    echo $_POST["email"]."<br>";
    echo $_POST["tel"]."<br>";
    echo $_POST["nom_produit"]."<br>";
    echo $_POST["qte"]."<br>";
    echo $_POST["color"]."<br>";
    echo $_POST["prix"]."<br>";
}*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/include.css">
    <link rel="stylesheet" href="../style/index.css">
    
    <title>Resultat</title>
</head>
<body>
    <?php
    include("../includes/navBar.php")
    ?>
    <div class="contener">
        <?php
        if(($_SERVER["REQUEST_METHOD"]=='POST') && isset($_POST['valider'])){
            $idp= $_POST["nom_produit"];
            $prod= $conn->prepare("SELECT * FROM produit WHERE Id_prod= ?");
            $prod->execute([$idp]);
            $produit= $prod->fetch();
            $nom_produit= $produit["Nom_prod"];
            $pu= $produit["Prix"];
            $qte= $_POST["qte"];
            $tprix = ($pu * $qte);

            $nom_client= $_POST["nom"];
            $email= $_POST["email"];
            $tel= $_POST["tel"];
            $color= $_POST["color"];

            //INSERTION DANS LA BASE DE DONNEES
            $insert_com= $conn->prepare("INSERT INTO commande(Nomclient, Email, Tel, NomProduit, Qte, Couleur, Prix) VALUES(?,?,?,?,?,?,?)");
            if( $insert_com->execute([$nom_client,$email,$tel,$nom_produit,$qte,$color,$tprix])){
                echo "Nom du client: ".$nom_client."<br>";
                echo "Email: ".$email."<br>";
                echo "Téléphone: ".$tel."<br>";
                echo "Nom du produit: ".$nom_produit."<br>";
                echo "Quantité: ".$qte."<br>";
                echo "Couleur: ".$color."<br>";
                echo "Prix Untaire: ".$pu."<br>";
                echo "Tatal à payer: ".$tprix;
            }
            
        }
    ?>
    </div>
    <?php
    include("../includes/footer.php")
    ?>
</body>
</html>