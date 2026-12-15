<?php

function hCommandeEdit($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$valeursLignes = $values['lignes'] ?? [];

$ligneErrors = is_array($errors['lignes'] ?? null)
    ? $errors['lignes']
    : [];

if (empty($valeursLignes)) {
    $valeursLignes = [
        [
            'id_ligne' => '',
            'id_produit' => '',
            'quantite' => 1,
            'prix_unitaire' => ''
        ]
    ];
}

// Construire le catalogue pour JavaScript.
$catalogueJS = [];

foreach ($catalogue as $produit) {
    $catalogueJS[] = [
        'id' => (int) $produit['id'],
        'nom' => $produit['nom_produit'],
        'prix' => (float) $produit['prix'],
        'categorie' => $produit['categorie'],
        'nature' => $produit['nature']
    ];
}

$catalogueJSON = json_encode(
    $catalogueJS,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP
);

$indexInitial = empty($valeursLignes)
    ? 0
    : max(array_keys($valeursLignes)) + 1;

?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        Modifier la consultation #<?= (int) $idCommande ?>
        - Clinique vétérinaire
    </title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Notre design -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<div class="container">

    <!-- En-tête -->
    <div class="mb-4">

        <a
            href="/commandes/<?= (int) $idCommande ?>"
            class="btn btn-outline-secondary btn-sm">
            ← Retour à la fiche
        </a>

        <h2 class="mt-3">
            Modifier la consultation #<?= (int) $idCommande ?>
        </h2>

        <p>
            Modifiez les informations de la consultation et ses prescriptions.
        </p>

    </div>

    <!-- Erreur générale -->
    <?php if (!empty($errors['general'])): ?>

        <div class="alert alert-danger">
            <?= hCommandeEdit($errors['general']) ?>
        </div>

    <?php endif; ?>

    <form
        id="commandeForm"
        action="/commandes/modifier/<?= (int) $idCommande ?>"
        method="POST">

        <input
            type="hidden"
            name="submission_token"
            value="<?= hCommandeEdit($token) ?>">

        <!-- ========================================= -->
        <!-- INFORMATIONS DE LA CONSULTATION           -->
        <!-- ========================================= -->

        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">
                    Informations de la consultation
                </h5>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <!-- Client -->
                    <div class="col-md-6">

                        <label for="id_utilisateur" class="form-label">
                            Client <span class="text-danger">*</span>
                        </label>

                        <select
                            name="id_utilisateur"
                            id="id_utilisateur"
                            class="form-select"
                            required>

                            <option value="">
                                Sélectionner un client
                            </option>

                            <?php foreach ($clients as $client): ?>

                                <option
                                    value="<?= (int) $client['id'] ?>"
                                    <?= (string) ($values['id_utilisateur'] ?? '') === (string) $client['id'] ? 'selected' : '' ?>>

                                    <?= hCommandeEdit(
                                        $client['nom'] . ' ' . $client['prenom']
                                    ) ?>

                                    (<?= hCommandeEdit($client['email']) ?>)

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (!empty($errors['id_utilisateur'])): ?>

                            <div class="text-danger small mt-1">
                                <?= hCommandeEdit($errors['id_utilisateur']) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                    <!-- Animal -->
                    <div class="col-md-6">

                        <label for="id_animal" class="form-label">
                            Animal <span class="text-danger">*</span>
                        </label>

                        <select
                            name="id_animal"
                            id="id_animal"
                            class="form-select"
                            required>

                            <option value="">
                                Sélectionner un animal
                            </option>

                            <?php foreach ($animaux as $animal): ?>

                                <option
                                    value="<?= (int) $animal['id'] ?>"
                                    <?= (string) ($values['id_animal'] ?? '') === (string) $animal['id'] ? 'selected' : '' ?>>

                                    <?= hCommandeEdit($animal['nom']) ?>
                                    - <?= hCommandeEdit($animal['espece']) ?>
                                    (<?= hCommandeEdit($animal['race']) ?>)

                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (!empty($errors['id_animal'])): ?>

                            <div class="text-danger small mt-1">
                                <?= hCommandeEdit($errors['id_animal']) ?>
                            </div>

                        <?php endif; ?>

                        <div id="animalMessage" class="form-text">
                            Les animaux affichés appartiennent au client sélectionné.
                        </div>

                    </div>

                    <!-- Date -->
                    <div class="col-md-6">

                        <label for="date" class="form-label">
                            Date et heure <span class="text-danger">*</span>
                        </label>

                        <input
                            type="datetime-local"
                            name="date"
                            id="date"
                            class="form-control"
                            value="<?= hCommandeEdit($values['date'] ?? '') ?>"
                            min="2000-01-01T00:00"
                            max="<?= date('Y-m-d\TH:i') ?>"
                            required>

                        <?php if (!empty($errors['date'])): ?>

                            <div class="text-danger small mt-1">
                                <?= hCommandeEdit($errors['date']) ?>
                            </div>

                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

        <!-- ========================================= -->
        <!-- PRESCRIPTIONS                             -->
        <!-- ========================================= -->

        <div class="card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    Prescriptions
                </h5>

                <button
                    type="button"
                    id="addLine"
                    class="btn btn-outline-primary btn-sm">

                    + Ajouter une ligne

                </button>

            </div>

            <div class="card-body">

                <!-- Erreurs générales des prescriptions -->
                <?php if (!empty($errors['lignes']) && is_string($errors['lignes'])): ?>

                    <div class="alert alert-danger">
                        <?= hCommandeEdit($errors['lignes']) ?>
                    </div>

                <?php endif; ?>

                <div class="table-responsive">

                    <table class="table align-middle mb-0">

                        <thead>

                            <tr>

                                <th style="width: 45%">
                                    Produit ou service <span class="text-danger">*</span>
                                </th>

                                <th style="width: 15%">
                                    Quantité <span class="text-danger">*</span>
                                </th>

                                <th style="width: 25%">
                                    Prix unitaire (facultatif)
                                </th>

                                <th style="width: 15%"></th>

                            </tr>

                        </thead>

                        <tbody id="lignesContainer">

                            <?php foreach ($valeursLignes as $index => $ligne): ?>

                                <tr class="prescription-row">

                                    <!-- Produit -->
                                    <td>

                                        <input
                                            type="hidden"
                                            name="lignes[<?= (int) $index ?>][id_ligne]"
                                            value="<?= hCommandeEdit($ligne['id_ligne'] ?? '') ?>">

                                        <select
                                            name="lignes[<?= (int) $index ?>][id_produit]"
                                            class="form-select produit-select"
                                            required>

                                            <option value="">
                                                Sélectionner un produit ou service
                                            </option>

                                            <?php foreach ($catalogue as $produit): ?>

                                                <option
                                                    value="<?= (int) $produit['id'] ?>"
                                                    data-prix="<?= hCommandeEdit($produit['prix']) ?>"
                                                    <?= (string) ($ligne['id_produit'] ?? '') === (string) $produit['id'] ? 'selected' : '' ?>>

                                                    [<?= hCommandeEdit($produit['nature']) ?> -
                                                    <?= hCommandeEdit($produit['categorie']) ?>]

                                                    <?= hCommandeEdit($produit['nom_produit']) ?>

                                                    (<?= number_format(
                                                            (float) $produit['prix'],
                                                            2,
                                                            ',',
                                                            ' '
                                                        ) ?>)

                                                </option>

                                            <?php endforeach; ?>

                                        </select>

                                        <?php if (!empty($ligneErrors[$index]['id_produit'])): ?>

                                            <div class="text-danger small mt-1">
                                                <?= hCommandeEdit($ligneErrors[$index]['id_produit']) ?>
                                            </div>

                                        <?php endif; ?>

                                        <?php if (!empty($ligneErrors[$index]['general'])): ?>

                                            <div class="text-danger small mt-1">
                                                <?= hCommandeEdit($ligneErrors[$index]['general']) ?>
                                            </div>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Quantité -->
                                    <td>

                                        <input
                                            type="number"
                                            name="lignes[<?= (int) $index ?>][quantite]"
                                            class="form-control"
                                            value="<?= hCommandeEdit($ligne['quantite'] ?? 1) ?>"
                                            min="1"
                                            max="9999"
                                            step="1"
                                            required>

                                        <?php if (!empty($ligneErrors[$index]['quantite'])): ?>

                                            <div class="text-danger small mt-1">
                                                <?= hCommandeEdit($ligneErrors[$index]['quantite']) ?>
                                            </div>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Prix -->
                                    <td>

                                        <input
                                            type="number"
                                            name="lignes[<?= (int) $index ?>][prix_unitaire]"
                                            class="form-control"
                                            value="<?= hCommandeEdit($ligne['prix_unitaire'] ?? '') ?>"
                                            placeholder="Prix du catalogue si vide"
                                            min="0"
                                            max="999999999.99"
                                            step="0.01">

                                        <?php if (!empty($ligneErrors[$index]['prix_unitaire'])): ?>

                                            <div class="text-danger small mt-1">
                                                <?= hCommandeEdit($ligneErrors[$index]['prix_unitaire']) ?>
                                            </div>

                                        <?php endif; ?>

                                    </td>

                                    <!-- Suppression -->
                                    <td>

                                        <button
                                            type="button"
                                            class="btn btn-outline-danger btn-sm removeLine w-100">

                                            Supprimer

                                        </button>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <div class="form-text mt-3">

                    Laissez le prix vide pour utiliser automatiquement le prix enregistré dans le catalogue.

                    Une ligne supprimée ici est retirée de la consultation à l'enregistrement.

                </div>

            </div>

        </div>

        <!-- ========================================= -->
        <!-- BOUTONS                                   -->
        <!-- ========================================= -->

        <div class="d-flex justify-content-end gap-2 mb-5">

            <a
                href="/commandes/<?= (int) $idCommande ?>"
                class="btn btn-outline-secondary">

                Annuler

            </a>

            <button
                type="submit"
                id="submitCommande"
                class="btn btn-primary">

                Enregistrer les modifications

            </button>

        </div>

    </form>

</div>

<script>
    alert("TEST JAVASCRIPT");
    console.log("JavaScript fonctionne");
    (function() {

        'use strict';

        /**
         * Initialisation de la page.
         *
         * Fonctionne aussi lorsque le document est déjà chargé.
         */
        function initCommandeEdit() {

            console.log('Initialisation de la page de modification.');

            const form = document.getElementById('commandeForm');
            const clientSelect = document.getElementById('id_utilisateur');
            const animalSelect = document.getElementById('id_animal');
            const animalMessage = document.getElementById('animalMessage');
            const lignesContainer = document.getElementById('lignesContainer');
            const addLineButton = document.getElementById('addLine');
            const submitButton = document.getElementById('submitCommande');

            // Vérifier les éléments indispensables.
            if (
                !form ||
                !clientSelect ||
                !animalSelect ||
                !animalMessage ||
                !lignesContainer ||
                !addLineButton ||
                !submitButton
            ) {
                console.error(
                    'Erreur : certains éléments HTML sont introuvables.', {
                        form,
                        clientSelect,
                        animalSelect,
                        animalMessage,
                        lignesContainer,
                        addLineButton,
                        submitButton
                    }
                );

                return;
            }

            // Catalogue des produits.
            const catalogue = <?= $catalogueJSON ?: '[]' ?>;

            // Index des nouvelles lignes.
            let index = <?= (int) $indexInitial ?>;

            console.log('Catalogue chargé :', catalogue.length, 'produit(s).');

            /**
             * Créer les options du catalogue.
             */
            function createProductOptions(select) {

                const placeholder = document.createElement('option');

                placeholder.value = '';
                placeholder.textContent = 'Sélectionner un produit ou service';

                select.appendChild(placeholder);

                catalogue.forEach(function(produit) {

                    const option = document.createElement('option');

                    option.value = produit.id;
                    option.dataset.prix = produit.prix;

                    option.textContent =
                        `[${produit.nature} - ${produit.categorie}] ` +
                        `${produit.nom} (${Number(produit.prix).toFixed(2)})`;

                    select.appendChild(option);

                });

            }

            /**
             * Ajouter une nouvelle ligne de prescription.
             */
            function addLine() {

                console.log('Ajout d’une nouvelle ligne.');

                const currentIndex = index++;

                const row = document.createElement('tr');

                row.className = 'prescription-row';

                // -----------------------------------------
                // Produit ou service
                // -----------------------------------------

                const tdProduit = document.createElement('td');

                // Identifiant de la ligne existante.
                const idLigne = document.createElement('input');

                idLigne.type = 'hidden';
                idLigne.name = `lignes[${currentIndex}][id_ligne]`;
                idLigne.value = '';

                tdProduit.appendChild(idLigne);

                // Sélection du produit.
                const select = document.createElement('select');

                select.name = `lignes[${currentIndex}][id_produit]`;
                select.className = 'form-select produit-select';
                select.required = true;

                createProductOptions(select);

                tdProduit.appendChild(select);

                // -----------------------------------------
                // Quantité
                // -----------------------------------------

                const tdQuantite = document.createElement('td');

                const quantite = document.createElement('input');

                quantite.type = 'number';
                quantite.name = `lignes[${currentIndex}][quantite]`;
                quantite.className = 'form-control';
                quantite.value = '1';
                quantite.min = '1';
                quantite.max = '9999';
                quantite.step = '1';
                quantite.required = true;

                tdQuantite.appendChild(quantite);

                // -----------------------------------------
                // Prix unitaire
                // -----------------------------------------

                const tdPrix = document.createElement('td');

                const prix = document.createElement('input');

                prix.type = 'number';
                prix.name = `lignes[${currentIndex}][prix_unitaire]`;
                prix.className = 'form-control';
                prix.placeholder = 'Prix du catalogue si vide';
                prix.min = '0';
                prix.max = '999999999.99';
                prix.step = '0.01';

                tdPrix.appendChild(prix);

                // -----------------------------------------
                // Suppression
                // -----------------------------------------

                const tdAction = document.createElement('td');

                const bouton = document.createElement('button');

                bouton.type = 'button';
                bouton.className =
                    'btn btn-outline-danger btn-sm removeLine w-100';

                bouton.textContent = 'Supprimer';

                tdAction.appendChild(bouton);

                // -----------------------------------------
                // Assemblage de la ligne
                // -----------------------------------------

                row.append(
                    tdProduit,
                    tdQuantite,
                    tdPrix,
                    tdAction
                );

                lignesContainer.appendChild(row);

                console.log('Nouvelle ligne ajoutée :', currentIndex);

            }

            /**
             * Événement : ajouter une ligne.
             */
            addLineButton.addEventListener('click', function(event) {

                event.preventDefault();

                console.log("Ca marche!");

                addLine();

            });

            /**
             * Événement : supprimer une ligne.
             *
             * La délégation permet de gérer également
             * les boutons créés dynamiquement.
             */
            lignesContainer.addEventListener('click', function(event) {

                const button = event.target.closest('.removeLine');

                if (!button) {
                    return;
                }

                const rows = lignesContainer.querySelectorAll('.prescription-row');

                if (rows.length <= 1) {

                    alert(
                        'Une consultation doit contenir au moins une prescription.'
                    );

                    return;
                }

                const row = button.closest('.prescription-row');

                if (row) {
                    row.remove();
                }

                console.log('Ligne supprimée.');

            });

            /**
             * Récupérer les animaux du client sélectionné.
             */
            clientSelect.addEventListener('change', async function() {

                const idClient = this.value;

                animalSelect.innerHTML =
                    '<option value="">Chargement...</option>';

                animalSelect.disabled = true;

                if (!idClient) {

                    animalSelect.innerHTML =
                        '<option value="">Sélectionner un animal</option>';

                    animalSelect.disabled = false;

                    animalMessage.textContent =
                        'Sélectionnez d’abord un client.';

                    return;
                }

                try {

                    const response = await fetch(
                        `/api/clients/${encodeURIComponent(idClient)}/animaux`
                    );

                    if (!response.ok) {
                        throw new Error(
                            'Impossible de récupérer les animaux.'
                        );
                    }

                    const animaux = await response.json();

                    animalSelect.innerHTML =
                        '<option value="">Sélectionner un animal</option>';

                    if (!Array.isArray(animaux)) {
                        throw new Error('Réponse API invalide.');
                    }

                    if (animaux.length === 0) {

                        animalMessage.textContent =
                            'Ce client ne possède aucun animal enregistré.';

                    } else {

                        animaux.forEach(function(animal) {

                            const option = document.createElement('option');

                            option.value = animal.id;

                            option.textContent =
                                `${animal.nom} - ${animal.espece} (${animal.race})`;

                            animalSelect.appendChild(option);

                        });

                        animalMessage.textContent =
                            `${animaux.length} animal(aux) trouvé(s).`;

                    }

                } catch (error) {

                    console.error('Erreur de chargement des animaux :', error);

                    animalSelect.innerHTML =
                        '<option value="">Erreur de chargement</option>';

                    animalMessage.textContent = error.message;

                } finally {

                    animalSelect.disabled = false;

                }

            });

            /**
             * Événement : soumission du formulaire.
             *
             * Évite les doubles soumissions.
             */
            form.addEventListener('submit', function(event) {

                if (!form.checkValidity()) {
                    return;
                }

                if (form.dataset.submitting === 'true') {

                    event.preventDefault();

                    return;
                }

                form.dataset.submitting = 'true';

                submitButton.disabled = true;

                submitButton.textContent = 'Enregistrement...';

            });

            console.log('Tous les événements ont été initialisés.');

        }

        /**
         * Détecter si le DOM est déjà chargé.
         */
        if (document.readyState === 'loading') {

            document.addEventListener(
                'DOMContentLoaded',
                initCommandeEdit, {
                    once: true
                }
            );

        } else {

            initCommandeEdit();

        }

    })();
</script>