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
    <title>Gestion des animaux</title>
</head>

<body>

    <h1>Gestion des animaux</h1>

    <p>Consultez et recherchez les animaux enregistrés dans la clinique.</p>

    <!-- Recherche, filtres et tri -->
    <form method="GET" action="/animals">

        <div>
            <label for="recherche">Rechercher un animal :</label>

            <input
                type="text"
                id="recherche"
                name="recherche"
                placeholder="Nom de l'animal"
                value="<?= e($recherche) ?>">
        </div>

        <div>
            <label for="id_espece">Espèce :</label>

            <select id="id_espece" name="id_espece">
                <option value="">Toutes les espèces</option>

                <?php foreach ($especes as $espece): ?>
                    <option
                        value="<?= e($espece['id']) ?>"
                        <?= (int) $idEspece === (int) $espece['id'] ? 'selected' : '' ?>>
                        <?= e($espece['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="id_race">Race :</label>

            <select id="id_race" name="id_race">
                <option value="">Toutes les races</option>

                <?php foreach ($races as $race): ?>
                    <option
                        value="<?= e($race['id']) ?>"
                        <?= (int) $idRace === (int) $race['id'] ? 'selected' : '' ?>>
                        <?= e($race['libelle']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="tri">Trier par :</label>

            <select id="tri" name="tri">
                <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                    Nom
                </option>

                <option value="dtn" <?= $tri === 'dtn' ? 'selected' : '' ?>>
                    Date de naissance
                </option>

                <option value="poids" <?= $tri === 'poids' ? 'selected' : '' ?>>
                    Poids
                </option>
            </select>
        </div>

        <div>
            <label for="ordre">Ordre :</label>

            <select id="ordre" name="ordre">
                <option value="ASC" <?= $ordre === 'ASC' ? 'selected' : '' ?>>
                    Croissant
                </option>

                <option value="DESC" <?= $ordre === 'DESC' ? 'selected' : '' ?>>
                    Décroissant
                </option>
            </select>
        </div>

        <button type="submit">Rechercher</button>

        <a href="/animals">Réinitialiser</a>

    </form>

    <hr>

    <!-- Liste des animaux -->
    <h2>Liste des animaux</h2>

    <?php if (Authorization::hasRole(['user', 'gestionnaire', 'admin'])): ?>
        <a href="/animals/ajouter">Ajouter un animal</a>
    <?php endif; ?>

    <?php if (empty($animaux)): ?>

        <p>Aucun animal trouvé.</p>

    <?php else: ?>

        <table border="1" cellpadding="8" cellspacing="0">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Espèce</th>
                    <th>Race</th>
                    <th>Date de naissance</th>
                    <th>Poids (kg)</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php foreach ($animaux as $animal): ?>

                    <tr>
                        <td><?= e($animal['nom']) ?></td>
                        <td><?= e($animal['espece']) ?></td>
                        <td><?= e($animal['race']) ?></td>
                        <td><?= e($animal['dtn'] ?? 'Non renseignée') ?></td>
                        <td><?= e($animal['poids']) ?></td>

                        <td>
                            <a href="/animals/<?= e($animal['id']) ?>">
                                Consulter
                            </a>

                            <?php if (Authorization::hasRole(['user', 'gestionnaire', 'admin'])): ?>
                                <a href="/animals/modifier/<?= e($animal['id']) ?>">
                                    Modifier
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    <?php endif; ?>

    <script src="/js/animal-form.js" defer></script>
</body>

</html>