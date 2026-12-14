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

        <form method="GET" action="/clients" class="mb-3">

            <div class="row g-2">

                <!-- Recherche -->
                <div class="col-md-5">
                    <input
                        type="text"
                        name="recherche"
                        class="form-control"
                        placeholder="Rechercher par nom, prénom ou e-mail..."
                        value="<?= htmlspecialchars($recherche ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <!-- Critère de tri -->
                <div class="col-md-3">
                    <select name="tri" class="form-select">
                        <option value="nom" <?= ($tri ?? 'nom') === 'nom' ? 'selected' : '' ?>>
                            Trier par nom
                        </option>

                        <option value="prenom" <?= ($tri ?? '') === 'prenom' ? 'selected' : '' ?>>
                            Trier par prénom
                        </option>

                        <option value="email" <?= ($tri ?? '') === 'email' ? 'selected' : '' ?>>
                            Trier par e-mail
                        </option>
                    </select>
                </div>

                <!-- Sens du tri -->
                <div class="col-md-2">
                    <select name="ordre" class="form-select">
                        <option value="ASC" <?= ($ordre ?? 'ASC') === 'ASC' ? 'selected' : '' ?>>
                            Croissant
                        </option>

                        <option value="DESC" <?= ($ordre ?? '') === 'DESC' ? 'selected' : '' ?>>
                            Décroissant
                        </option>
                    </select>
                </div>

                <!-- Boutons -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Appliquer
                    </button>
                </div>

            </div>

            <div class="mt-2">
                <a href="/clients" class="btn btn-secondary btn-sm">
                    Réinitialiser
                </a>
            </div>

        </form>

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