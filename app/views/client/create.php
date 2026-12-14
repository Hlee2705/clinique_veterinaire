<?php

function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

function cls_invalid(array $errors, string $champ): string
{
    return !empty($errors[$champ]) ? 'is-invalid' : '';
}

$values = $values ?? [];
$errors = $errors ?? [];

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un client</title>
</head>

<body>

    <h1>Ajouter un client</h1>

    <?php if (!empty($errors['general'])): ?>
        <p style="color: red;">
            <?= e($errors['general']) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/clients/ajouter">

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
                value="<?= e($values['nom'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'nom') ?>"
                required>

            <?php if (!empty($errors['nom'])): ?>
                <p style="color: red;"><?= e($errors['nom']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="prenom">Prénom :</label>

            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= e($values['prenom'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'prenom') ?>"
                required>

            <?php if (!empty($errors['prenom'])): ?>
                <p style="color: red;"><?= e($errors['prenom']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="email">Adresse e-mail :</label>

            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($values['email'] ?? '') ?>"
                class="<?= cls_invalid($errors, 'email') ?>"
                required>

            <?php if (!empty($errors['email'])): ?>
                <p style="color: red;"><?= e($errors['email']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="adresse">Adresse :</label>

            <textarea
                id="adresse"
                name="adresse"
                class="<?= cls_invalid($errors, 'adresse') ?>"><?= e($values['adresse'] ?? '') ?></textarea>

            <?php if (!empty($errors['adresse'])): ?>
                <p style="color: red;"><?= e($errors['adresse']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="password">Mot de passe :</label>

            <input
                type="password"
                id="password"
                name="password"
                class="<?= cls_invalid($errors, 'password') ?>"
                required>

            <?php if (!empty($errors['password'])): ?>
                <p style="color: red;"><?= e($errors['password']) ?></p>
            <?php endif; ?>
        </div>

        <div>
            <label for="confirm_password">Confirmer le mot de passe :</label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                class="<?= cls_invalid($errors, 'confirm_password') ?>"
                required>

            <?php if (!empty($errors['confirm_password'])): ?>
                <p style="color: red;"><?= e($errors['confirm_password']) ?></p>
            <?php endif; ?>
        </div>

        <button type="submit">
            Enregistrer le client
        </button>

    </form>

    <p>
        <a href="/clients">Retour à la liste des clients</a>
    </p>

</body>

</html>