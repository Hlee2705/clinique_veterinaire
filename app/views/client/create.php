<?php

if (!function_exists('e')) {
    function e($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('cls_invalid')) {
    function cls_invalid(array $errors, string $champ): string
    {
        return !empty($errors[$champ]) ? 'is-invalid' : '';
    }
}

$values = $values ?? [];
$errors = $errors ?? [];

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Ajouter un client</h1>
        <p class="page-sub">Renseignez les informations du nouveau client.</p>
    </div>

    <div class="page-actions">
        <a href="/clients" class="btn btn-outline-secondary">Retour à la liste des clients</a>
    </div>

</div>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-danger">
        <?= e($errors['general']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/clients/ajouter" class="card">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= e(Csrf::generateToken()) ?>">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= e($values['nom'] ?? '') ?>"
                    class="form-control <?= cls_invalid($errors, 'nom') ?>"
                    required>

                <?php if (!empty($errors['nom'])): ?>
                    <span class="field-error"><?= e($errors['nom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>

                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= e($values['prenom'] ?? '') ?>"
                    class="form-control <?= cls_invalid($errors, 'prenom') ?>"
                    required>

                <?php if (!empty($errors['prenom'])): ?>
                    <span class="field-error"><?= e($errors['prenom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label for="email" class="form-label">Adresse e-mail</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($values['email'] ?? '') ?>"
                    class="form-control <?= cls_invalid($errors, 'email') ?>"
                    required>

                <?php if (!empty($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-12">
                <label for="adresse" class="form-label">Adresse</label>

                <textarea
                    id="adresse"
                    name="adresse"
                    class="form-control <?= cls_invalid($errors, 'adresse') ?>"><?= e($values['adresse'] ?? '') ?></textarea>

                <?php if (!empty($errors['adresse'])): ?>
                    <span class="field-error"><?= e($errors['adresse']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label">Mot de passe</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control <?= cls_invalid($errors, 'password') ?>"
                    required>

                <?php if (!empty($errors['password'])): ?>
                    <span class="field-error"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="confirm_password" class="form-label">Confirmer le mot de passe</label>

                <input
                    type="password"
                    id="confirm_password"
                    name="confirm_password"
                    class="form-control <?= cls_invalid($errors, 'confirm_password') ?>"
                    required>

                <?php if (!empty($errors['confirm_password'])): ?>
                    <span class="field-error"><?= e($errors['confirm_password']) ?></span>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <div class="card-body pt-0">
        <div class="form-actions">
            <a href="/clients" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer le client</button>
        </div>
    </div>

</form>
