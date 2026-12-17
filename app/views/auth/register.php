<?php

if (!function_exists('e')) {
    function e($v)
    {
        return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('cls_invalid')) {
    function cls_invalid($errors, $field)
    {
        return ($errors[$field] ?? '') !== '' ? 'is-invalid' : '';
    }
}

?>

<div class="auth-card auth-card-wide">

    <div class="auth-head">

        <span class="auth-logo">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="5" cy="10" r="2" />
                <circle cx="9" cy="5" r="2" />
                <circle cx="15" cy="5" r="2" />
                <circle cx="19" cy="10" r="2" />
                <path d="M12 12c-3 0-6 3.5-6 6 0 1.7 1.3 2.5 3 2.5 1 0 2-.5 3-.5s2 .5 3 .5c1.7 0 3-.8 3-2.5 0-2.5-3-6-6-6z" />
            </svg>
        </span>

        <h1>Créer un compte</h1>
        <p>Clinique vétérinaire</p>

    </div>

    <div class="auth-body-inner">

        <?php if (!empty($success)): ?>
            <div class="alert alert-success">
                Inscription réussie !
            </div>
        <?php endif; ?>

        <form id="registerForm" action="/register" method="POST" novalidate>

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(Csrf::generateToken(), ENT_QUOTES, 'UTF-8') ?>">

            <div id="formStatus" class="alert d-none"></div>

            <div class="row g-3">

                <div class="col-md-6">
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

                <div class="col-md-6">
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

                <div class="col-12">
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

                <div class="col-12">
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

                <div class="col-md-6">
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

                <div class="col-md-6">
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

            </div>

            <button class="btn btn-primary w-100 mt-4" type="submit">
                S'inscrire
            </button>

        </form>

        <p class="auth-links mb-0">
            Vous avez déjà un compte ?
            <a href="/login">Se connecter</a>
        </p>

        <script src="/flight-mvc-validation-skeleton/public/js/validation-ajax.js" defer></script>

    </div>

</div>
