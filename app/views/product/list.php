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

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom du produit</th>
                        <th>Catégorie</th>
                        <th>Prix</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Ordinateur portable</td>
                        <td>Informatique</td>
                        <td>2 500 000 Ar</td>
                        <td>
                            <a href="modifier.php?id=1">Modifier</a>
                            <a href="supprimer.php?id=1">Supprimer</a>
                        </td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Souris sans fil</td>
                        <td>Accessoires</td>
                        <td>45 000 Ar</td>
                        <td>
                            <a href="modifier.php?id=2">Modifier</a>
                            <a href="supprimer.php?id=2">Supprimer</a>
                        </td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Clavier mécanique</td>
                        <td>Accessoires</td>
                        <td>120 000 Ar</td>
                        <td>
                            <a href="modifier.php?id=3">Modifier</a>
                            <a href="supprimer.php?id=3">Supprimer</a>
                        </td>
                    </tr>

                    <tr>
                        <td>4</td>
                        <td>Écran 24 pouces</td>
                        <td>Informatique</td>
                        <td>650 000 Ar</td>
                        <td>
                            <a href="modifier.php?id=4">Modifier</a>
                            <a href="supprimer.php?id=4">Supprimer</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </section>
    </main>
</body>

</html>