<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier mon profil</title>
</head>

<body>

    <h1>Modifier mon profil</h1>

    <form action="/profil/modifier" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(Csrf::generateToken()) ?>"
        >

        <div>
            <label for="nom">Nom :</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars($values['nom']) ?>"
                required
            >
            <span><?= htmlspecialchars($errors['nom']) ?></span>
        </div>

        <div>
            <label for="prenom">Prénom :</label>
            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= htmlspecialchars($values['prenom']) ?>"
                required
            >
            <span><?= htmlspecialchars($errors['prenom']) ?></span>
        </div>

        <div>
            <label for="email">Adresse e-mail :</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($values['email']) ?>"
                required
            >
            <span><?= htmlspecialchars($errors['email']) ?></span>
        </div>

        <div>
            <label for="adresse">Adresse physique :</label>
            <input
                type="text"
                id="adresse"
                name="adresse"
                value="<?= htmlspecialchars($values['adresse']) ?>"
            >
            <span><?= htmlspecialchars($errors['adresse']) ?></span>
        </div>

        <button type="submit">Enregistrer les modifications</button>

    </form>

    <a href="/profil">Annuler</a>

</body>

</html>