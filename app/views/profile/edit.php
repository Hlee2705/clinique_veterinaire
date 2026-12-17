<?php

$h = function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Modifier mon profil</h1>
        <p class="page-sub">Mettez à jour vos informations personnelles.</p>
    </div>

</div>

<form action="/profil/modifier" method="POST" class="card">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= $h(Csrf::generateToken()) ?>">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">
                <label for="nom" class="form-label">Nom</label>
                <input
                    type="text"
                    id="nom"
                    name="nom"
                    class="form-control <?= !empty($errors['nom']) ? 'is-invalid' : '' ?>"
                    value="<?= $h($values['nom'] ?? '') ?>"
                    required>
                <?php if (!empty($errors['nom'])): ?>
                    <span class="field-error"><?= $h($errors['nom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="prenom" class="form-label">Prénom</label>
                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    class="form-control <?= !empty($errors['prenom']) ? 'is-invalid' : '' ?>"
                    value="<?= $h($values['prenom'] ?? '') ?>"
                    required>
                <?php if (!empty($errors['prenom'])): ?>
                    <span class="field-error"><?= $h($errors['prenom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control <?= !empty($errors['email']) ? 'is-invalid' : '' ?>"
                    value="<?= $h($values['email'] ?? '') ?>"
                    required>
                <?php if (!empty($errors['email'])): ?>
                    <span class="field-error"><?= $h($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="adresse" class="form-label">Adresse physique</label>
                <input
                    type="text"
                    id="adresse"
                    name="adresse"
                    class="form-control <?= !empty($errors['adresse']) ? 'is-invalid' : '' ?>"
                    value="<?= $h($values['adresse'] ?? '') ?>">
                <?php if (!empty($errors['adresse'])): ?>
                    <span class="field-error"><?= $h($errors['adresse']) ?></span>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <div class="card-body pt-0">
        <div class="form-actions">
            <a href="/profil" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </div>
    </div>

</form>
