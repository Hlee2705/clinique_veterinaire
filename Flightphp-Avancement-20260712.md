# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ                                       | Valeur                  |
| ------------------------------------------- | ----------------------- |
| Membre 1 (nom, prénom)                      | Hlee2705                |
| ETU 1 (numéro étudiant du membre 1)         | 3949                    |
| Membre 2 (nom, prénom)                      | RAOYo                   |
| ETU 2 (numéro étudiant du membre 2)         | 4136                    |
| Contexte choisi (gargote, papeterie, autre) | autre(suivi de lecture) |
| Nom du projet                               | vakio                   |
| Adresse du dépôt Git                        | https://github.com/Hlee2705/clinique_veterinaire.git|

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| #   | Étape                                                | Statut  | Date de fin |
| --- | ---------------------------------------------------- | ------- | ----------- |
| 1   | Organisation du binôme                               | Terminé | 07/12/26    |
| 2   | Environnement installé                               | Terminé | 07/12/26    |
| 3   | Premier « Hello » avec Flight                        | Terminé | 08/12/26    |
| 4   | Cahier des charges lu et note de recherche commencée | Terminé | 08/12/26    |
| 5   | Modèle de données et base SQLite                     | Terminé | 08/12/26    |
| 6   | Première entité de bout en bout (clients)            | En cours| 08/12/26    |
| 7   | Authentification et rôles                            | En cours| 08/12/26    |
| 8   | Maquettes et retours visuels                         | À faire | …           |
| 9   | Jalon de fin de séance                               | À faire | …           |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :** 
- Contexte et nom du projet choisis (RAOYo)
- Dépôt Git partagé créé, les deux membres y ont accès (Hlee2705)
- `.gitignore` en place (au minimum `vendor/`) (Hlee2705)
- Règles de travail écrites (branches, messages de commit) (nous deux)

