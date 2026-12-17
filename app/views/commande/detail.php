<?php

if (!function_exists('hCommandeDetail')) {
    function hCommandeDetail($value): string
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

if (!function_exists('formatPrixCommande')) {
    function formatPrixCommande($prix): string
    {
        return number_format(
            (float) $prix,
            2,
            ',',
            ' '
        ) . ' Ar';
    }
}

?>

<!-- En-tête -->
<div class="page-head">

    <div>
        <h1 class="page-title">Fiche de consultation</h1>

        <p class="page-sub">
            Consultation #<?= (int) $commande['id'] ?>
        </p>
    </div>

    <div class="page-actions">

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


<div class="stack">

    <!-- Informations générales -->
    <div class="card">

        <div class="card-header">
            <h5>Informations générales</h5>
        </div>

        <div class="card-body">

            <dl class="info-grid">

                <div class="info-item">
                    <dt>Numéro de consultation</dt>
                    <dd>#<?= (int) $commande['id'] ?></dd>
                </div>

                <div class="info-item">
                    <dt>Date de consultation</dt>
                    <dd>
                        <?= hCommandeDetail(
                            date(
                                'd/m/Y à H:i',
                                strtotime($commande['date'])
                            )
                        ) ?>
                    </dd>
                </div>

                <div class="info-item">
                    <dt>Client</dt>
                    <dd>
                        <?= hCommandeDetail(
                            $commande['nom'] . ' ' . $commande['prenom']
                        ) ?>
                        <br>
                        <span class="text-muted">
                            <?= hCommandeDetail($commande['email']) ?>
                        </span>
                    </dd>
                </div>

                <div class="info-item">
                    <dt>Animal concerné</dt>
                    <dd>
                        <?= hCommandeDetail($commande['animal']) ?>
                        <br>
                        <span class="text-muted">
                            Identifiant animal :
                            #<?= (int) $commande['id_animal'] ?>
                        </span>
                    </dd>
                </div>

            </dl>

        </div>

    </div>


    <!-- Prescriptions -->
    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5>Prescriptions</h5>

            <span class="badge bg-info text-dark">
                <?= count($lignes) ?>
                prescription(s)
            </span>

        </div>

        <?php if (empty($lignes)): ?>

            <div class="empty-state">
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


    <!-- Prescriptions par nature -->
    <div class="card">

        <div class="card-header">
            <h5>Prescriptions par nature</h5>
        </div>

        <?php if (empty($natureCounts)): ?>

            <div class="empty-state">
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


    <!-- Récapitulatif financier -->
    <div class="card">

        <div class="card-header">
            <h5>Récapitulatif financier</h5>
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

            <hr class="my-3">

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

</div>


<!-- Retour -->
<div class="mt-4">

    <a href="/commandes" class="btn btn-outline-secondary">
        Retour à la liste
    </a>

</div>
