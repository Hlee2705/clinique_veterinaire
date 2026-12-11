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
            <p>Produit</p>
        </header>
        <div>
            <div>
                <h1>Ajout d'un nouveau produit ou Service</h1>
            </div>
            <form action="/products/save" method="post">
                <label for="nom_produit">Nom du produit ou du service</label>
                <input type="text" name="nom_produit" id="nom_produit" required>
                <label for="id_categorie">Ajout d'un.e nouveau.elle</label>
                <select name="id_categorie" id="id_categorie" required>
                    <?php foreach ($categories as $categorie) { ?>
                        <option value="<?= $categorie['id'] ?>"><?= $categorie['libelle'] ?></option>
                    <?php } ?>
                </select>
                <label for="prix">Prix</label>
                <input type="number" name="prix" id="prix" min="1" placeholder="ex: 10000" required>
                <button type="submit">Ajouter</button>
            </form>
        </div>
        <div>
            <h1>Liste des produits Produits</h1>
        </div>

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