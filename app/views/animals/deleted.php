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
        <h1 class="page-title">Animaux supprimés</h1>
        <p class="page-sub">Restaurez un animal ou supprimez-le définitivement.</p>
    </div>

    <div class="page-actions">
        <a href="/animals" class="btn btn-outline-secondary">Retour aux animaux</a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5>Corbeille des animaux</h5>
    </div>

    <?php if (empty($animaux)): ?>
        <div class="empty-state">Aucun animal supprimé.</div>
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
                        <th>Date de suppression</th>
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
                            <td><?= e($animal['deleted_at']) ?></td>
                            <td class="table-actions">
                                <div class="d-flex flex-wrap gap-2">
                                    <form method="POST"
                                        action="/animals/restaurer/<?= (int) $animal['id'] ?>"
                                        onsubmit="return confirm('Voulez-vous vraiment restaurer cet animal ?');">
                                        <input type="hidden" name="csrf_token" value="<?= e(Csrf::generateToken()) ?>">
                                        <button type="submit" class="btn btn-primary btn-sm">Restaurer</button>
                                    </form>

                                    <form method="POST"
                                        action="/animals/supprimer-definitivement/<?= (int) $animal['id'] ?>"
                                        onsubmit="return confirm('Attention ! Cette suppression est définitive et irréversible. Voulez-vous continuer ?');">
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
