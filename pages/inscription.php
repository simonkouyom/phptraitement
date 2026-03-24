<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style/connexion.css">
    <title>Page d'inscription</title>
</head>
<body>
    <div class="contener">
        <form action="../logique/inscription.php" method="POST">
            <h1>Inscrivez-Vous</h1>
            <div class="form-control">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Saisir votre nom" required>
            </div>
            <div class="form-control">
                <label for="prenom">Prénom</label>
                <input type="text" name="prenom" id="prenom" placeholder="Saisir votre prénom" required>
            </div>
            <div class="form-control">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Saisir votre adresse mail" required>
            </div>
            <div class="form-control">
                <label for="d_naiss">Date de naissance</label>
                <input type="date" name="d_naiss" id="d_naiss" required>
            </div>
            <div class="form-control">
                <label for="mdp">Mot de passe</label>
                <input type="password" name="mdp" id="mdp" placeholder="Saisir un mot de passe" required>
            </div>
            <button type="submit" name="btn-inscription">S'inscrire</button>
        </form>
        <div class="option">
            <p>Vous avez un compte ? <a href="./connexion.php">Se connecter</a></p>
            <p class="retour"><a href="../index.php">Retour</a></p>
        </div>
    </div>
</body>
</html>