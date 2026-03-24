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
        <form action="../logique/connexion.php" method="POST">
            <h1>Connectez-Vous</h1>
            <div class="form-control">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="Saisir votre adresse mail" required>
            </div>
            <div class="form-control">
                <label for="mdp">Mot de passe</label>
                <input type="password" name="mdp" id="mdp" placeholder="Saisir votre mot de passe" required>
            </div>
            <button type="submit" name="btn-connexion">Se connecter</button>
        </form>
        <div class="option">
            <p>Vous n'avez pas de compte ? <a href="./inscription.php">S'inscrire</a></p>
            <p><a href="../index.php">Retour</a></p>
        </div>
    </div>
</body>
</html>