---
title: Modélisation des données : MCD, MLD et normalisation
summary: Concevoir une base avec la méthode Merise : entités, associations, cardinalités, passage au modèle relationnel et formes normales.
level: debutant
---
## Pourquoi modéliser ?

Avant d'écrire le moindre `CREATE TABLE`, on réfléchit aux **données** à stocker et à leurs **liens**. Une mauvaise modélisation entraîne des doublons, des incohérences et des requêtes impossibles.

La méthode **Merise** distingue trois niveaux :

| Niveau | Modèle | Question |
|---|---|---|
| Conceptuel | **MCD** (entités, associations) | Quelles données et quels liens ? |
| Logique | **MLD** (tables, clés) | Comment les organiser en tables ? |
| Physique | **MPD** (script SQL) | Comment les créer dans MySQL ? |

## Le dictionnaire des données

On commence par lister toutes les informations à partir du cahier des charges.

| Donnée | Type | Remarque |
|---|---|---|
| numéro client | entier | identifiant |
| nom client | texte (50) | |
| date commande | date | |
| quantité commandée | entier | dépend du produit **et** de la commande |
| montant total | décimal | **calculé** : on ne le stocke pas forcément |

> **Astuce** : élimine les **synonymes** (deux noms pour la même donnée) et les **polysèmes** (un nom pour deux données différentes).

## Le MCD

- Une **entité** regroupe des propriétés décrivant un même objet (CLIENT, PRODUIT, COMMANDE). Elle a un **identifiant** souligné.
- Une **association** relie des entités par un verbe (PASSER, CONTENIR).
- Les **cardinalités** indiquent, pour une occurrence de l'entité, le nombre minimum et maximum de participations : `0,1` `1,1` `0,n` `1,n`.

```text
CLIENT (num_client, nom, ville)  ──1,n── PASSER ──1,1──  COMMANDE (num_cde, date_cde)
COMMANDE ──1,n── CONTENIR (quantite) ──0,n── PRODUIT (ref_produit, libelle, prix)
```

Lecture : *un client passe 1 à n commandes ; une commande est passée par 1 et 1 seul client.*

> **Piège** : on lit les cardinalités **du côté de l'entité** : « une commande est passée par… » se lit sur la patte reliée à COMMANDE.

## Les règles de passage au MLD

**Règle 1 — Entité** : chaque entité devient une table ; son identifiant devient la clé primaire.

**Règle 2 — Association de type 1,n / x,1** (une patte avec un maximum à 1) : l'association disparaît ; la clé primaire de l'entité côté **n** migre comme **clé étrangère** dans la table côté **1,1**.

**Règle 3 — Association n,n** (deux maximums à n) : l'association devient une table dont la clé primaire est **composée** des deux clés étrangères. Ses propriétés (ici `quantite`) deviennent des colonnes.

Résultat :

```text
CLIENT (num_client, nom, ville)
COMMANDE (num_cde, date_cde, #num_client)
PRODUIT (ref_produit, libelle, prix)
CONTENIR (#num_cde, #ref_produit, quantite)
```

Convention : clé primaire **soulignée**, clé étrangère précédée de **#**.

## Cas particuliers

- **Association réflexive** : une entité reliée à elle-même (un employé *encadre* d'autres employés) → clé étrangère vers la même table (`#id_responsable`).
- **Association 0,1 – 0,1** : on choisit le côté qui reçoit la clé étrangère (nullable, UNIQUE).
- **Association ternaire** : la table a une clé composée de trois clés étrangères.
- **Héritage** (MCD étendu) : PERSONNEL spécialisé en MEDECIN et INFIRMIER → une table par sous-type qui partage la clé de la table mère.

## La normalisation

Les formes normales évitent la redondance.

| Forme | Règle | Exemple de violation |
|---|---|---|
| **1FN** | chaque attribut est **atomique** (une seule valeur) | colonne `telephones` = "06…, 07…" |
| **2FN** | 1FN + tout attribut non-clé dépend de **toute** la clé | dans CONTENIR(num_cde, ref, quantite, libelle) : `libelle` ne dépend que de `ref` |
| **3FN** | 2FN + pas de dépendance entre attributs non-clés | CLIENT(num, code_postal, ville) : `ville` dépend de `code_postal` |

> **À retenir** : « La clé, toute la clé, rien que la clé. »

## Le script SQL (MPD)

```sql
CREATE TABLE client (
  num_client INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  ville VARCHAR(50)
);

CREATE TABLE commande (
  num_cde INT AUTO_INCREMENT PRIMARY KEY,
  date_cde DATE NOT NULL,
  num_client INT NOT NULL,
  FOREIGN KEY (num_client) REFERENCES client(num_client)
);

CREATE TABLE produit (
  ref_produit VARCHAR(10) PRIMARY KEY,
  libelle VARCHAR(100) NOT NULL,
  prix DECIMAL(8,2) NOT NULL CHECK (prix >= 0)
);

CREATE TABLE contenir (
  num_cde INT,
  ref_produit VARCHAR(10),
  quantite INT NOT NULL CHECK (quantite > 0),
  PRIMARY KEY (num_cde, ref_produit),
  FOREIGN KEY (num_cde) REFERENCES commande(num_cde),
  FOREIGN KEY (ref_produit) REFERENCES produit(ref_produit)
);
```

## Exercice

Une médiathèque gère des **adhérents** (numéro, nom, date d'inscription), des **ouvrages** (ISBN, titre, année), des **auteurs** (un ouvrage peut avoir plusieurs auteurs) et des **emprunts** (un adhérent emprunte un exemplaire à une date, et le rend à une date).

1. Établis le dictionnaire des données.
2. Dessine le MCD avec les cardinalités.
3. Déduis-en le MLD en appliquant les règles de passage.
4. Écris le script SQL.

## QCM

```qcm
? Comment se traduit une association n,n (deux cardinalités maximales à n) dans le MLD ?
- Par une clé étrangère dans l'une des tables
+ Par une nouvelle table dont la clé primaire est composée des deux clés étrangères
- Elle disparaît
- Par une colonne contenant une liste de valeurs
> Exemple : CONTENIR (#num_cde, #ref_produit, quantite).

? Dans une association 1,n — 1,1, où va la clé étrangère ?
- Dans la table côté 1,n
+ Dans la table côté 1,1
- Dans une nouvelle table
- Dans les deux tables
> Une commande est passée par un seul client : la commande reçoit #num_client.

? Une colonne « telephones » contient « 0601…, 0702… ». Quelle forme normale n'est pas respectée ?
+ 1FN
- 2FN
- 3FN
- Aucune
> La 1FN impose des attributs atomiques (une seule valeur).

? Dans CLIENT(num, code_postal, ville), ville dépend de code_postal. Quelle forme normale est violée ?
- 1FN
- 2FN
+ 3FN
- Aucune
> La 3FN interdit qu'un attribut non-clé dépende d'un autre attribut non-clé.

? Comment se note une clé étrangère dans un schéma relationnel ?
- Soulignée
+ Précédée d'un #
- En majuscules
- Entre parenthèses
> La clé primaire est soulignée ; une clé peut être à la fois primaire et étrangère.
```
