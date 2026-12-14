# REPARTIONS TACHES 

- **Valisoa (ETU 1)** : utilisateurs, authentification, rôles, animaux et propriétaires.
- **Yoann (ETU 2)** : produits, catégories, commandes et lignes de commande.
- **Travail commun** : uniquement les décisions qui concernent toute l'application, l'intégration et les tests finaux.

L'idée est simple : chacun réalise et teste ses fonctionnalités, puis vous cochez ensemble les exigences correspondantes dans le fichier de suivi.

# 1. Répartition détaillée des tâches

## Prérequis : niveau 1

| Tâche | Responsable | Statut |
|---|---|---|
| Liste des clients | Valisoa | À faire |
| Détail d'un client | Valisoa | À faire |
| Création d'un client | Valisoa | À faire |
| Modification d'un client | Valisoa | À faire |
| Suppression d'un client avec confirmation | Valisoa | À faire |
| Vérification complète des fonctionnalités clients | Valisoa | À faire |

**Résultat attendu :** un gestionnaire peut consulter, créer, modifier et supprimer un client. La suppression demande une confirmation.

## Étape 1 : Produits et catégories

**Responsable : Yoann (ETU 2)**

| Tâche | Responsable | Statut |
|---|---|---|
| Tables `Category` et `Product` dans le schéma | Déjà réalisé | Terminé |
| Liste des produits avec leur catégorie | Déjà réalisé | Terminé |
| Détail d'un produit | Déjà réalisé | Terminé |
| Création et modification d'un produit | Déjà réalisé | Terminé |
| Lecture des produits autorisée pour l'utilisateur | Yoann | À faire |
| Écriture des produits réservée au gestionnaire | Yoann | À faire |
| Justification des clés étrangères et contraintes de prix et stock | Yoann | À faire |
| Tests des droits d'accès | Yoann | À faire |

**Résultat attendu :** un utilisateur peut consulter les produits, mais seuls les gestionnaires peuvent les créer et les modifier.

## Étape 2 : Commandes et lignes de commande

**Responsable : Yoann (ETU 2)**

| Tâche | Responsable | Statut |
|---|---|---|
| Tables `Order` et `OrderLine` | Déjà réalisé | Terminé |
| Création d'une commande avec plusieurs lignes | Déjà réalisé | Terminé |
| Copie du prix unitaire dans chaque ligne (`unit_price`) | Yoann | À faire |
| Recalcul automatique du total après modification des lignes | Yoann | À faire |
| Gestion des statuts : draft, validated, delivered, cancelled | Yoann | À faire |
| Liste des commandes | Yoann | À faire |
| Détail d'une commande avec client et lignes | Yoann | À faire |
| Vérification qu'un utilisateur ne modifie que ses propres commandes | Yoann | À faire |
| Annulation d'une commande par le gestionnaire | Yoann | À faire |
| Explication du calcul du total et de la copie du prix | Yoann | À faire |
| Test des droits d'accès aux commandes | Yoann | À faire |

**Résultat attendu :** les commandes possèdent plusieurs lignes, conservent le prix unitaire au moment de l'achat et respectent les autorisations définies.

## Étape 3 : Tri, recherche et filtres

Cette étape est divisée par domaine fonctionnel.

### Valisoa (ETU 1)

| Tâche | Statut |
|---|---|
| Tri côté serveur sur la liste des animaux | À faire |
| Tri côté serveur sur la liste des clients/utilisateurs | À faire |
| Recherche textuelle avec délai de déclenchement sur les animaux | À faire |
| Recherche textuelle avec délai de déclenchement sur les clients/utilisateurs | À faire |
| Filtres adaptés aux animaux (espèce, race) | Déjà réalisé |
| Filtres adaptés aux clients/utilisateurs | À faire |
| Tester les fonctionnalités avec plusieurs lignes | À faire |

### Yoann (ETU 2)

