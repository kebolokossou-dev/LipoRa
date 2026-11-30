<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
    <link rel="stylesheet" href="formulaire.css">
    <link rel="shortcut icon" href="pp.png" type="image/x-icon">
</head>
<body>
    <form action="session.php" method="GET">
        <div class="formulaire">
            <label class="np">
                Nom: <input type="text" name="nom">
            </label>
            <label class="np">
                Prénom: <input type="text" name="prenom">
            </label>
            <label>
                <input type="checkbox" required> Je certifie avoir lu et accepter les conditions d'utilisations.
            </label>
            <div class="valider">
                <a href="session.php"><input type="button" value="Se Connecter"></a>
            </div>
        </div>
    </form>
</body>
</html>