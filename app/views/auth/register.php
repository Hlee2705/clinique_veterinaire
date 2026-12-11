<?php
function e($v)
{
    return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}

function cls_invalid($errors, $field)
{
    return ($errors[$field] ?? '') !== '' ? 'is-invalid' : '';
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription - Clinique vétérinaire</title>
    <link rel="stylesheet" href="/flight-mvc-validation-skeleton/public/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card">

                    <div class="card-header text-center">
                        <h4>Créer un compte</h4>
                        <p class="mb-0">Clinique vétérinaire</p>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($success)): ?>
                            <div class="alert alert-success">
                                Inscription réussie !
                            </div>
                        <?php endif; ?>

                        <form id="registerForm" action="/register" method="POST" novalidate>
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(Csrf::generateToken()) ?>">

                            <div id="formStatus" class="alert d-none"></div>

                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom</label>
                                <input
                                    id="nom"
                                    name="nom"
                                    class="form-control <?= cls_invalid($errors, 'nom') ?>"
                                    value="<?= e($values['nom'] ?? '') ?>"
                                    required>
                                <div class="invalid-feedback" id="nomError">
                                    <?= e($errors['nom'] ?? '') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="prenom" class="form-label">Prénom</label>
                                <input
                                    id="prenom"
                                    name="prenom"
                                    class="form-control <?= cls_invalid($errors, 'prenom') ?>"
                                    value="<?= e($values['prenom'] ?? '') ?>"
                                    required>
                                <div class="invalid-feedback" id="prenomError">
                                    <?= e($errors['prenom'] ?? '') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Adresse e-mail</label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    class="form-control <?= cls_invalid($errors, 'email') ?>"
                                    value="<?= e($values['email'] ?? '') ?>"
                                    required>
                                <div class="invalid-feedback" id="emailError">
                                    <?= e($errors['email'] ?? '') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="adresse" class="form-label">Adresse (facultatif)</label>
                                <input
                                    id="adresse"
                                    name="adresse"
                                    class="form-control <?= cls_invalid($errors, 'adresse') ?>"
                                    value="<?= e($values['adresse'] ?? '') ?>">
                                <div class="invalid-feedback" id="adresseError">
                                    <?= e($errors['adresse'] ?? '') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Mot de passe</label>
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    class="form-control <?= cls_invalid($errors, 'password') ?>"
                                    required>
                                <div class="invalid-feedback" id="passwordError">
                                    <?= e($errors['password'] ?? '') ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">
                                    Confirmer le mot de passe
                                </label>
                                <input
                                    id="confirm_password"
                                    name="confirm_password"
                                    type="password"
                                    class="form-control <?= cls_invalid($errors, 'confirm_password') ?>"
                                    required>
                                <div class="invalid-feedback" id="confirmPasswordError">
                                    <?= e($errors['confirm_password'] ?? '') ?>
                                </div>
                            </div>

                            <button class="btn btn-primary w-100" type="submit">
                                S'inscrire
                            </button>

                        </form>

                        <script src="/flight-mvc-validation-skeleton/public/js/validation-ajax.js" defer></script>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>