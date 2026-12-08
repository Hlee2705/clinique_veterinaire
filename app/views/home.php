<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Clinique vétérinaire</title>
</head>

<body>

    <h1>Bienvenue dans la clinique vétérinaire</h1>

    <p>
        Bonjour,
        <?= htmlspecialchars($_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom']) ?> !
    </p>

    <p>
        Votre rôle :
        <?= htmlspecialchars($_SESSION['user']['role']) ?>
    </p>

</body>

</html>