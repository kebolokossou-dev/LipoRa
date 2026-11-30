<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session</title>
</head>
<body>
    <?php 
        if(isset($_GET["nom"])&&empty($_GET["nom"])){
            $nom=htmlspecialchars($_GET["nom"]);
            echo "Bonjour" . $nom;
        }
        else{
            echo "Bonjour";
        }
    ?>
</body>
</html>