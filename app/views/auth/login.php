<div class="auth-card">

    <div class="auth-head">

        <span class="auth-logo">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="5" cy="10" r="2" />
                <circle cx="9" cy="5" r="2" />
                <circle cx="15" cy="5" r="2" />
                <circle cx="19" cy="10" r="2" />
                <path d="M12 12c-3 0-6 3.5-6 6 0 1.7 1.3 2.5 3 2.5 1 0 2-.5 3-.5s2 .5 3 .5c1.7 0 3-.8 3-2.5 0-2.5-3-6-6-6z" />
            </svg>
        </span>

        <h1>Connexion</h1>
        <p>Clinique vétérinaire</p>

    </div>

    <div class="auth-body-inner">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <form action="/login" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars(Csrf::generateToken(), ENT_QUOTES, 'UTF-8') ?>">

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
                    value="<?= htmlspecialchars($email ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    required
                    autofocus>

            </div>

            <!-- Mot de passe -->
            <div class="mb-4">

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

        <p class="auth-links mb-0">
            Vous n'avez pas encore de compte ?
            <a href="/register">Créer un compte</a>
        </p>

    </div>

</div>
