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
        <h1 class="page-title">Gestion des clients</h1>
        <p class="page-sub">Consultez les clients enregistrés dans la clinique vétérinaire.</p>
    </div>

    <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>
        <div class="page-actions">
            <a href="/clients/ajouter" class="btn btn-primary">+ Ajouter un client</a>
        </div>
    <?php endif; ?>

</div>

<!-- Recherche et tri -->
<form id="clientsSearchForm" method="GET" action="/clients" class="card filters">

    <div class="card-body">

        <div class="row g-3">

            <!-- Recherche -->
            <div class="col-md-5">
                <label for="recherche" class="form-label">Recherche</label>
                <input
                    type="text"
                    id="recherche"
                    name="recherche"
                    class="form-control"
                    placeholder="Rechercher par nom, prénom ou e-mail..."
                    value="<?= e($recherche ?? '') ?>">
            </div>

            <!-- Critère de tri -->
            <div class="col-md-3">
                <label for="tri" class="form-label">Trier par</label>
                <select name="tri" id="tri" class="form-select">
                    <option value="nom" <?= ($tri ?? 'nom') === 'nom' ? 'selected' : '' ?>>
                        Nom
                    </option>

                    <option value="prenom" <?= ($tri ?? '') === 'prenom' ? 'selected' : '' ?>>
                        Prénom
                    </option>

                    <option value="email" <?= ($tri ?? '') === 'email' ? 'selected' : '' ?>>
                        E-mail
                    </option>
                </select>
            </div>

            <!-- Sens du tri -->
            <div class="col-md-2">
                <label for="ordre" class="form-label">Ordre</label>
                <select name="ordre" id="ordre" class="form-select">
                    <option value="ASC" <?= ($ordre ?? 'ASC') === 'ASC' ? 'selected' : '' ?>>
                        Croissant
                    </option>

                    <option value="DESC" <?= ($ordre ?? '') === 'DESC' ? 'selected' : '' ?>>
                        Décroissant
                    </option>
                </select>
            </div>

            <!-- Boutons -->
            <div class="col-md-2 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary flex-fill">
                    Appliquer
                </button>

                <a href="/clients" class="btn btn-outline-secondary" title="Réinitialiser">
                    Réinitialiser
                </a>
            </div>

        </div>

    </div>

</form>

<!-- Liste des clients -->
<div class="card">

    <div class="card-header">
        <h5>Liste des clients</h5>
    </div>

    <?php if (empty($clients)): ?>

        <div class="empty-state">Aucun client enregistré.</div>

    <?php else: ?>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Adresse e-mail</th>
                        <th>Adresse</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($clients as $client): ?>

                        <tr>
                            <td><strong><?= e($client['nom']) ?></strong></td>
                            <td><?= e($client['prenom']) ?></td>
                            <td><?= e($client['email']) ?></td>
                            <td><?= e($client['adresse'] ?? 'Non renseignée') ?></td>

                            <td class="table-actions">
                                <a href="/clients/<?= e($client['id']) ?>" class="btn btn-outline-primary btn-sm">
                                    Consulter
                                </a>

                                <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>
                                    <a href="/clients/modifier/<?= e($client['id']) ?>" class="btn btn-outline-secondary btn-sm">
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

<script src="/js/client-list.js" defer></script>
