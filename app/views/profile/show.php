<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon profil</title>
</head>

<body>

    <h1>Mon profil</h1>

    <section>
        <h2>Informations personnelles</h2>

        <p>
            <strong>Nom :</strong>
            <?= htmlspecialchars($user['nom']) ?>
        </p>

        <p>
            <strong>Prénom :</strong>
            <?= htmlspecialchars($user['prenom']) ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?= htmlspecialchars($user['email']) ?>
        </p>

        <p>
            <strong>Adresse :</strong>
            <?= htmlspecialchars($user['adresse'] ?? 'Non renseignée') ?>
        </p>

        <p>
            <strong>Rôle :</strong>
            <?= htmlspecialchars($user['role']) ?>
        </p>

    </section>

    <a href="/">Retour à l'accueil</a>

</body>

</html>