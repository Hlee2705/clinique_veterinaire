<?php

function hCommande($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Consultations - Clinique vétérinaire</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Notre design -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<div class="container py-4">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Consultations</h2>

            <p class="text-muted mb-0">
                Liste générale des consultations vétérinaires.
            </p>
        </div>

        <a href="/commandes/nouvelle" class="btn btn-primary">
            + Nouvelle consultation
        </a>

    </div>


    <!-- Recherche et filtres -->
    <form method="GET" action="/commandes" class="card p-3 mb-4">

        <div class="row g-3">

            <div class="col-md-4">

                <label for="recherche" class="form-label">
                    Rechercher un client
                </label>

                <input
                    type="search"
                    id="recherche"
                    name="recherche"
                    class="form-control"
                    placeholder="Nom, prénom ou email..."
                    value="<?= hCommande($recherche) ?>"
                    maxlength="100">

            </div>


            <div class="col-md-3">

                <label for="date_debut" class="form-label">
                    Date de début
                </label>

                <input
                    type="date"
                    id="date_debut"
                    name="date_debut"
                    class="form-control"
                    value="<?= hCommande($dateDebut) ?>"
                    min="2000-01-01"
                    max="<?= date('Y-m-d') ?>">

            </div>


            <div class="col-md-3">

                <label for="date_fin" class="form-label">
                    Date de fin
                </label>

                <input
                    type="date"
                    id="date_fin"
                    name="date_fin"
                    class="form-control"
                    value="<?= hCommande($dateFin) ?>"
                    min="2000-01-01"
                    max="<?= date('Y-m-d') ?>">

            </div>


            <div class="col-md-2 d-flex align-items-end">

                <button
                    type="submit"
                    class="btn btn-primary w-100">

                    Rechercher

                </button>

            </div>

        </div>


        <div class="mt-3">

            <a
                href="/commandes"
                class="btn btn-outline-secondary btn-sm">

                Réinitialiser

            </a>

        </div>

    </form>


    <!-- Résultats -->
    <div class="card">

        <div class="card-body">

            <div class="mb-3">

                <strong>
                    <?= (int) $total ?>
                </strong>

                consultation(s) trouvée(s).

            </div>


            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead>

                        <tr>

                            <th>N°</th>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Animal</th>
                            <th>Prescriptions</th>
                            <th>Montant des prescriptions</th>
                            <th>Total consultation</th>
                            <th>Action</th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php if (empty($commandes)): ?>

                            <tr>

                                <td colspan="8" class="text-center py-4">

                                    Aucune consultation trouvée.

                                </td>

                            </tr>

                        <?php else: ?>

                            <?php foreach ($commandes as $commande): ?>

                                <tr>

                                    <!-- Identifiant -->

                                    <td>

                                        <a
                                            href="/commandes/<?= (int) $commande['id'] ?>"
                                            class="fw-bold text-decoration-none">

                                            #<?= (int) $commande['id'] ?>

                                        </a>

                                    </td>


                                    <!-- Date -->

                                    <td>

                                        <?= hCommande(
                                            date(
                                                'd/m/Y H:i',
                                                strtotime($commande['date'])
                                            )
                                        ) ?>

                                    </td>


                                    <!-- Client -->

                                    <td>

                                        <strong>

                                            <?= hCommande(
                                                $commande['nom'] . ' ' . $commande['prenom']
                                            ) ?>

                                        </strong>

                                    </td>


                                    <!-- Animal -->

                                    <td>

                                        <?= hCommande($commande['animal']) ?>

                                    </td>


                                    <!-- Nombre de prescriptions -->

                                    <td>

                                        <span class="badge bg-info text-dark">

                                            <?= (int) (
                                                $commande['nombre_prescriptions'] ?? 0
                                            ) ?>

                                        </span>

                                    </td>


                                    <!-- Montant des prescriptions -->

                                    <td>

                                        <?= number_format(
                                            (float) (
                                                $commande['total_prescriptions'] ?? 0
                                            ),
                                            2,
                                            ',',
                                            ' '
                                        ) ?> Ar

                                    </td>


                                    <!-- Total consultation -->

                                    <td>

                                        <strong>

                                            <?= number_format(
                                                (float) $commande['total_commande'],
                                                2,
                                                ',',
                                                ' '
                                            ) ?> Ar

                                        </strong>

                                    </td>


                                    <!-- Action -->

                                    <td>

                                        <a
                                            href="/commandes/<?= (int) $commande['id'] ?>"
                                            class="btn btn-sm btn-outline-primary">

                                            <span>Voir la fiche</span>

                                        </a>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>


            <!-- Pagination -->

            <?php if ($totalPages > 1): ?>

                <nav aria-label="Pagination des consultations">

                    <ul class="pagination justify-content-center mt-4">

                        <?php

                        $params = [
                            'recherche' => $recherche,
                            'date_debut' => $dateDebut,
                            'date_fin' => $dateFin
                        ];

                        ?>


                        <!-- Page précédente -->

                        <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">

                            <a
                                class="page-link"
                                href="?<?= http_build_query(
                                            array_merge($params, [
                                                'page' => max(1, $page - 1)
                                            ])
                                        ) ?>">

                                Précédent

                            </a>

                        </li>


                        <!-- Numéros de pages -->

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <li class="page-item <?= $i === $page ? 'active' : '' ?>">

                                <a
                                    class="page-link"
                                    href="?<?= http_build_query(
                                                array_merge($params, [
                                                    'page' => $i
                                                ])
                                            ) ?>">

                                    <?= $i ?>

                                </a>

                            </li>

                        <?php endfor; ?>


                        <!-- Page suivante -->

                        <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">

                            <a
                                class="page-link"
                                href="?<?= http_build_query(
                                            array_merge($params, [
                                                'page' => min($totalPages, $page + 1)
                                            ])
                                        ) ?>">

                                Suivant

                            </a>

                        </li>

                    </ul>

                </nav>

            <?php endif; ?>

        </div>

    </div>

</div>