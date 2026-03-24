<?php
include("../config/db.php");
if(($_SERVER["REQUEST_METHOD"]=="POST") && (isset($_POST["btn-inscription"]))){
    $nom= htmlspecialchars($_POST["nom"]);
    $prenom= htmlspecialchars($_POST["prenom"]);
    $email= htmlspecialchars($_POST["email"]);
    $d_naiss= htmlspecialchars($_POST["d_naiss"]);
    $mdp= htmlspecialchars($_POST["mdp"]);

    if(isset($nom,$prenom,$email,$d_naiss,$mdp)){
        $recherche= $conn->prepare("SELECT * FROM users WHERE Email= ?");
        $recherche->execute([$email]);
        if($recherche->rowCount() ==0){
            $mdphash= password_hash($mdp, PASSWORD_DEFAULT);
            $insert_user= $conn->prepare("INSERT INTO users(Nom, Prenom, Email, D_naiss, Mdp) VALUES(?, ?, ?, ?, ?)");
            if($insert_user->execute([$nom, $prenom, $email, $d_naiss, $mdphash])){?>
                <h1>Votre compte a été créé avec succès vous pouvez vous connectez</h1>
                <a href="../pages/connexion.php">Se connecter</a>

            <?php

            }
        }else{?>
                <h1>Vous avez déjà un compte </h1>
                <a href="../pages/connexion.php">Se connecter</a>

            <?php

            
        }
    }
}

?>