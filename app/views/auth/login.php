<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Clinique vétérinaire</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">

        <div class="row justify-content-center">

            <div class="col-md-5">

                <div class="card shadow">

                    <div class="card-header text-center">
                        <h3>Connexion</h3>
                    </div>

                    <div class="card-body">

                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger">
                                <?= htmlspecialchars($error) ?>
                            </div>
                        <?php endif; ?>

                        <form action="/login" method="POST">
                            <input
                                type="hidden"
                                name="csrf_token"
                                value="<?= htmlspecialchars(Csrf::generateToken()) ?>">

                            <!-- Adresse email -->
                            <div class="mb-3">

                                <label for="email" class="form-label">
                                    Adresse email
                                </label>

                                <input
                                    type="email"
                                    class="form-control"
                                    id="email"
                                    name="email"
                                    value="<?= htmlspecialchars($email ?? '') ?>"
                                    required>

                            </div>

                            <!-- Mot de passe -->
                            <div class="mb-3">

                                <label for="password" class="form-label">
                                    Mot de passe
                                </label>

                                <input
                                    type="password"
                                    class="form-control"
                                    id="password"
                                    name="password"
                                    required>

                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Se connecter
                            </button>

                        </form>

                        <div class="text-center mt-3">

                            <p>
                                Vous n'avez pas encore de compte ?
                                <a href="/register">Créer un compte</a>
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</body>

</html>