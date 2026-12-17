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
    <title>Clients supprimés - Clinique vétérinaire</title>
    <link rel="stylesheet" href="/public/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Clients supprimés</h2>

            <a href="/clients" class="btn btn-secondary">
                Retour aux clients
            </a>
        </div>

        <?php if (empty($clients)): ?>

            <div class="alert alert-info">
                Aucun client supprimé.
            </div>

        <?php else: ?>

            <div class="card shadow-sm">
                <div class="card-body">

                    <table class="table table-striped table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Nom</th>
                                <th>Prénom</th>
                                <th>Email</th>
                                <th>Adresse</th>
                                <th>Date de suppression</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($clients as $client): ?>

                                <tr>
                                    <td><?= e($client['nom']) ?></td>
                                    <td><?= e($client['prenom']) ?></td>
                                    <td><?= e($client['email']) ?></td>
                                    <td><?= e($client['adresse']) ?></td>
                                    <td><?= e($client['deleted_at']) ?></td>

                                    <td>
                                        <!-- Restaurer le client -->
                                        <form
                                            method="POST"
                                            action="/clients/restaurer/<?= (int) $client['id'] ?>"
                                            class="mb-2"
                                            onsubmit="return confirm('Voulez-vous vraiment restaurer ce client ?');">
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e(Csrf::generateToken()) ?>">

                                            <button type="submit" class="btn btn-success btn-sm w-100">
                                                Restaurer
                                            </button>
                                        </form>

                                        <!-- Supprimer définitivement le client -->
                                        <form
                                            method="POST"
                                            action="/clients/supprimer-definitivement/<?= (int) $client['id'] ?>"
                                            onsubmit="return confirm('ATTENTION : cette suppression est définitive et irréversible. Voulez-vous continuer ?');">
                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e(Csrf::generateToken()) ?>">

                                            <button type="submit" class="btn btn-danger btn-sm w-100">
                                                Supprimer définitivement
                                            </button>
                                        </form>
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