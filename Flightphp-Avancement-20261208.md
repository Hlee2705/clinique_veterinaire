# Suivi d'avancement du binôme : niveau 2 

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.
> L'usage de l'IA est autorisé. Chaque usage se déclare dans la section « Usage de l'IA » et chaque code généré doit être compris, testé et expliqué par les deux membres.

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

## Prérequis : niveau 1 validé

- [x] Inscription, connexion et déconnexion fonctionnent (mot de passe haché)
- [x] Les rôles et la protection des routes fonctionnent
- [x] Les clients : liste, détail, création, modification et suppression avec confirmation
- [x] La base SQLite se recrée à partir de `schema.sql` et `seed.sql`
- [x] Le `README` permet de lancer le projet

**Points du niveau 1 encore fragiles à corriger avant de continuer :** …

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Produits et catégories | En cours | 08/12/26 |
| 2 | Commandes et lignes de commande | En cours | 08/12/26 |
| 3 | Tri, recherche et filtres | Terminé | 14/12/26 |
| 4 | Formulaires complets | Terminé | 11/12/26 |
| 5 | Suppression logique et suppression définitive | Terminé | 17/12/26 |
| 6 | Tableau de bord | À faire | … |
| 7 | Profil et paramètres | À faire | … |
| 8 | Navigation et retours à l'utilisateur | À faire | … |
| 9 | Design finalisé | À faire | … |
| 10 | Jalon final et démonstration | En cours | 15/12/26 |

---

