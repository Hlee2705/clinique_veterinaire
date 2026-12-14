<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiche de l'animal</title>
</head>

<body>

    <h1>Fiche de l'animal</h1>

    <div>
        <h2><?= e($animal['nom']) ?></h2>

        <p>
            <strong>Espèce :</strong>
            <?= e($animal['espece']) ?>
        </p>

        <p>
            <strong>Race :</strong>
            <?= e($animal['race']) ?>
        </p>

        <p>
            <strong>Date de naissance :</strong>
            <?= e($animal['dtn'] ?? 'Non renseignée') ?>
        </p>

        <p>
            <strong>Poids :</strong>
            <?= e($animal['poids']) ?> kg
        </p>
    </div>

    <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>

        <form
            method="POST"
            action="/animals/supprimer/<?= e($animal['id']) ?>"
            onsubmit="return confirm('Voulez-vous vraiment supprimer cet animal ?');">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(Csrf::generateToken()) ?>">

            <button type="submit">
                Supprimer cet animal
            </button>

        </form>

    <?php endif; ?>

    <a href="/animals">Retour à la liste</a>

</body>

</html>