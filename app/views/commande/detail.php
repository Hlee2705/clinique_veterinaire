<?php

function hCommandeDetail($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function formatPrixCommande($prix): string
{
    return number_format(
        (float) $prix,
        2,
        ',',
        ' '
    ) . ' Ar';
}

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        Consultation #<?= (int) $commande['id'] ?>
        - Clinique vétérinaire
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="/css/style.css">
</head>

<div class="container py-4">

    <!-- En-tête -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Fiche de consultation</h2>

            <p class="text-muted mb-0">
                Consultation #<?= (int) $commande['id'] ?>
            </p>
        </div>

        <div class="d-flex gap-2">

            <a
                href="/commandes/modifier/<?= (int) $commande['id'] ?>"
                class="btn btn-primary">
                Modifier la consultation
            </a>

            <a href="/commandes" class="btn btn-outline-secondary">
                Retour aux consultations
            </a>

        </div>

    </div>


    <!-- Informations générales -->
    <div class="card mb-4">

        <div class="card-header">
            <h5 class="mb-0">Informations générales</h5>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">

                    <small class="text-muted">
                        Numéro de consultation
                    </small>

                    <h5>
                        #<?= (int) $commande['id'] ?>
                    </h5>

                </div>

                <div class="col-md-6">

                    <small class="text-muted">
                        Date de consultation
                    </small>

                    <h5>
                        <?= hCommandeDetail(
                            date(
                                'd/m/Y à H:i',
                                strtotime($commande['date'])
                            )
                        ) ?>
                    </h5>

                </div>

                <div class="col-md-6">

                    <small class="text-muted">
                        Client
                    </small>

                    <h5>
                        <?= hCommandeDetail(
                            $commande['nom'] . ' ' . $commande['prenom']
                        ) ?>
                    </h5>

                    <p class="text-muted mb-0">
                        <?= hCommandeDetail($commande['email']) ?>
                    </p>

                </div>

                <div class="col-md-6">

                    <small class="text-muted">
                        Animal concerné
                    </small>

                    <h5>
                        <?= hCommandeDetail($commande['animal']) ?>
                    </h5>

                    <p class="text-muted mb-0">
                        Identifiant animal :
                        #<?= (int) $commande['id_animal'] ?>
                    </p>

                </div>

            </div>

        </div>

    </div>


    <!-- Prescriptions -->
    <div class="card mb-4">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">
                Prescriptions
            </h5>

            <span class="badge bg-info text-dark">
                <?= count($lignes) ?>
                prescription(s)
            </span>

        </div>

        <div class="card-body">

            <?php if (empty($lignes)): ?>

                <div class="alert alert-info mb-0">
                    Aucune prescription enregistrée.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>N°</th>
                                <th>Produit / Service</th>
                                <th>Catégorie</th>
                                <th>Quantité</th>
                                <th>Prix unitaire</th>
                                <th>Total</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($lignes as $index => $ligne): ?>

                                <tr>

                                    <td>
                                        <?= $index + 1 ?>
                                    </td>

                                    <!-- Produit + nature à côté -->
                                    <td>
                                        <strong>
                                            <?= hCommandeDetail(
                                                $ligne['nom_produit']
                                            ) ?>
                                        </strong>

                                        <span class="badge bg-secondary ms-2">
                                            <?= hCommandeDetail(
                                                $ligne['nature']
                                            ) ?>
                                        </span>
                                    </td>

                                    <!-- Catégorie -->
                                    <td>
                                        <?= hCommandeDetail(
                                            $ligne['categorie']
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= (int) $ligne['quantite'] ?>
                                    </td>

                                    <td>
                                        <?= formatPrixCommande(
                                            $ligne['prix_unitaire']
                                        ) ?>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= formatPrixCommande(
                                                $ligne['total_ligne']
                                            ) ?>
                                        </strong>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <!-- Prescriptions par nature -->
    <div class="card mb-4">

        <div class="card-header">
            <h5 class="mb-0">
                Prescriptions par nature
            </h5>
        </div>

        <div class="card-body">

            <?php if (empty($natureCounts)): ?>

                <div class="alert alert-info mb-0">
                    Aucune prescription enregistrée.
                </div>

            <?php else: ?>

                <ul class="list-group list-group-flush">

                    <?php foreach ($natureCounts as $nature): ?>

                        <li class="list-group-item d-flex justify-content-between align-items-center">

                            <span>
                                <?= hCommandeDetail($nature['nature']) ?>
                            </span>

                            <span class="badge bg-info text-dark">
                                <?= (int) $nature['nombre_prescriptions'] ?>
                            </span>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

        </div>

    </div>


    <!-- Récapitulatif financier -->
    <div class="card">

        <div class="card-header">
            <h5 class="mb-0">
                Récapitulatif financier
            </h5>
        </div>

        <div class="card-body">

            <div class="d-flex justify-content-between mb-3">

                <span>
                    Nombre de prescriptions
                </span>

                <strong>
                    <?= count($lignes) ?>
                </strong>

            </div>

            <hr>

            <div class="d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    Total de la consultation
                </h5>

                <h3 class="text-success mb-0">

                    <?= formatPrixCommande(
                        $commande['total_commande']
                    ) ?>

                </h3>

            </div>

        </div>

    </div>


    <!-- Retour -->
    <div class="mt-4">

        <a href="/commandes" class="btn btn-outline-secondary">
            Retour à la liste
        </a>

    </div>

</div>