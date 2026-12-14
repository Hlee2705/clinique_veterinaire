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
    <title>Modifier un animal</title>
</head>

<body>

    <h1>Modifier un animal</h1>

    <?php if (!empty($errors)): ?>

        <div class="erreurs">
            <p>La modification contient des erreurs :</p>

            <ul>
                <?php foreach ($errors as $erreur): ?>
                    <li><?= e($erreur) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

    <?php endif; ?>

    <form method="POST" action="/animals/modifier/<?= e($animal['id']) ?>">

        <!-- Protection CSRF -->
        <input
            type="hidden"
            name="csrf_token"
            value="<?= e(Csrf::generateToken()) ?>">

        <div>
            <label for="nom">Nom :</label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($animal['nom']) ?>"
                required>
        </div>

        <div>
            <label for="id_espece">Espèce :</label>

            <select id="id_espece" name="id_espece" required>

                <?php foreach ($especes as $espece): ?>

                    <option
                        value="<?= e($espece['id']) ?>"
                        <?= (int) $animal['id_espece'] === (int) $espece['id'] ? 'selected' : '' ?>>
                        <?= e($espece['libelle']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="id_race">Race :</label>

            <select id="id_race" name="id_race" required>

                <?php foreach ($races as $race): ?>

                    <option
                        value="<?= e($race['id']) ?>"
                        <?= (int) $animal['id_race'] === (int) $race['id'] ? 'selected' : '' ?>>
                        <?= e($race['libelle']) ?>
                    </option>

                <?php endforeach; ?>

            </select>
        </div>

        <div>
            <label for="dtn">Date de naissance :</label>

            <input
                type="date"
                id="dtn"
                name="dtn"
                value="<?= e($animal['dtn'] ?? '') ?>">
        </div>

        <div>
            <label for="poids">Poids (kg) :</label>

            <input
                type="number"
                id="poids"
                name="poids"
                step="0.01"
                min="0.01"
                value="<?= e($animal['poids']) ?>"
                required>
        </div>

        <button type="submit">Enregistrer les modifications</button>

        <a href="/animals/<?= e($animal['id']) ?>">Annuler</a>

    </form>

    <script src="/js/animal-form.js" defer></script>
</body>

</html>