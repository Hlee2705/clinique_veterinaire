<?php

$h = function ($valeur): string {
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
};

// Chemin courant pour marquer le filtre de catégorie actif.
$cheminProduits = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Produits &amp; services</h1>
        <p class="page-sub">Ajoutez un produit ou un service et consultez le catalogue par catégorie.</p>
    </div>

</div>

<!-- Ajout d'un nouveau produit ou service -->
<form action="/products/save" method="post" class="card mb-4">

    <div class="card-header">
        <h5>Ajout d'un nouveau produit ou service</h5>
    </div>

    <div class="card-body">

        <div class="row g-3 align-items-end">

            <div class="col-md-5">
                <label for="nom_produit" class="form-label">Nom du produit ou du service</label>
                <input type="text" class="form-control" name="nom_produit" id="nom_produit" required>
            </div>

            <div class="col-md-3">
                <label for="id_categorie" class="form-label">Catégorie</label>
                <select class="form-select" name="id_categorie" id="id_categorie" required>
                    <?php foreach ($categories as $categorie) { ?>
                        <option value="<?= $h($categorie['id']) ?>"><?= $h($categorie['libelle']) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="col-md-2">
                <label for="prix" class="form-label">Prix</label>
                <input type="number" class="form-control" name="prix" id="prix" min="1" placeholder="ex: 10000" required>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Ajouter</button>
            </div>

        </div>

    </div>

</form>

<!-- Liste des produits -->
<ul class="chip-list">
    <li>
        <a href="/products" class="<?= $cheminProduits === '/products' ? 'active' : '' ?>">Tous</a>
    </li>
    <?php foreach ($categories as $categorie) { ?>
        <li>
            <a
                href="/products/categorie/<?= $h($categorie['id']) ?>"
                class="<?= $cheminProduits === '/products/categorie/' . $categorie['id'] ? 'active' : '' ?>">
                <?= $h($categorie['libelle']) ?>
            </a>
        </li>
    <?php } ?>
</ul>

<div class="card">

    <div class="card-header">
        <h5>Liste des produits</h5>
    </div>

    <?php if (empty($products)) { ?>

        <div class="empty-state">Aucun produit trouvé.</div>

    <?php } else { ?>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>Nom du produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($products as $product) { ?>
                        <tr>
                            <td><strong><?= $h($product['nom_produit']) ?></strong></td>
                            <td><?= $h($product['categorie']) ?></td>
                            <td><?= $h($product['prix']) ?></td>
                            <td class="table-actions">
                                <a href="modifier.php?id=1" class="btn btn-outline-secondary btn-sm">Modifier</a>
                                <a href="supprimer.php?id=1" class="btn btn-outline-danger btn-sm">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>

            </table>

        </div>

    <?php } ?>

</div>
