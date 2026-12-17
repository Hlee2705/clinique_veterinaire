<?php

function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Animaux supprimés - Clinique vétérinaire</title>
    <link rel="stylesheet" href="/public/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Animaux supprimés</h2>
            <a href="/animals" class="btn btn-secondary">
                Retour aux animaux
            </a>
        </div>

        <?php if (empty($animaux)): ?>

            <div class="alert alert-info">
                Aucun animal supprimé.
            </div>

        <?php else: ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <table class="table table-striped table-hover align-middle">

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
                                    <td><?= e($animal['nom']) ?></td>
                                    <td><?= e($animal['espece']) ?></td>
                                    <td><?= e($animal['race']) ?></td>
                                    <td><?= e($animal['dtn']) ?></td>
                                    <td><?= e($animal['poids']) ?></td>
                                    <td><?= e($animal['deleted_at']) ?></td>

                                    <td>
                                        <div class="d-flex gap-2">

                                            <!-- Restaurer l'animal -->
                                            <form
                                                method="POST"
                                                action="/animals/restaurer/<?= (int) $animal['id'] ?>"
                                                onsubmit="return confirm('Voulez-vous vraiment restaurer cet animal ?');">

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(Csrf::generateToken()) ?>">

                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Restaurer
                                                </button>

                                            </form>

                                            <!-- Supprimer définitivement l'animal -->
                                            <form
                                                method="POST"
                                                action="/animals/supprimer-definitivement/<?= (int) $animal['id'] ?>"
                                                onsubmit="return confirm('Attention ! Cette suppression est définitive et irréversible. Voulez-vous continuer ?');">

                                                <input
                                                    type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(Csrf::generateToken()) ?>">

                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Supprimer définitivement
                                                </button>

                                            </form>

                                        </div>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>
            </div>

        <?php endif; ?>

    </div>

</body>

</html>