**Difficultés rencontrées :** aucune

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.3.6)
- [x] Composer installé (version : 2.7.1)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** aucune

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : squelette / ~~minimal~~ (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**
- Le navigateur envoie une requête HTTP au serveur web lorsqu'un utilisateur accede à une URL de l'application.
- Le serveur execute index.php , qui charge FlightPHP et le fichier bootstrap.php. Flight analyse ensuite la requete et recherche la route correspondante dans routes.php.
- La route declenche le contreleur ou la fonction associee, qui traite la demande et renvoie une reponse HTTP (page HTML, redirection ou données) au navigateur.

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

Voici le tableau **Droits par rôle** complété à partir de l'ensemble de vos tableaux de fonctionnalités :

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
| --- | --- | --- | --- | --- |
| Inscription | X |  |  |  |
| Connexion | X | X | X | X |
| Déconnexion |  | X | X | X |
| Consulter son profil |  | X | X | X |
| Modifier son profil |  | X | X | X |
| Modifier son mot de passe |  | X | X | X |
| Consulter la liste des utilisateurs |  |  | X | X |
| Consulter le détail d'un utilisateur |  |  | X | X |
| Créer un utilisateur |  |  |  | X |
| Modifier un utilisateur |  |  |  | X |
| Supprimer un utilisateur |  |  |  | X |
| Attribuer ou modifier un rôle |  |  |  | X |
| Consulter la liste des animaux |  | X | X | X |
| Rechercher un animal |  | X | X | X |
| Filtrer par espèce et race |  | X | X | X |
| Consulter la fiche d'un animal |  | X | X | X |
| Ajouter un animal |  | X | X | X |
| Modifier un animal |  | X | X | X |
| Supprimer un animal |  |  | X | X |
| Associer un animal à un propriétaire |  | X | X | X |
| Consulter les espèces |  | X | X | X |
| Consulter les races |  | X | X | X |
| Ajouter une espèce |  |  | X | X |
| Modifier une espèce |  |  | X | X |
| Supprimer une espèce |  |  | X | X |
| Ajouter une race |  |  | X | X |
| Modifier une race |  |  | X | X |
| Supprimer une race |  |  | X | X |
| Consulter les catégories |  | X | X | X |
| Ajouter une catégorie |  |  | X | X |
| Modifier une catégorie |  |  | X | X |
| Supprimer une catégorie |  |  | X | X |
| Consulter la liste des produits |  | X | X | X |
| Rechercher un produit |  | X | X | X |
| Filtrer par catégorie |  | X | X | X |
| Consulter le détail d'un produit |  | X | X | X |
| Ajouter un produit |  |  | X | X |
| Modifier un produit |  |  | X | X |
| Supprimer un produit |  |  | X | X |
| Consulter la liste des commandes |  | X | X | X |
| Rechercher une commande |  | X | X | X |
| Filtrer par date |  | X | X | X |
| Consulter le détail d'une commande |  | X | X | X |
| Créer une commande |  | X | X | X |
| Modifier une commande |  |  | X | X |
| Supprimer une commande |  |  | X | X |
| Ajouter des produits à une commande |  | X | X | X |
| Calculer automatiquement le total |  | X | X | X |
| Consulter les commandes d'un animal |  | X | X | X |
| Page d'accueil | X | X | X | X |
| Navigation adaptée au rôle | X | X | X | X |
| Page 404 | X | X | X | X |
| Messages de succès et d'erreur | X | X | X | X |
| Indicateurs de chargement | X | X | X | X |
| Gestion des listes vides | X | X | X | X |
| Tableau de bord |  |  | X | X |
| Statistiques générales |  |  | X | X |

**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| l'utilité de order et orederLine pour une clinique veterinaire | cumul des examens, soins et medicaments prescrits. Tout cette accumulation fait augmenter le prix total et constitue les orderLine | Google IA |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [x] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**
- les entités retenues : 
    - role : definir les roles
    - utilisateur : pour stocker les informations de connexion des utilisateurs
    - utilisateur_info : pour stocker les infos personnelles 
    - animal : pour stocker les infos sur les animaux 
    - espece : pour definir les especes
    - race : pour definir les races 
    - propriete : associer des animaux à des proprietaires
    - categorie : pour classer les produits
    - produit : pour stocker les produits 
    - commande : pour enregistrer les commandes
    - ligne_commande : details d'une commande

- Clés :
    - chaque table possede un identifiant unique/ une clé primaire.
    - les clés etrangeres pour assurer la relation entre les tables.

- Contraintes : 
    - foreign key : pour les cles etrangeres
    - check : pour conditionner la valeur de la quantite dans ligne_commande
    - unique 

**Difficultés rencontrées :** syntaxe pour la classe de connexion PDO

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/26 | ETU 2 |
| Pagination | [ ] | … | … |
| Détail | [ ] | … | … |
| Page 404 pour un identifiant inexistant | [ ] | … | … |
| Formulaire de création avec validation côté serveur | [ ] | … | … |
| Modification | [ ] | … | … |
| Suppression avec confirmation | [ ] | … | … |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

…

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [x] | 08/12/26 | ETU 1 |
| Connexion avec mot de passe haché | [x] | 08/12/26 | ETU 1 |
| Déconnexion | [x] | 11/12/26 | ETU 1 |
| Protection des pages selon le rôle | [x] | 11/12/26 | ETU 1 |
| Contrôle des droits sur chaque route | [x] | 11/12/26 | ETU 1 |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**
- Test de securité réalisé : 
    - j'ai testé l'accès aux pages protégées en fonction du role de l'utilisateur connecté
    - j'ai vérifié qu'un utilisateur non authentifié ne peut pas acceder directement aux pages qui ont besoin d'authentifaction

- Résultats : 
    - les controles d'accès fonctionnent correctement 
    - un visteur non connecté est regirigé vers la page de connexion
    - un visiteur qui essaie d'acceder à une page reservé a un autre role reçoit une erreur 403
    - j'ai testé la protection CSRF avec des requetes POST sans jeton de securite valide et elles ont ete rejetées avec une reponse HTTP 403

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` expliquant comment installer et lancer le projet
- [x] Base SQLite créée par script
- [x] Liste des clients affichée depuis la base

**Adresse du dernier commit : […](https://github.com/Hlee2705/clinique_veterinaire/commit/5fe0131b74210083fd88d11ce0db35ed857df717)**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

- ETU 1 
    - Authentification et utilisateurs  Inscription, Connexion, Déconnexion, Consulter son profil, Modifier son profil, Modifier son mot de passe, Consulter la liste des utilisateurs, Consulter le détail d'un utilisateur, Créer un utilisateur, Modifier un utilisateur, Supprimer un utilisateur, Attribuer ou modifier un rôle.
    - Gestion des animaux  Consulter la liste des animaux, Rechercher un animal, Filtrer par espèce et race, Consulter la fiche d'un animal, Ajouter un animal, Modifier un animal, Supprimer un animal, Associer un animal à un propriétaire.
    - Gestion des espèces et des races  Consulter les espèces, Consulter les races, Ajouter une espèce, Modifier une espèce, Supprimer une espèce, Ajouter une race, Modifier une race, Supprimer une race. |
- ETU 2
    - Gestion des catégories de produits  Consulter les catégories, Ajouter une catégorie, Modifier une catégorie, Supprimer une catégorie.
    - Gestion des produits  Consulter la liste des produits, Rechercher un produit, Filtrer par catégorie, Consulter le détail d'un produit, Ajouter un produit, Modifier un produit, Supprimer un produit.
    - Gestion des commandes  Consulter la liste des commandes, Rechercher une commande, Filtrer par date, Consulter le détail d'une commande, Créer une commande, Modifier une commande, Supprimer une commande, Ajouter des produits à une commande, Calculer automatiquement le total, Consulter les commandes d'un animal.

- Fonctionnalités communes :
Page d'accueil, Navigation adaptée au rôle, Page 404, Messages de succès et d'erreur, Indicateurs de chargement, Gestion des listes vides, Tableau de bord, Statistiques générales.
---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** la gestion du temps

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** 


**Points à reprendre avec l'enseignant :**
