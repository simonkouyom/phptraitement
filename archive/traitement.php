<?php
$host ="localhost";
$hostname= "simon";
$user = "root";
$mdp = "";
try{
    $conn= new PDO("mysql:host=$host;dbname=$hostname",$user,$mdp);
} catch (PDOException $e){
    die("Erreur de connection:" . $e->getMessage());
}

if(isset($_POST["btn"])){
    $nom = trim(htmlspecialchars($_POST["nom"]));
    $prenom = htmlspecialchars($_POST["prenom"]);
    $email = htmlspecialchars($_POST["email"]);
    $age = htmlspecialchars($_POST["age"]);
    if(isset($nom, $prenom, $email, $age)){
        echo "$nom $prenom vous avez $age ans <br>";
        $isert = $conn->prepare("INSERT INTO etudiant(Nom,Prenom, Email, Age) VALUES(?, ?, ?, ?)");
        if($isert->execute([$nom, $prenom, $email, $age])){
            echo "Etudiant enrégistrer! ";
        }
    }else{
        echo "Tous les champs doivent être remplis ! ";
    }
}else{
    header("location: ./formulaire.html");
}
?>