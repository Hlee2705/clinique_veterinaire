<?php

// Fonction pour sécuriser les données affichées.
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Vérifier si un champ contient une erreur.
function cls_invalid(array $errors, string $champ): string
{
    return !empty($errors[$champ]) ? 'is-invalid' : '';
}

// Initialiser les tableaux si aucune donnée n'est transmise.
$values = $values ?? [];
$errors = $errors ?? [];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un client</title>
</head>

<body>

    <h1>Modifier un client</h1>

    <?php if (!empty($errors['general'])): ?>
        <p style="color: red;">
            <?= e($errors['general']) ?>
        </p>
    <?php endif; ?>

    <form
        method="POST"
        action="/clients/modifier/<?= e($client['id']) ?>">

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
                value="<?= e($values['nom'] ?? $client['nom'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'nom') ?>"
                required>

            <?php if (!empty($errors['nom'])): ?>
                <p style="color: red;">
                    <?= e($errors['nom']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div>
            <label for="prenom">Prénom :</label>

            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= e($values['prenom'] ?? $client['prenom'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'prenom') ?>"
                required>

            <?php if (!empty($errors['prenom'])): ?>
                <p style="color: red;">
                    <?= e($errors['prenom']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">Adresse e-mail :</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($values['email'] ?? $client['email'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'email') ?>"
                required>

            <?php if (!empty($errors['email'])): ?>
                <p style="color: red;">
                    <?= e($errors['email']) ?>
                </p>
            <?php endif; ?>
        </div>

        <div>
            <label for="adresse">Adresse :</label>

            <textarea
                id="adresse"
                name="adresse"
                class="<?= cls_invalid($errors, 'adresse') ?>"><?= e($values['adresse'] ?? $client['adresse'] ?? '') ?></textarea>

            <?php if (!empty($errors['adresse'])): ?>
                <p style="color: red;">
                    <?= e($errors['adresse']) ?>
                </p>
            <?php endif; ?>
        </div>

        <button type="submit">
            Enregistrer les modifications
        </button>

    </form>

    <p>
        <a href="/clients/<?= e($client['id']) ?>">
            Annuler et revenir à la fiche du client
        </a>
    </p>

</body>

</html>