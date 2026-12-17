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
        <h1 class="page-title">Fiche du client</h1>
        <p class="page-sub">
            <?= e($client['prenom']) ?> <?= e($client['nom']) ?>
        </p>
    </div>

    <div class="page-actions">

        <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>
            <a href="/clients/modifier/<?= e($client['id']) ?>" class="btn btn-primary">
                Modifier ce client
            </a>
        <?php endif; ?>

        <a href="/clients" class="btn btn-outline-secondary">
            Retour à la liste des clients
        </a>

    </div>

</div>

<?php if (!empty($erreur)): ?>
    <div class="alert alert-danger">
        <?= e($erreur) ?>
    </div>
<?php endif; ?>

<div class="stack">

    <!-- Informations personnelles -->
    <div class="card">

        <div class="card-header">
            <h5>Informations personnelles</h5>
        </div>

        <div class="card-body">

            <dl class="info-grid">

                <div class="info-item">
                    <dt>Nom</dt>
                    <dd><?= e($client['nom']) ?></dd>
                </div>

                <div class="info-item">
                    <dt>Prénom</dt>
                    <dd><?= e($client['prenom']) ?></dd>
                </div>

                <div class="info-item">
                    <dt>Adresse e-mail</dt>
                    <dd><?= e($client['email']) ?></dd>
                </div>

                <div class="info-item">
                    <dt>Adresse</dt>
                    <dd><?= e($client['adresse'] ?? 'Non renseignée') ?></dd>
                </div>

            </dl>

        </div>

    </div>

    <!-- Animaux associés -->
    <div class="card">

        <div class="card-header">
            <h5>Animaux associés</h5>
        </div>

        <?php if (empty($animaux)): ?>

            <div class="empty-state">Ce client ne possède aucun animal enregistré.</div>

        <?php else: ?>

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Espèce</th>
                            <th>Race</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($animaux as $animal): ?>

                            <tr>
                                <td><strong><?= e($animal['nom']) ?></strong></td>
                                <td><?= e($animal['espece']) ?></td>
                                <td><?= e($animal['race']) ?></td>

                                <td class="table-actions">
                                    <a href="/animals/<?= e($animal['id']) ?>" class="btn btn-outline-primary btn-sm">
                                        Consulter
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php endif; ?>

    </div>

    <!-- Suppression (administrateur uniquement) -->
    <?php if (Authorization::hasRole(['admin'])): ?>

        <div class="card">

            <div class="card-header">
                <h5>Zone sensible</h5>
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="/clients/supprimer/<?= e($client['id']) ?>"
                    onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ?');">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(Csrf::generateToken()) ?>">

                    <button type="submit" class="btn-delete">
                        Supprimer ce client
                    </button>

                </form>

            </div>

        </div>

    <?php endif; ?>

</div>
