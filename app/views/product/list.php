<!DOCTYPE html>

<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des produits</title>
</head>

<body>
    <main>
        <header>
            <div>
                <h1>Liste des produits Produits</h1>
            </div>

            <a href="ajouter.php">+ Ajouter un produit</a>
        </header>

        <section>
            <h2>Liste des produits</h2>

            <ul>
                <li><a href="/products">Tous</a></li>
                <?php foreach ($categories as $categorie) { ?>
                    <li>
                        <a href="/products/categorie/<?= $categorie['id'] ?>"><?= $categorie['libelle'] ?></a>
                    </li>
                <?php } ?>
            </ul>

            <table>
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
                            <td><?= $product['nom_produit'] ?></td>
                            <td><?= $product['categorie'] ?></td>
                            <td><?= $product['prix'] ?></td>
                            <td>
                                <a href="modifier.php?id=1">Modifier</a>
                                <a href="supprimer.php?id=1">Supprimer</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>
    </main>
</body>

</html>