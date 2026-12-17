<?php

if (!function_exists('e')) {
    function e($value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

?>

<div class="page-head">
    <div>
        <h1 class="page-title">Clients supprimés</h1>
        <p class="page-sub">Restaurez un client ou supprimez-le définitivement.</p>
    </div>

    <div class="page-actions">
        <a href="/clients" class="btn btn-outline-secondary">Retour aux clients</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Corbeille des clients</h5>
    </div>

    <?php if (empty($clients)): ?>
        <div class="empty-state">Aucun client supprimé.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Adresse e-mail</th>
                        <th>Adresse</th>
                        <th>Date de suppression</th>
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
                            <td><?= e($client['deleted_at']) ?></td>
                            <td class="table-actions">
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST"
                                        action="/clients/restaurer/<?= (int) $client['id'] ?>"
                                        onsubmit="return confirm('Voulez-vous vraiment restaurer ce client ?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(Csrf::generateToken()) ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Restaurer</button>
                                    </form>

                                    <form method="POST"
                                        action="/clients/supprimer-definitivement/<?= (int) $client['id'] ?>"
                                        onsubmit="return confirm('Attention : cette suppression est définitive et irréversible. Voulez-vous continuer ?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(Csrf::generateToken()) ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Supprimer définitivement</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
