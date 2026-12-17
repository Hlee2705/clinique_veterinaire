<?php

/**
 * Layout principal de l'application (corps du site).
 *
 * Contient : <head>, sidebar, zone de contenu, footer.
 * La vue de la page courante est injectée dans $content.
 *
 * Utilisation dans un contrôleur (Flight) :
 *
 *   Flight::render('animals/index', $data, 'content');
 *   Flight::render('layouts/main', ['title' => 'Animaux']);
 *
 * Variables attendues :
 *   $content : HTML de la vue de la page (fourni par Flight)
 *   $title   : titre de la page (facultatif)
 *
 * Remarque : aucune fonction n'est déclarée ici (uniquement des closures)
 * afin d'éviter toute erreur "Cannot redeclare" avec les fonctions des vues.
 */

$user      = $_SESSION['user'] ?? null;
$estConnecte = !empty($user);

$pageTitle = isset($title) && $title !== '' ? $title : 'Clinique vétérinaire';

// Chemin courant (sans query string) pour marquer le lien actif.
$cheminCourant = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

$estActif = function (string $prefixe) use ($cheminCourant): bool {
    if ($prefixe === '/') {
        return $cheminCourant === '/';
    }

    return $cheminCourant === $prefixe
        || strpos($cheminCourant, $prefixe . '/') === 0;
};

// Initiales pour l'avatar.
$initiales = '';
if ($estConnecte) {
    $initiales = mb_strtoupper(
        mb_substr((string) ($user['prenom'] ?? ''), 0, 1)
            . mb_substr((string) ($user['nom'] ?? ''), 0, 1)
    );
}

// Menu de navigation : [url, libellé, icône].
$menu = [
    ['/',          'Accueil',       'home'],
    ['/animals',   'Animaux',       'paw'],
    ['/clients',   'Clients',       'users'],
    ['/commandes', 'Consultations', 'clipboard'],
    ['/products',  'Produits & services', 'package'],
];

// Les corbeilles sont réservées aux administrateurs par les contrôleurs.
if (($user['role'] ?? null) === 'admin') {
    $menu[] = ['/animals/supprimes', 'Animaux supprimés', 'paw'];
    $menu[] = ['/clients/supprimes', 'Clients supprimés', 'users'];
}

// Icônes SVG (tracé simple, hérite de la couleur du texte).
$icones = [
    'home'      => '<path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>',
    'paw'       => '<circle cx="5" cy="10" r="2"/><circle cx="9" cy="5" r="2"/><circle cx="15" cy="5" r="2"/><circle cx="19" cy="10" r="2"/><path d="M12 12c-3 0-6 3.5-6 6 0 1.7 1.3 2.5 3 2.5 1 0 2-.5 3-.5s2 .5 3 .5c1.7 0 3-.8 3-2.5 0-2.5-3-6-6-6z"/>',
    'users'     => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    'clipboard' => '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/>',
    'package'   => '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>',
    'user'      => '<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
    'logout'    => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
    'menu'      => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
];

$svg = function (string $nom, int $taille = 18) use ($icones): string {
    return '<svg class="icon" width="' . $taille . '" height="' . $taille . '" viewBox="0 0 24 24" '
        . 'fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" '
        . 'stroke-linejoin="round" aria-hidden="true">' . ($icones[$nom] ?? '') . '</svg>';
};

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?> - Clinique vétérinaire</title>

    <!-- Bootstrap (grille et composants de base) -->
    <link rel="stylesheet" href="/css/bootstrap.min.css">

    <!-- Notre design (surcharge Bootstrap) -->
    <link rel="stylesheet" href="/css/style.css">
</head>

<?php if (!$estConnecte): ?>

    <!-- ===================================================== -->
    <!-- MODE PUBLIC : connexion / inscription (sans sidebar)  -->
    <!-- ===================================================== -->
    <body class="auth-body">

        <main class="auth-shell">

            <?= $content ?>

            <p class="auth-footer">
                &copy; <?= date('Y') ?> Clinique vétérinaire
            </p>

        </main>

    </body>

<?php else: ?>

    <!-- ===================================================== -->
    <!-- MODE CONNECTÉ : sidebar + contenu + footer            -->
    <!-- ===================================================== -->
    <body>

        <!-- Case cachée : ouvre / ferme la sidebar sur mobile (sans JavaScript) -->
        <input type="checkbox" id="navToggle" class="nav-toggle" hidden>

        <!-- Barre du haut (mobile uniquement) -->
        <header class="topbar">
            <label for="navToggle" class="topbar-btn" aria-label="Ouvrir le menu">
                <?= $svg('menu', 22) ?>
            </label>
            <span class="topbar-title">Clinique vétérinaire</span>
        </header>

        <!-- ================= SIDEBAR ================= -->
        <aside class="sidebar">

            <a href="/" class="brand">
                <span class="brand-mark"><?= $svg('paw', 20) ?></span>
                <span class="brand-text">
                    <span class="brand-name">Clinique</span>
                    <span class="brand-sub">vétérinaire</span>
                </span>
            </a>

            <nav class="sidebar-nav" aria-label="Navigation principale">

                <p class="nav-label">Navigation</p>

                <?php foreach ($menu as [$url, $libelle, $icone]): ?>

                    <?php
                    /*
                     * Pour restreindre un lien selon le rôle, entourer la ligne ainsi :
                     * if (Authorization::hasRole(['gestionnaire', 'admin'])) { ... }
                     */
                    ?>

                    <a
                        href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                        class="side-link <?= $estActif($url) ? 'active' : '' ?>"
                        <?= $estActif($url) ? 'aria-current="page"' : '' ?>>
                        <?= $svg($icone) ?>
                        <span><?= htmlspecialchars($libelle, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>

                <?php endforeach; ?>

                <p class="nav-label">Compte</p>

                <a
                    href="/profil"
                    class="side-link <?= $estActif('/profil') ? 'active' : '' ?>"
                    <?= $estActif('/profil') ? 'aria-current="page"' : '' ?>>
                    <?= $svg('user') ?>
                    <span>Mon profil</span>
                </a>

            </nav>

            <div class="sidebar-user">

                <div class="user-box">
                    <span class="user-avatar"><?= htmlspecialchars($initiales, ENT_QUOTES, 'UTF-8') ?></span>

                    <span class="user-meta">
                        <span class="user-name">
                            <?= htmlspecialchars(trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                        <span class="user-role">
                            <?= htmlspecialchars((string) ($user['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </span>
                </div>

                <form action="/logout" method="POST">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars(Csrf::generateToken(), ENT_QUOTES, 'UTF-8') ?>">

                    <button type="submit" class="btn-logout">
                        <?= $svg('logout', 16) ?>
                        <span>Se déconnecter</span>
                    </button>
                </form>

            </div>

        </aside>

        <!-- Fond cliquable pour fermer la sidebar (mobile) -->
        <label for="navToggle" class="sidebar-backdrop"></label>

        <!-- ================= CONTENU ================= -->
        <div class="app-main">

            <main class="app-content">

                <?= $content ?>

            </main>

            <footer class="app-footer">
                <span>&copy; <?= date('Y') ?> Clinique vétérinaire</span>
                <span>Gestion des animaux, clients et consultations</span>
            </footer>

        </div>

    </body>

<?php endif; ?>

</html>
