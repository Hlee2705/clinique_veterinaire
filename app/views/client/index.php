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
    <title>Gestion des clients</title>
</head>

<body>

    <h1>Gestion des clients</h1>

    <p>Consultez les clients enregistrés dans la clinique vétérinaire.</p>

    <hr>

    <h2>Liste des clients</h2>

    <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>
        <a href="/clients/ajouter">Ajouter un client</a>
    <?php endif; ?>

    <?php if (empty($clients)): ?>

        <p>Aucun client enregistré.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Adresse e-mail</th>
                    <th>Adresse</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($clients as $client): ?>

                    <tr>
                        <td><?= e($client['nom']) ?></td>
                        <td><?= e($client['prenom']) ?></td>
                        <td><?= e($client['email']) ?></td>
                        <td><?= e($client['adresse'] ?? 'Non renseignée') ?></td>

                        <td>
                            <a href="/clients/<?= e($client['id']) ?>">
                                Consulter
                            </a>

                            <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>
                                <a href="/clients/modifier/<?= e($client['id']) ?>">
                                    Modifier
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

</body>

</html>