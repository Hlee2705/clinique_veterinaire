<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Initialiser les erreurs si aucune erreur n'a été transmise.
$errors = $errors ?? [];

// Vérifier si un champ possède une erreur.
function cls_invalid(array $errors, string $field): string
{
    return !empty($errors[$field]) ? 'is-invalid' : '';
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un animal</title>

    <style>
        .erreur {
            color: red;
            font-size: 0.9em;
            margin-top: 5px;
        }

        .is-invalid {
            border: 1px solid red;
        }

        .erreur-generale {
            color: white;
            background-color: #dc3545;
            padding: 10px;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

    <h1>Modifier un animal</h1>

    <?php if (!empty($errors['general'])): ?>
        <div class="erreur-generale">
            <?= e($errors['general']) ?>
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
                class="<?= cls_invalid($errors, 'nom') ?>"
                value="<?= e($animal['nom']) ?>"
                required>

            <?php if (!empty($errors['nom'])): ?>
                <div class="erreur">
                    <?= e($errors['nom']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <label for="id_espece">Espèce :</label>

            <select
                id="id_espece"
                name="id_espece"
                class="<?= cls_invalid($errors, 'id_espece') ?>"
                required>

                <?php foreach ($especes as $espece): ?>

                    <option
                        value="<?= e($espece['id']) ?>"
                        <?= (int) $animal['id_espece'] === (int) $espece['id'] ? 'selected' : '' ?>>
                        <?= e($espece['libelle']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <?php if (!empty($errors['id_espece'])): ?>
                <div class="erreur">
                    <?= e($errors['id_espece']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <label for="id_race">Race :</label>

            <select
                id="id_race"
                name="id_race"
                class="<?= cls_invalid($errors, 'id_race') ?>"
                required>

                <?php foreach ($races as $race): ?>

                    <option
                        value="<?= e($race['id']) ?>"
                        <?= (int) $animal['id_race'] === (int) $race['id'] ? 'selected' : '' ?>>
                        <?= e($race['libelle']) ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <?php if (!empty($errors['id_race'])): ?>
                <div class="erreur">
                    <?= e($errors['id_race']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <label for="dtn">Date de naissance :</label>

            <input
                type="date"
                id="dtn"
                name="dtn"
                max="<?= date('Y-m-d') ?>"
                class="<?= cls_invalid($errors, 'dtn') ?>"
                value="<?= e($animal['dtn'] ?? '') ?>">

            <?php if (!empty($errors['dtn'])): ?>
                <div class="erreur">
                    <?= e($errors['dtn']) ?>
                </div>
            <?php endif; ?>
        </div>

        <div>
            <label for="poids">Poids (kg) :</label>

            <input
                type="number"
                id="poids"
                name="poids"
                step="0.01"
                min="0.01"
                class="<?= cls_invalid($errors, 'poids') ?>"
                value="<?= e($animal['poids']) ?>"
                required>

            <?php if (!empty($errors['poids'])): ?>
                <div class="erreur">
                    <?= e($errors['poids']) ?>
                </div>
            <?php endif; ?>
        </div>

        <button type="submit">Enregistrer les modifications</button>

        <a href="/animals/<?= e($animal['id']) ?>">Annuler</a>

    </form>

    <script src="/js/animal-form.js" defer></script>

</body>

</html>