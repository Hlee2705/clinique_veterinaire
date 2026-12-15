<?php

// Fonction pour sécuriser les données affichées.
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
    <title>Fiche client</title>
</head>

<body>

    <h1>Fiche du client</h1>

    <?php if (!empty($erreur)): ?>
        <p style="color: red;">
            <?= e($erreur) ?>
        </p>
    <?php endif; ?>

    <h2>Informations personnelles</h2>

    <p>
        <strong>Nom :</strong>
        <?= e($client['nom']) ?>
    </p>

    <p>
        <strong>Prénom :</strong>
        <?= e($client['prenom']) ?>
    </p>

    <p>
        <strong>Adresse e-mail :</strong>
        <?= e($client['email']) ?>
    </p>

    <p>
        <strong>Adresse :</strong>
        <?= e($client['adresse'] ?? 'Non renseignée') ?>
    </p>

    <hr>

    <h2>Animaux associés</h2>

    <?php if (empty($animaux)): ?>

        <p>Ce client ne possède aucun animal enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Espèce</th>
                    <th>Race</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($animaux as $animal): ?>

                    <tr>
                        <td><?= e($animal['nom']) ?></td>
                        <td><?= e($animal['espece']) ?></td>
                        <td><?= e($animal['race']) ?></td>

                        <td>
                            <a href="/animals/<?= e($animal['id']) ?>">
                                Consulter
                            </a>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <hr>

    <h2>Actions</h2>

    <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>

        <a href="/clients/modifier/<?= e($client['id']) ?>">
            Modifier ce client
        </a>

    <?php endif; ?>

    <?php if (Authorization::hasRole(['admin'])): ?>

        <form
            method="POST"
            action="/clients/supprimer/<?= e($client['id']) ?>"
            onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(Csrf::generateToken()) ?>">

            <button type="submit">
                Supprimer ce client
            </button>

        </form>

    <?php endif; ?>

    <p>
        <a href="/clients">Retour à la liste des clients</a>
    </p>

</body>

</html>