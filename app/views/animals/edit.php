<?php

if (!function_exists('e')) {
    function e($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

// Initialiser les erreurs si aucune erreur n'a été transmise.
$errors = $errors ?? [];

// Vérifier si un champ possède une erreur.
if (!function_exists('cls_invalid')) {
    function cls_invalid(array $errors, string $field): string
    {
        return !empty($errors[$field]) ? 'is-invalid' : '';
    }
}

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Modifier un animal</h1>
        <p class="page-sub"><?= e($animal['nom']) ?></p>
    </div>

    <div class="page-actions">
        <a href="/animals/<?= e($animal['id']) ?>" class="btn btn-outline-secondary">Annuler</a>
    </div>

</div>

<?php if (!empty($errors['general'])): ?>
    <div class="alert alert-danger">
        <?= e($errors['general']) ?>
    </div>
<?php endif; ?>

<form method="POST" action="/animals/modifier/<?= e($animal['id']) ?>" class="card">

    <!-- Protection CSRF -->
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
                    class="form-control <?= cls_invalid($errors, 'nom') ?>"
                    value="<?= e($animal['nom']) ?>"
                    required>

                <?php if (!empty($errors['nom'])): ?>
                    <span class="field-error"><?= e($errors['nom']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="poids" class="form-label">Poids (kg)</label>

                <input
                    type="number"
                    id="poids"
                    name="poids"
                    step="0.01"
                    min="0.01"
                    class="form-control <?= cls_invalid($errors, 'poids') ?>"
                    value="<?= e($animal['poids']) ?>"
                    required>

                <?php if (!empty($errors['poids'])): ?>
                    <span class="field-error"><?= e($errors['poids']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="id_espece" class="form-label">Espèce</label>

                <select
                    id="id_espece"
                    name="id_espece"
                    class="form-select <?= cls_invalid($errors, 'id_espece') ?>"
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
                    <span class="field-error"><?= e($errors['id_espece']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="id_race" class="form-label">Race</label>

                <select
                    id="id_race"
                    name="id_race"
                    class="form-select <?= cls_invalid($errors, 'id_race') ?>"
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
                    <span class="field-error"><?= e($errors['id_race']) ?></span>
                <?php endif; ?>
            </div>

            <div class="col-md-6">
                <label for="dtn" class="form-label">Date de naissance</label>

                <input
                    type="date"
                    id="dtn"
                    name="dtn"
                    max="<?= date('Y-m-d') ?>"
                    class="form-control <?= cls_invalid($errors, 'dtn') ?>"
                    value="<?= e($animal['dtn'] ?? '') ?>">

                <?php if (!empty($errors['dtn'])): ?>
                    <span class="field-error"><?= e($errors['dtn']) ?></span>
                <?php endif; ?>
            </div>

        </div>

    </div>

    <div class="card-body pt-0">
        <div class="form-actions">
            <a href="/animals/<?= e($animal['id']) ?>" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        </div>
    </div>

</form>

<script src="/js/animal-form.js" defer></script>
