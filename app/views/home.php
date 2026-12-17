<?php

$utilisateur = $_SESSION['user'] ?? [];

?>

<section class="welcome">

    <h1>
        Bonjour,
        <?= htmlspecialchars(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?> !
    </h1>

    <p>
        Bienvenue dans la clinique vétérinaire. Votre rôle :
        <span class="role-chip">
            <?= htmlspecialchars((string) ($utilisateur['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?>
        </span>
    </p>

</section>

<div class="quick-grid">

    <a href="/animals" class="quick-card">
        <span class="quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="5" cy="10" r="2" />
                <circle cx="9" cy="5" r="2" />
                <circle cx="15" cy="5" r="2" />
                <circle cx="19" cy="10" r="2" />
                <path d="M12 12c-3 0-6 3.5-6 6 0 1.7 1.3 2.5 3 2.5 1 0 2-.5 3-.5s2 .5 3 .5c1.7 0 3-.8 3-2.5 0-2.5-3-6-6-6z" />
            </svg>
        </span>
        <strong>Animaux</strong>
        <span class="quick-text">Rechercher et consulter les fiches des animaux.</span>
    </a>

    <a href="/clients" class="quick-card">
        <span class="quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>
        </span>
        <strong>Clients</strong>
        <span class="quick-text">Gérer les clients et leurs animaux associés.</span>
    </a>

    <a href="/commandes" class="quick-card">
        <span class="quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                <rect x="8" y="2" width="8" height="4" rx="1" ry="1" />
            </svg>
        </span>
        <strong>Consultations</strong>
        <span class="quick-text">Suivre les consultations et leurs prescriptions.</span>
    </a>

    <a href="/products" class="quick-card">
        <span class="quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                <polyline points="3.27 6.96 12 12.01 20.73 6.96" />
                <line x1="12" y1="22.08" x2="12" y2="12" />
            </svg>
        </span>
        <strong>Produits &amp; services</strong>
        <span class="quick-text">Consulter le catalogue et les catégories.</span>
    </a>

    <a href="/profil" class="quick-card">
        <span class="quick-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                <circle cx="12" cy="7" r="4" />
            </svg>
        </span>
        <strong>Mon profil</strong>
        <span class="quick-text">Voir et mettre à jour mes informations.</span>
    </a>

</div>
