<?php

// Fonction pour sécuriser les données affichées.
if (!function_exists('e')) {
    function e($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Gestion des animaux</h1>
        <p class="page-sub">Consultez et recherchez les animaux enregistrés dans la clinique.</p>
    </div>

    <?php if (Authorization::hasRole(['user', 'gestionnaire', 'admin'])): ?>
        <div class="page-actions">
            <a href="/animals/ajouter" class="btn btn-primary">+ Ajouter un animal</a>
        </div>
    <?php endif; ?>

</div>

<!-- Recherche, filtres et tri -->
<form method="GET" action="/animals" class="card filters">

    <div class="card-body">

        <div class="row g-3">

            <div class="col-md-4">
                <label for="recherche" class="form-label">Rechercher un animal</label>

                <input
                    type="text"
                    id="recherche"
                    name="recherche"
                    class="form-control"
                    placeholder="Nom de l'animal"
                    value="<?= e($recherche) ?>">
            </div>

            <div class="col-md-4">
                <label for="id_espece" class="form-label">Espèce</label>

                <select id="id_espece" name="id_espece" class="form-select">
                    <option value="">Toutes les espèces</option>

                    <?php foreach ($especes as $espece): ?>
                        <option
                            value="<?= e($espece['id']) ?>"
                            <?= (int) $idEspece === (int) $espece['id'] ? 'selected' : '' ?>>
                            <?= e($espece['libelle']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-4">
                <label for="id_race" class="form-label">Race</label>

                <select id="id_race" name="id_race" class="form-select">
                    <option value="">Toutes les races</option>

                    <?php foreach ($races as $race): ?>
                        <option
                            value="<?= e($race['id']) ?>"
                            <?= (int) $idRace === (int) $race['id'] ? 'selected' : '' ?>>
                            <?= e($race['libelle']) ?>
                        </option>
                    <?php endforeach; ?>

                </select>
            </div>

            <div class="col-md-4">
                <label for="tri" class="form-label">Trier par</label>

                <select id="tri" name="tri" class="form-select">
                    <option value="nom" <?= $tri === 'nom' ? 'selected' : '' ?>>
                        Nom
                    </option>

                    <option value="dtn" <?= $tri === 'dtn' ? 'selected' : '' ?>>
                        Date de naissance
                    </option>

                    <option value="poids" <?= $tri === 'poids' ? 'selected' : '' ?>>
                        Poids
                    </option>
                </select>
            </div>

            <div class="col-md-4">
                <label for="ordre" class="form-label">Ordre</label>

                <select id="ordre" name="ordre" class="form-select">
                    <option value="ASC" <?= $ordre === 'ASC' ? 'selected' : '' ?>>
                        Croissant
                    </option>

                    <option value="DESC" <?= $ordre === 'DESC' ? 'selected' : '' ?>>
                        Décroissant
                    </option>
                </select>
            </div>

            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary">Rechercher</button>

                <a href="/animals" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>

        </div>

    </div>

</form>

<!-- Liste des animaux -->
<div class="card">

    <div class="card-header">
        <h5>Liste des animaux</h5>
    </div>

    <?php if (empty($animaux)): ?>

        <div class="empty-state">Aucun animal trouvé.</div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Espèce</th>
                        <th>Race</th>
                        <th>Date de naissance</th>
                        <th>Poids (kg)</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($animaux as $animal): ?>

                        <tr>
                            <td><strong><?= e($animal['nom']) ?></strong></td>
                            <td><?= e($animal['espece']) ?></td>
                            <td><?= e($animal['race']) ?></td>
                            <td><?= e($animal['dtn'] ?? 'Non renseignée') ?></td>
                            <td><?= e($animal['poids']) ?></td>

                            <td class="table-actions">
                                <a href="/animals/<?= e($animal['id']) ?>" class="btn btn-outline-primary btn-sm">
                                    Consulter
                                </a>

                                <?php if (Authorization::hasRole(['user', 'gestionnaire', 'admin'])): ?>
                                    <a href="/animals/modifier/<?= e($animal['id']) ?>" class="btn btn-outline-secondary btn-sm">
                                        Modifier
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</div>

<script src="/js/animal-form.js" defer></script>
