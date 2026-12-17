<div class="page-head">

    <div>
        <h1 class="page-title">Mon profil</h1>
        <p class="page-sub">Vos informations personnelles.</p>
    </div>

    <div class="page-actions">
        <a href="/profil/modifier" class="btn btn-primary">Modifier mon profil</a>
        <a href="/" class="btn btn-outline-secondary">Retour à l'accueil</a>
    </div>

</div>

<div class="card">

    <div class="card-header">
        <h5>Informations personnelles</h5>
    </div>

    <div class="card-body">

        <dl class="info-grid">

            <div class="info-item">
                <dt>Nom</dt>
                <dd><?= htmlspecialchars($user['nom'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="info-item">
                <dt>Prénom</dt>
                <dd><?= htmlspecialchars($user['prenom'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="info-item">
                <dt>Email</dt>
                <dd><?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="info-item">
                <dt>Adresse</dt>
                <dd><?= htmlspecialchars($user['adresse'] ?? 'Non renseignée', ENT_QUOTES, 'UTF-8') ?></dd>
            </div>

            <div class="info-item">
                <dt>Rôle</dt>
                <dd>
                    <span class="badge badge-accent">
                        <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
                    </span>
                </dd>
            </div>

        </dl>

    </div>

</div>
