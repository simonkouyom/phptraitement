<?php
include("../config/db.php");

if((isset($_POST["btn-connexion"]) && ($_SERVER["REQUEST_METHOD"]=="POST"))){
    $email= htmlspecialchars($_POST["email"]);
    $mdp= htmlspecialchars($_POST["mdp"]);
    if(isset($email, $mdp)){
        $req_user= $conn->prepare("SELECT * FROM users WHERE Email= ?");
        $req_user->execute([$email]);

        if($req_user->rowCount() ==1){
            $user= $req_user->fetch();
            $mdpreq= $user["Mdp"];
            if(password_verify($mdp,$mdpreq)){?>
                <h1>Bienvenue <?= $user["Nom"]." ".$user["Prenom"] ?></h1>
                <h2>Votre adresse mail est <?= $user["Email"] ?></h2>
                <h2>Vous êtes né le <?= $user["D_naiss"] ?></h2>
            <?php
            }else{
                echo "mot de passe incorrecte";
            }
        }else{?>
            <h1>Compte non trouver !</h1>
        <?php
        }
    }
}

?>