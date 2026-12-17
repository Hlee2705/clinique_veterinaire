<?php

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('invalidClass')) {
    function invalidClass(array $errors, string $field): string
    {
        return !empty($errors[$field]) ? 'is-invalid' : '';
    }
}

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Ajouter un animal</h1>
        <p class="page-sub">Renseignez les informations du nouvel animal.</p>
    </div>

    <div class="page-actions">
        <a href="/animals" class="btn btn-outline-secondary">Retour à la liste</a>
    </div>

</div>

<form method="POST" action="/animals/ajouter" class="card">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= e(Csrf::generateToken()) ?>">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-6">
                <label for="nom" class="form-label">Nom de l'animal</label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    class="form-control <?= invalidClass($errors, 'nom') ?>"
                    value="<?= e($values['nom'] ?? '') ?>"
                    required>

                <div class="invalid-feedback">
                    <?= e($errors['nom'] ?? '') ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="poids" class="form-label">Poids (kg)</label>

                <input
                    type="number"
                    id="poids"
                    name="poids"
                    step="0.01"
                    min="0.01"
                    class="form-control <?= invalidClass($errors, 'poids') ?>"
                    value="<?= e($values['poids'] ?? '') ?>"
                    required>

                <div class="invalid-feedback">
                    <?= e($errors['poids'] ?? '') ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="id_espece" class="form-label">Espèce</label>

                <select
                    id="id_espece"
                    name="id_espece"
                    class="form-select <?= invalidClass($errors, 'id_espece') ?>"
                    required>
                    <option value="">-- Choisir une espèce --</option>

                    <?php foreach ($especes as $espece): ?>
                        <option
                            value="<?= e($espece['id']) ?>"
                            <?= ($values['id_espece'] ?? '') == $espece['id'] ? 'selected' : '' ?>>
                            <?= e($espece['libelle']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="invalid-feedback">
                    <?= e($errors['id_espece'] ?? '') ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="id_race" class="form-label">Race</label>

                <select
                    id="id_race"
                    name="id_race"
                    class="form-select <?= invalidClass($errors, 'id_race') ?>"
                    required>
                    <option value="">-- Choisir une race --</option>

                    <?php foreach ($races as $race): ?>
                        <option
                            value="<?= e($race['id']) ?>"
                            <?= ($values['id_race'] ?? '') == $race['id'] ? 'selected' : '' ?>>
                            <?= e($race['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="invalid-feedback">
                    <?= e($errors['id_race'] ?? '') ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="dtn" class="form-label">Date de naissance</label>

                <input
                    type="date"
                    id="dtn"
                    name="dtn"
                    max="<?= date('Y-m-d') ?>"
                    class="form-control <?= invalidClass($errors, 'dtn') ?>"
                    value="<?= e($values['dtn'] ?? '') ?>">

                <div class="invalid-feedback">
                    <?= e($errors['dtn'] ?? '') ?>
                </div>
            </div>

            <div class="col-md-6">
                <label for="id_utilisateur" class="form-label">Propriétaire</label>

                <select
                    id="id_utilisateur"
                    name="id_utilisateur"
                    class="form-select <?= invalidClass($errors, 'id_utilisateur') ?>"
                    required>
                    <option value="">-- Choisir un propriétaire --</option>

                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <option
                            value="<?= e($utilisateur['id']) ?>"
                            <?= ($values['id_utilisateur'] ?? '') == $utilisateur['id'] ? 'selected' : '' ?>>
                            <?= e($utilisateur['nom'] . ' ' . $utilisateur['prenom']) ?>
                            (<?= e($utilisateur['email']) ?>)
                            - <?= e($utilisateur['role']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <div class="invalid-feedback">
                    <?= e($errors['id_utilisateur'] ?? '') ?>
                </div>
            </div>

        </div>

    </div>

    <div class="card-body pt-0">
        <div class="form-actions">
            <a href="/animals" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer l'animal</button>
        </div>
    </div>

</form>

<script src="/js/animal-form.js" defer></script>