## Étape 1 : Produits et catégories

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Category` et `Product` ajoutées au schéma | [x] | 08/12/26 | les deux |
| Liste des produits avec leur catégorie | [x] | 08/12/26 | ETU 2 |
| Détail d'un produit | [x] | 08/12/26 | ETU 2 |
| Création et modification d'un produit (prix, stock, catégorie) | [x] | 08/12/26 | ETU 2 |
| Droits : lecture pour l'utilisateur, écriture pour le gestionnaire | [x] | 14/12/26 | les deux |

**Choix de modélisation justifiés (clés étrangères, contraintes sur le prix et le stock) :**
+ Prix superieur à 0
+ quantite >= 1
+ Nous avons une table nature et son id est un foreign key dans la table categorie: pour nos categorie hygiene, alimentation, soin; nous devons definir si elles sont de nature produit ou de nature service
+ Nous mettons id_categorie dans produit pour definir la categorie de chaque produit
…

---

## Étape 2 : Commandes et lignes de commande

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tables `Order` et `OrderLine` ajoutées au schéma | [x] | 08/12/26 | les deux |
| Création d'une commande avec plusieurs lignes | [x] | 11/12/26 | ETU 2 |
| Prix unitaire copié dans la ligne (`unit_price`) | [x] | 14/12/26 | ETU 2 |
| Total de la commande recalculé à chaque modification des lignes | [ ] | … | … |
| Statuts (draft, validated, delivered, cancelled) et changements de statut | [X] | 15/12/26 | ETU 2 |
| Liste et détail d'une commande avec le client et les lignes | [x] | 14/12/26 | ETU 2 |
| Un utilisateur ne modifie que ses propres commandes | [ ] | … | … |
| Annulation d'une commande par le gestionnaire | [ ] | … | … |

**Explication en 3 lignes : comment le total d'une commande est calculé et pourquoi le prix unitaire est copié :**
+ Le total d'une commande est calculee en additionnant le prix * quantite de chaque ligne commande,
+ le prix unitaire est copie pour que l'application supporte des cas exceptionnels comme la difference de prix pour un proche sans modfier les donnees de configuration en base

**Test réalisé pour vérifier la règle des droits (exemple : un utilisateur ouvre la commande d'un autre) et résultat :**
…

---

## Étape 3 : Tri, recherche et filtres

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Tri par colonne sur l'ensemble des données (côté serveur) | [x] | 14/12/26 | les deux |
| Recherche textuelle avec délai de déclenchement | [x] | 14/12/26 | les deux |
| Filtres (statut, date, catégorie) | [x] | 14/12/26 | les deux |
| Paramètres de tri, de recherche et de filtre conservés dans l'adresse | [x] | 11/12/26 | les deux |
| Message clair quand aucun résultat ne correspond | [x] | 11/12/26 | les deux |

**Explication en 3 lignes : chemin d'un filtre depuis la page jusqu'à la requête SQL :**
L'utilisateur choisit une espece ou une race dans le formulaire GET et de la vue animal/index.php.
Le controlleur AnimalController recupere les parametres id_espece et id_race, puis les transmet à AnimalService.
AnimalService appelle AnimalRepository, qui fait et execute la requete sql avec les filtres utilisées.
…

**Test avec un grand nombre de lignes (nombre utilisé, temps constaté) :** nombre utilisé

---

## Étape 4 : Formulaires complets

- [x] Message d'erreur affiché près du champ concerné
- [x] Saisie conservée après une erreur
- [x] Protection contre le double envoi (bouton désactivé ou jeton)
- [x] Validation côté serveur au moins aussi stricte que côté client
- [x] Règles de validation de chaque formulaire listées dans le tableau ci-dessous

| Formulaire | Règles de validation | Message d'erreur affiché |
|---|---|---|
| Inscription | nom et prenom: au moins 2 caractères, email obligatoire et valide, email unique, mot de passe: au moins 8 caracteres, confiramtion identique au mot de passe | message specifique pour chaque champ |
| Creation d'un animal | nom, espece, race, date de naissance, poids et propietaire: validation cote serveur, le propietaire doit exister et le poids doit etre positif | message de validation associé au champ |
| modification d'un animal | verification de l'existence de l'animal et validation de donnees avant modification | liste generale des erreurs dans la vue actuelle |

---

## Étape 5 : Suppression logique et suppression définitive

- [x] Champ `deleted_at` présent sur les entités concernées
- [x] La suppression normale remplit `deleted_at` au lieu d'effacer la ligne
- [x] Les listes et les recherches ignorent les lignes supprimées
- [x] Suppression définitive réservée à l'administrateur
- [x] Règle appliquée aux données liées (blocage, cascade ou autre) documentée

**Règle choisie pour les données liées et justification :**
- un animal associé a une commande ne peut pas etre supprimé pour preserver l'historique des commandes.
- un animal associé à un proprietaire ne peut pas etre supprimé definitivement afin de preserver l'historque des associations 
- un client possedant encore des animaux associés ou des commandes ne peut pas etre supprimé definitivement 
- la suppression logique conserve les enregistrements et leurs associations. Seule la restauration est autorisée par l'administrateur.

---

## Étape 6 : Tableau de bord

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Commandes du jour | [ ] | … | … |
| Chiffre d'affaires | [ ] | … | … |
| Commandes en attente | [ ] | … | … |
| Choix de la période | [ ] | … | … |
| Graphique d'évolution adapté à la donnée | [ ] | … | … |
| Totaux identiques à ceux des listes | [ ] | … | … |

**Type de graphique choisi et justification :** …

**Requête SQL principale du tableau de bord (à coller) :**

```sql
…
```

---

## Étape 7 : Profil et paramètres

- [x] Modification du nom et de l'e-mail
- [ ] Changement de mot de passe avec saisie de l'ancien
- [x] Aucun champ « rôle » accepté dans une requête de profil
- [ ] Test réalisé pour vérifier que le rôle ne peut pas être modifié depuis le profil

**Résultat du test :** 
- on a deja a la consultation et la modification du profil.
- La methode `postEditProfile()` n'accepte que les champs nom, prénom, email et adresse. Le changement de mot de passe et le test de protection du rôle restent à vérifier.

---

## Étape 8 : Navigation et retours à l'utilisateur

- [ ] Fil d'Ariane sur les écrans de détail et de formulaire
- [ ] Retour arrière et rafraîchissement sans perte de contexte
- [ ] Message de succès et d'erreur après chaque action
- [ ] Indicateur de chargement ou retour visuel après une action
- [ ] État « liste vide » avec consigne
- [ ] Aucune trace technique affichée à l'utilisateur
- [ ] Messages accompagnés d'un texte ou d'une icône, pas seulement de la couleur

**Écrans testés avec le bouton « retour » du navigateur et le rafraîchissement :** …

---

## Étape 9 : Design finalisé

- [ ] Charte d'une page (logo, couleur principale, couleur d'accent, ton des messages)
- [ ] Composants cohérents (trois niveaux de boutons au maximum, champs et tableaux homogènes)
- [ ] Contraste du texte vérifié avec un outil (valeur mesurée : …)
- [ ] Affichage correct sur téléphone
- [ ] Parcours « prendre une commande » testé auprès d'au moins une personne extérieure au binôme

**Remarques de la personne qui a testé et corrections apportées :**

…

---

## Étape 10 : Jalon final et démonstration

- [x] Dépôt Git propre, avec un historique de commits lisible
- [x] `README` à jour (installation, lancement, comptes de démonstration)
- [x] `schema.sql` et `seed.sql` à jour
- [ ] Maquettes et charte ajoutées au dépôt
- [ ] Note de recherche complète, sources incluses

**Scénario de démonstration réalisé sans erreur :**

- [X] S'inscrire, puis se connecter
- [X] Créer un client avec une erreur volontaire dans le formulaire, puis la corriger
- [ ] Créer une commande de deux lignes pour ce client
- [X] Filtrer et trier la liste des commandes, puis ouvrir le détail de l'une d'elles
- [X] Tenter une action interdite avec un compte utilisateur et obtenir un refus clair
- [ ] Supprimer un élément avec confirmation et vérifier le comportement des données liées
- [ ] Consulter le tableau de bord et vérifier la cohérence des totaux avec les listes
- [X] Changer son mot de passe en saisissant l'ancien

**Adresse du dernier commit : https://github.com/Hlee2705/clinique_veterinaire/commit/a31421691997538bdd0ee47982672cc47a8248b1**

---

## Usage de l'IA

Une ligne par usage significatif (génération de code, correction d'erreur, explication, idée de conception).

| Étape | Outil utilisé | Demande faite (résumée) | Vérification effectuée | Modifications apportées au résultat |
|---|---|---|---|---|
| … | … | … | … | … |

**Un exemple où la réponse de l'IA était fausse ou inadaptée, et la façon de le repérer :**

…

**Une notion comprise grâce à l'IA et expliquée ici avec les mots du binôme :**

…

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
| Membre 1 (ETU 1) | Gestion clients, animaux et authentification |
| Membre 2 (ETU 2) | Gestion commande |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …
