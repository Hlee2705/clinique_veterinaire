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
| 5   | Modèle de données et base SQLite                     | En cours| 08/12/26    |
| 6   | Première entité de bout en bout (clients)            | À faire | …           |
| 7   | Authentification et rôles                            | À faire | …           |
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

…

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [x] Réponses aux pistes de recherche commencées

**Droits par rôle :**

Voici le tableau **Droits par rôle** complété à partir de l'ensemble de vos tableaux de fonctionnalités :

**Droits par rôle :**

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

…

**Difficultés rencontrées :** syntaxe pour la classe de connexion PDO

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [ ] | … | … |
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
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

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

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