| Tâche | Statut |
|---|---|
| Tri côté serveur sur la liste des produits | À faire |
| Tri côté serveur sur la liste des commandes | À faire |
| Recherche textuelle avec délai de déclenchement sur les produits | À faire |
| Recherche textuelle avec délai de déclenchement sur les commandes | À faire |
| Filtre par catégorie | À faire |
| Filtre par statut | À faire |
| Filtre par date | À faire |
| Tester les fonctionnalités avec plusieurs lignes | À faire |

### Travail commun

| Tâche | Statut |
|---|---|
| Conserver les paramètres de tri, recherche et filtres dans l'URL | Déjà réalisé |
| Afficher un message lorsqu'aucun résultat ne correspond | Déjà réalisé |
| Effectuer un test avec un grand nombre de lignes et noter le temps constaté | À faire |

**Résultat attendu :** les listes permettent de retrouver facilement les éléments, de les trier et de les filtrer sans perdre les paramètres lors du rafraîchissement.

## Étape 4 : Formulaires complets

### Valisoa (ETU 1)

| Tâche | Statut |
|---|---|
| Afficher les erreurs près des champs des formulaires utilisateurs | À faire |
| Afficher les erreurs près des champs du formulaire de création d'animal | Déjà réalisé |
| Afficher les erreurs près des champs du formulaire de modification d'animal | À faire |
| Protéger les formulaires contre le double envoi | À faire |
| Vérifier la validation côté client et serveur | À faire |
| Compléter les règles de validation des formulaires utilisateurs et animaux | À faire |

### Yoann (ETU 2)

| Tâche | Statut |
|---|---|
| Afficher les erreurs près des champs des formulaires produits | À faire |
| Afficher les erreurs près des champs des formulaires commandes | À faire |
| Protéger les formulaires contre le double envoi | À faire |
| Vérifier la validation côté client et serveur | À faire |
| Compléter les règles de validation des formulaires produits et commandes | À faire |

### Travail commun

- Vérifier que chaque formulaire conserve les données saisies après une erreur.
- Tester les formulaires avec des données valides et invalides.
- Compléter le tableau des règles de validation dans le fichier Markdown.

**Résultat attendu :** chaque formulaire affiche des erreurs compréhensibles, conserve les saisies et refuse les données invalides côté serveur.

## Étape 5 : Suppression logique et suppression définitive

Cette étape doit être préparée ensemble, car elle concerne les relations entre les tables.

### Valisoa (ETU 1)

| Tâche | Statut |
|---|---|
| Identifier les entités concernées dans le domaine utilisateurs/animaux | À faire |
| Ajouter `deleted_at` aux entités retenues | À faire |
| Adapter les listes et recherches pour exclure les éléments supprimés | À faire |
| Implémenter la suppression logique | À faire |
| Appliquer les règles de suppression des données liées | À faire |
| Tester les suppressions | À faire |

### Yoann (ETU 2)

| Tâche | Statut |
|---|---|
| Identifier les entités concernées dans le domaine produits/commandes | À faire |
| Ajouter `deleted_at` aux entités retenues | À faire |
| Adapter les listes et recherches pour exclure les éléments supprimés | À faire |
| Implémenter la suppression logique | À faire |
| Appliquer les règles de suppression des données liées | À faire |
| Tester les suppressions | À faire |

### Travail commun

| Tâche | Responsable |
|---|---|
| Définir les entités qui doivent avoir `deleted_at` | Les deux |
| Définir les règles de conservation des données liées | Les deux |
| Réserver la suppression définitive à l'administrateur | Les deux |
| Tester les suppressions et vérifier l'intégrité de la base | Les deux |

**Résultat attendu :** une suppression normale ne détruit pas les données. La suppression définitive est réservée à l'administrateur et les relations entre les données sont préservées.

## Étape 6 : Tableau de bord

### Valisoa (ETU 1)

| Tâche | Statut |
|---|---|
| Proposer des indicateurs liés aux utilisateurs et aux animaux | À faire |
| Développer les requêtes SQL correspondantes si ces indicateurs sont retenus | À faire |

### Yoann (ETU 2)

