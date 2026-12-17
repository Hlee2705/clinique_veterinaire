<?php

if (!function_exists('e')) {
    function e($valeur): string
    {
        return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
    }
}

?>

<div class="page-head">

    <div>
        <h1 class="page-title">Fiche de l'animal</h1>
        <p class="page-sub"><?= e($animal['nom']) ?></p>
    </div>

    <div class="page-actions">
        <a href="/animals" class="btn btn-outline-secondary">Retour à la liste</a>
    </div>

</div>

<div class="stack">

    <div class="card">

        <div class="card-header">
            <h5><?= e($animal['nom']) ?></h5>
        </div>

        <div class="card-body">

            <dl class="info-grid">

                <div class="info-item">
                    <dt>Espèce</dt>
                    <dd><?= e($animal['espece']) ?></dd>
                </div>

                <div class="info-item">
                    <dt>Race</dt>
                    <dd><?= e($animal['race']) ?></dd>
                </div>

                <div class="info-item">
                    <dt>Date de naissance</dt>
                    <dd><?= e($animal['dtn'] ?? 'Non renseignée') ?></dd>
                </div>

                <div class="info-item">
                    <dt>Poids</dt>
                    <dd><?= e($animal['poids']) ?> kg</dd>
                </div>

            </dl>

        </div>

    </div>

    <?php if (Authorization::hasRole(['gestionnaire', 'admin'])): ?>

        <div class="card">

            <div class="card-header">
                <h5>Zone sensible</h5>
            </div>

            <div class="card-body">

                <form
                    method="POST"
                    action="/animals/supprimer/<?= e($animal['id']) ?>"
                    onsubmit="return confirm('Voulez-vous vraiment supprimer cet animal ?');">

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= e(Csrf::generateToken()) ?>">

                    <button type="submit" class="btn-delete">
                        Supprimer cet animal
                    </button>

                </form>

            </div>

        </div>

    <?php endif; ?>

</div>
