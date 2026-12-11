<?php

function hCommandeCreate($value): string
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
            'id_produit' => '',
            'quantite' => 1,
            'prix' => ''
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

$indexInitial = max(array_keys($valeursLignes)) + 1;
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Clinique vétérinaire</title>

    <!-- Bootstrap -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <!-- Notre design -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<div class="container">

    <div class="mb-4">
        <a href="/commandes" class="btn btn-outline-secondary btn-sm">
            ← Retour aux consultations
        </a>

        <h2 class="mt-3">Nouvelle consultation</h2>
        <p>Renseignez les informations de la consultation et ses prescriptions.</p>
    </div>

    <?php if (!empty($errors['general'])): ?>

        <div class="alert alert-danger">
            <?= hCommandeCreate($errors['general']) ?>
        </div>

    <?php endif; ?>

    <form
        id="commandeForm"
        action="/commandes/nouvelle"
        method="POST">

        <input
            type="hidden"
            name="submission_token"
            value="<?= hCommandeCreate($token) ?>">

        <!-- Informations de la commande -->
        <div class="card mb-4">

            <div class="card-header">
                <h5 class="mb-0">Informations de la consultation</h5>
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

                            <option value="">Sélectionner un client</option>

                            <?php foreach ($clients as $client): ?>

                                <option
                                    value="<?= (int) $client['id'] ?>"
                                    <?= (string) ($values['id_utilisateur'] ?? '') === (string) $client['id'] ? 'selected' : '' ?>>
                                    <?= hCommandeCreate(
                                        $client['nom'] . ' ' . $client['prenom']
                                    ) ?>
                                    (<?= hCommandeCreate($client['email']) ?>)
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (!empty($errors['id_utilisateur'])): ?>
                            <div class="text-danger small mt-1">
                                <?= hCommandeCreate($errors['id_utilisateur']) ?>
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

                            <option value="">Sélectionner un animal</option>

                            <?php foreach ($animaux as $animal): ?>

                                <option
                                    value="<?= (int) $animal['id'] ?>"
                                    <?= (string) ($values['id_animal'] ?? '') === (string) $animal['id'] ? 'selected' : '' ?>>
                                    <?= hCommandeCreate($animal['nom']) ?>
                                    - <?= hCommandeCreate($animal['espece']) ?>
                                    (<?= hCommandeCreate($animal['race']) ?>)
                                </option>

                            <?php endforeach; ?>

                        </select>

                        <?php if (!empty($errors['id_animal'])): ?>
                            <div class="text-danger small mt-1">
                                <?= hCommandeCreate($errors['id_animal']) ?>
                            </div>
                        <?php endif; ?>

                        <div id="animalMessage" class="form-text">
                            Sélectionnez d'abord un client.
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
                            value="<?= hCommandeCreate($values['date'] ?? '') ?>"
                            min="2000-01-01T00:00"
                            max="<?= date('Y-m-d\TH:i') ?>"
                            required>

                        <?php if (!empty($errors['date'])): ?>
                            <div class="text-danger small mt-1">
                                <?= hCommandeCreate($errors['date']) ?>
                            </div>
                        <?php endif; ?>

                    </div>

                </div>

            </div>

        </div>

        <!-- Prescriptions -->
        <div class="card mb-4">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h5 class="mb-0">Prescriptions</h5>

                <button
                    type="button"
                    id="addLine"
                    class="btn btn-outline-primary btn-sm">
                    + Ajouter une ligne
                </button>

            </div>

            <div class="card-body">

                <?php if (!empty($errors['lignes']) && is_string($errors['lignes'])): ?>

                    <div class="alert alert-danger">
                        <?= hCommandeCreate($errors['lignes']) ?>
                    </div>

                <?php endif; ?>

                <div id="lignesContainer">

                    <?php foreach ($valeursLignes as $index => $ligne): ?>

                        <div class="row g-3 align-items-end prescription-row mb-3">

                            <!-- Produit / service -->
                            <div class="col-md-5">

                                <label class="form-label">
                                    Produit ou service <span class="text-danger">*</span>
                                </label>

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
                                            data-prix="<?= hCommandeCreate($produit['prix']) ?>"
                                            <?= (string) ($ligne['id_produit'] ?? '') === (string) $produit['id'] ? 'selected' : '' ?>>
                                            [<?= hCommandeCreate($produit['nature']) ?> -
                                            <?= hCommandeCreate($produit['categorie']) ?>]
                                            <?= hCommandeCreate($produit['nom_produit']) ?>
                                            (<?= number_format((float) $produit['prix'], 2, ',', ' ') ?>)
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                                <?php if (!empty($ligneErrors[$index]['id_produit'])): ?>
                                    <div class="text-danger small mt-1">
                                        <?= hCommandeCreate($ligneErrors[$index]['id_produit']) ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                            <!-- Quantité -->
                            <div class="col-md-2">

                                <label class="form-label">
                                    Quantité <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="lignes[<?= (int) $index ?>][quantite]"
                                    class="form-control"
                                    value="<?= hCommandeCreate($ligne['quantite'] ?? 1) ?>"
                                    min="1"
                                    max="9999"
                                    step="1"
                                    required>

                                <?php if (!empty($ligneErrors[$index]['prix'])): ?>
                                    <div class="text-danger small mt-1">
                                        <?= hCommandeCreate($ligneErrors[$index]['prix']) ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                            <!-- Prix -->
                            <div class="col-md-3">

                                <label class="form-label">
                                    Prix unitaire
                                </label>

                                <input
                                    type="number"
                                    name="lignes[<?= (int) $index ?>][prix]"
                                    class="form-control"
                                    value="<?= hCommandeCreate($ligne['prix'] ?? '') ?>"
                                    placeholder="Prix du catalogue si vide"
                                    min="0"
                                    max="999999999.99"
                                    step="0.01">

                                <?php if (!empty($ligneErrors[$index]['prix'])): ?>
                                    <div class="text-danger small mt-1">
                                        <?= hCommandeCreate($ligneErrors[$index]['prix']) ?>
                                    </div>
                                <?php endif; ?>

                            </div>

                            <!-- Suppression -->
                            <div class="col-md-2">

                                <button
                                    type="button"
                                    class="btn btn-outline-danger removeLine w-100">
                                    Supprimer
                                </button>

                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="form-text mt-3">
                    Laissez le prix vide pour utiliser automatiquement le prix enregistré dans le catalogue.
                </div>

            </div>

        </div>

        <!-- Boutons -->
        <div class="d-flex justify-content-end gap-2 mb-5">

            <a href="/commandes" class="btn btn-outline-secondary">
                Annuler
            </a>

            <button
                type="submit"
                id="submitCommande"
                class="btn btn-primary">
                Enregistrer la consultation
            </button>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        const form = document.getElementById('commandeForm');
        const clientSelect = document.getElementById('id_utilisateur');
        const animalSelect = document.getElementById('id_animal');
        const animalMessage = document.getElementById('animalMessage');
        const lignesContainer = document.getElementById('lignesContainer');
        const addLineButton = document.getElementById('addLine');
        const submitButton = document.getElementById('submitCommande');

        const catalogue = <?= $catalogueJSON ?: '[]' ?>;

        let index = <?= (int) $indexInitial ?>;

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

            const row = document.createElement('div');

            row.className = 'row g-3 align-items-end prescription-row mb-3';

            row.innerHTML = `
                <div class="col-md-5">
                    <label class="form-label">
                        Produit ou service <span class="text-danger">*</span>
                    </label>
                    <select
                        name="lignes[${index}][id_produit]"
                        class="form-select produit-select"
                        required
                    ></select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">
                        Quantité <span class="text-danger">*</span>
                    </label>
                    <input
                        type="number"
                        name="lignes[${index}][quantite]"
                        class="form-control"
                        value="1"
                        min="1"
                        max="9999"
                        step="1"
                        required
                    >
                </div>

                <div class="col-md-3">
                    <label class="form-label">Prix unitaire</label>
                    <input
                        type="number"
                        name="lignes[${index}][prix]"
                        class="form-control"
                        placeholder="Prix du catalogue si vide"
                        min="0"
                        max="999999999.99"
                        step="0.01"
                    >
                </div>

                <div class="col-md-2">
                    <button
                        type="button"
                        class="btn btn-outline-danger removeLine w-100"
                    >
                        Supprimer
                    </button>
                </div>
            `;

            const select = row.querySelector('.produit-select');

            createProductOptions(select);

            lignesContainer.appendChild(row);

            index++;
        }

        /**
         * Ajouter une ligne.
         */
        addLineButton.addEventListener('click', addLine);

        /**
         * Supprimer une ligne.
         *
         * On garde toujours au moins une prescription.
         */
        lignesContainer.addEventListener('click', function(event) {

            const button = event.target.closest('.removeLine');

            if (!button) {
                return;
            }

            const rows = lignesContainer.querySelectorAll('.prescription-row');

            if (rows.length <= 1) {
                alert('Une consultation doit contenir au moins une prescription.');
                return;
            }

            button.closest('.prescription-row').remove();
        });

        /**
         * Récupérer les animaux du client sélectionné.
         */
        clientSelect.addEventListener('change', async function() {

            const idClient = this.value;

            animalSelect.innerHTML = '<option value="">Chargement...</option>';
            animalSelect.disabled = true;

            if (!idClient) {
                animalSelect.innerHTML = '<option value="">Sélectionner un animal</option>';
                animalSelect.disabled = false;
                animalMessage.textContent = 'Sélectionnez d’abord un client.';
                return;
            }

            try {

                const response = await fetch(
                    `/api/clients/${encodeURIComponent(idClient)}/animaux`
                );

                if (!response.ok) {
                    throw new Error('Impossible de récupérer les animaux.');
                }

                const animaux = await response.json();

                animalSelect.innerHTML = '<option value="">Sélectionner un animal</option>';

                if (animaux.length === 0) {

                    animalMessage.textContent = 'Ce client ne possède aucun animal enregistré.';

                } else {

                    animaux.forEach(function(animal) {

                        const option = document.createElement('option');

                        option.value = animal.id;

                        option.textContent =
                            `${animal.nom} - ${animal.espece} (${animal.race})`;

                        animalSelect.appendChild(option);
                    });

                    animalMessage.textContent = `${animaux.length} animal(aux) trouvé(s).`;
                }

            } catch (error) {

                animalSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                animalMessage.textContent = error.message;

            } finally {

                animalSelect.disabled = false;
            }
        });

        /**
         * Éviter plusieurs soumissions du formulaire.
         *
         * Le jeton vérifié côté serveur assure la protection
         * même si JavaScript est désactivé ou contourné.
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

    });
</script>