| Tâche | Statut |
|---|---|
| Afficher le nombre de commandes du jour | À faire |
| Calculer le chiffre d'affaires | À faire |
| Afficher les commandes en attente | À faire |
| Développer les requêtes SQL correspondantes | À faire |

### Travail commun

| Tâche | Statut |
|---|---|
| Définir les indicateurs à afficher | À faire |
| Ajouter le choix de la période | À faire |
| Choisir et intégrer un graphique adapté | À faire |
| Vérifier que les totaux correspondent aux listes | À faire |
| Intégrer les indicateurs dans le tableau de bord | À faire |

**Résultat attendu :** un tableau de bord présentant les indicateurs pertinents et des totaux cohérents avec les listes de l'application.

## Étape 7 : Profil et paramètres

**Responsable : Valisoa (ETU 1)**

| Tâche | Statut |
|---|---|
| Créer la page de profil | À faire |
| Modifier le nom et l'e-mail | À faire |
| Permettre le changement de mot de passe avec saisie de l'ancien | À faire |
| Vérifier qu'aucun champ `id_role` n'est accepté dans une requête de profil | À faire |
| Tester qu'un utilisateur ne peut pas modifier son rôle depuis son profil | À faire |

**Résultat attendu :** l'utilisateur peut modifier ses informations personnelles et son mot de passe, mais ne peut jamais modifier son rôle depuis son profil.

## Étape 8 : Navigation et retours à l'utilisateur

### Valisoa (ETU 1)

- Ajouter le fil d'Ariane aux pages utilisateurs et animaux.
- Vérifier le retour arrière et le rafraîchissement sur ces pages.
- Ajouter les messages de succès et d'erreur.
- Ajouter les états de liste vide.
- Vérifier qu'aucune erreur technique n'est directement affichée.

### Yoann (ETU 2)

- Ajouter le fil d'Ariane aux pages produits et commandes.
- Vérifier le retour arrière et le rafraîchissement sur ces pages.
- Ajouter les messages de succès et d'erreur.
- Ajouter les états de liste vide.
- Vérifier qu'aucune erreur technique n'est directement affichée.

### Travail commun

- Ajouter les indicateurs visuels après les actions.
- Harmoniser les messages pour qu'ils ne reposent pas uniquement sur les couleurs.
- Tester la navigation dans toute l'application.

## Étape 9 : Design finalisé

### Valisoa (ETU 1)
- Harmoniser le design des pages utilisateurs et animaux.
- Vérifier l'affichage sur téléphone pour ces pages.

### Yoann (ETU 2)
- Harmoniser le design des pages produits et commandes.
- Vérifier l'affichage sur téléphone pour ces pages.

### Travail commun
- Définir la charte graphique.
- Vérifier le contraste avec un outil et noter la mesure.
- Faire tester le parcours de prise de commande par une personne extérieure.
- Recueillir les remarques et effectuer les corrections.

## Étape 10 : Jalon final et démonstration

**Responsables : Valisoa et Yoann**

- Vérifier le dépôt Git et l'historique des commits.
- Mettre à jour le README.
- Vérifier `schema.sql` et `seed.sql`.
- Ajouter les maquettes et la charte graphique.
- Compléter la note de recherche et les sources.
- Préparer et exécuter le scénario de démonstration.
- Vérifier que chaque fonctionnalité fonctionne avec les bons rôles.

---

# 2. Organisation du travail pour éviter les conflits

Je vous recommande cette organisation :

```text
dev
├── valisoa
│   ├── clients et utilisateurs
│   ├── authentification et profil
│   ├── animaux
│   ├── tri, recherche et filtres de son domaine
│   └── formulaires et suppressions de son domaine
│
└── yoann
    ├── produits et catégories
    ├── commandes et lignes de commande
    ├── tri, recherche et filtres de son domaine
    └── formulaires et suppressions de son domaine
```

- **Valisoa :** terminer le prérequis niveau 1 (gestion des clients), puis avancer sur tes tâches de l'étape 3.
- **Yoann :** terminer l'étape 1, puis poursuivre l'étape 2.
- **Ensemble :** valider chaque étape avant de passer à la suivante.
