---
title: L'héritage en modélisation et sa mise en œuvre en SQL
summary: Trois façons de modéliser des étudiants en formation initiale et en alternance, leurs avantages et leurs limites, les contraintes d'exclusion et de totalité, puis le passage en tables MySQL avec des procédures d'insertion, de suppression et de modification et des vues.
level: avance
---
## Le besoin

Un CFA accueille deux sortes d'étudiants :

- les étudiants en **formation initiale**, qui paient un montant de scolarité et ont un garant ;
- les **alternants**, qui ont un salaire et une entreprise.

Tous ont un nom, un prénom, un e-mail et une promotion. Comment représenter cela dans la base ?

## Modèle 1 : une seule entité avec un statut

```text
etudiant (idetudiant, nom, prenom, email, statut, montant, salaire,
          #idgarant, #identreprise, #idpromotion)
```

| Avantages | Limites |
|---|---|
| Une seule table, des requêtes faciles à écrire. | Beaucoup de colonnes vides : un alternant n'a ni montant ni garant, un étudiant en initial n'a ni salaire ni entreprise. |
| Changer de statut revient à modifier une ligne. | Rien n'empêche d'enregistrer un alternant avec un montant, ou un étudiant en initial sans garant. Ces règles doivent être contrôlées ailleurs. |

## Modèle 2 : deux entités séparées

```text
initial (idinitial, nom, prenom, email, montant, #idgarant, #idpromotion)
alternant (idalternant, nom, prenom, email, salaire, #identreprise, #idpromotion)
```

| Avantages | Limites |
|---|---|
| Chaque table ne contient que ses colonnes, sans valeur vide. | Les colonnes communes sont répétées dans les deux tables. |
| Les contraintes propres à chaque sorte d'étudiant se posent directement. | Lister tous les étudiants demande une `UNION`. Deux étudiants peuvent avoir le même identifiant, un dans chaque table. |

## Modèle 3 : l'héritage

On crée une entité **générique** `etudiant` qui porte ce qui est commun, et deux entités **spécialisées** `initial` et `alternant` qui portent ce qui leur est propre.

```text
             etudiant
   (idetudiant, nom, prenom, email)
              ▲         ▲
        initial         alternant
   (montant, garant)   (salaire, entreprise)
```

Chaque entité spécialisée a **le même identifiant** que l'entité générique : l'alternant n° 12 est aussi l'étudiant n° 12.

| Avantages | Limites |
|---|---|
| Pas de colonne répétée, pas de valeur vide. | Une insertion touche deux tables, qu'il faut garder cohérentes. |
| Un identifiant unique pour tous les étudiants. | Les requêtes demandent des jointures. On les cache derrière des procédures et des vues. |

## Les contraintes d'héritage

On précise sur le schéma si un étudiant peut appartenir à plusieurs spécialisations, et s'il doit en avoir au moins une.

| Contrainte | Sens | Ici |
|---|---|---|
| **X** (exclusion) | Un étudiant appartient **au plus** à une spécialisation. | Il ne peut pas être en initial et en alternance en même temps. |
| **T** (totalité) | Un étudiant appartient **au moins** à une spécialisation. | Il n'existe pas d'étudiant qui ne soit ni l'un ni l'autre. |
| **XT** (partition) | Exactement une spécialisation. | C'est le cas du CFA : chaque étudiant est soit en initial, soit en alternance. |

Sans contrainte, un étudiant pourrait n'appartenir à aucune spécialisation ou à plusieurs.

## Le schéma relationnel

```text
promotion (idpromotion, libelle, salle)
entreprise (identreprise, raisonsociale, adresse)
garant (idgarant, nom, prenom, tel)
etudiant (idetudiant, nom, prenom, email, #idpromotion)
initial (#idetudiant, montant, #idgarant)
alternant (#idetudiant, salaire, #identreprise)
```

Dans `initial` et `alternant`, `idetudiant` est à la fois **clé primaire** et **clé étrangère** vers `etudiant`.

```sql
CREATE TABLE etudiant (
    idetudiant INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(100),
    idpromotion INT NOT NULL,
    PRIMARY KEY (idetudiant),
    FOREIGN KEY (idpromotion) REFERENCES promotion (idpromotion)
);

CREATE TABLE initial (
    idetudiant INT NOT NULL,
    montant FLOAT,
    idgarant INT NOT NULL,
    PRIMARY KEY (idetudiant),
    FOREIGN KEY (idetudiant) REFERENCES etudiant (idetudiant),
    FOREIGN KEY (idgarant) REFERENCES garant (idgarant)
);

CREATE TABLE alternant (
    idetudiant INT NOT NULL,
    salaire FLOAT,
    identreprise INT NOT NULL,
    PRIMARY KEY (idetudiant),
    FOREIGN KEY (idetudiant) REFERENCES etudiant (idetudiant),
    FOREIGN KEY (identreprise) REFERENCES entreprise (identreprise)
);
```

`idetudiant` n'est pas en `AUTO_INCREMENT` dans les tables filles : la valeur vient de la table `etudiant`.

## Insérer un étudiant en initial

L'insertion se fait en deux temps : la ligne générique, puis la ligne spécialisée avec le même identifiant. Une procédure regroupe les deux.

```sql
DELIMITER $
CREATE PROCEDURE insertInitial (
    IN p_nom VARCHAR(50), IN p_prenom VARCHAR(50), IN p_email VARCHAR(100),
    IN p_idpromotion INT, IN p_montant FLOAT, IN p_idgarant INT)
BEGIN
    DECLARE v_id INT;
    INSERT INTO etudiant VALUES (NULL, p_nom, p_prenom, p_email, p_idpromotion);
    SET v_id = LAST_INSERT_ID();
    INSERT INTO initial VALUES (v_id, p_montant, p_idgarant);
END $
DELIMITER ;

CALL insertInitial('Dupont', 'Léa', 'lea.dupont@gmail.com', 1, 6500, 2);
```

`LAST_INSERT_ID()` renvoie l'identifiant généré par le dernier `INSERT` de **la même connexion**. Il est fiable même si d'autres utilisateurs insèrent des étudiants au même moment.

> **Piège** : retrouver l'identifiant avec `SELECT MAX(idetudiant) FROM etudiant` paraît fonctionner en test, mais deux insertions simultanées peuvent obtenir la même valeur. On utilise `LAST_INSERT_ID()`.

L'insertion d'un alternant suit le même modèle avec la table `alternant`.

## Supprimer un étudiant en initial

On supprime d'abord la ligne de la table fille, puis la ligne générique. Dans l'autre sens, la clé étrangère bloquerait la suppression.

```sql
DELIMITER $
CREATE PROCEDURE deleteInitial (IN p_idetudiant INT)
BEGIN
    DELETE FROM initial WHERE idetudiant = p_idetudiant;
    DELETE FROM etudiant WHERE idetudiant = p_idetudiant;
END $
DELIMITER ;
```

## Modifier un étudiant en initial

```sql
DELIMITER $
CREATE PROCEDURE updateInitial (
    IN p_idetudiant INT, IN p_nom VARCHAR(50), IN p_prenom VARCHAR(50),
    IN p_email VARCHAR(100), IN p_idpromotion INT,
    IN p_montant FLOAT, IN p_idgarant INT)
BEGIN
    UPDATE etudiant
    SET nom = p_nom, prenom = p_prenom, email = p_email, idpromotion = p_idpromotion
    WHERE idetudiant = p_idetudiant;

    UPDATE initial
    SET montant = p_montant, idgarant = p_idgarant
    WHERE idetudiant = p_idetudiant;
END $
DELIMITER ;
```

Les procédures `insertAlternant`, `deleteAlternant` et `updateAlternant` s'écrivent de la même façon.

> **À retenir** : chaque procédure modifie deux tables. Si la seconde instruction échoue, la première reste faite. Pour l'éviter, on encadre les deux instructions par `START TRANSACTION` et `COMMIT`, avec un `ROLLBACK` en cas d'erreur.

## Les vues : retrouver un étudiant complet

Une **vue** est une requête enregistrée sous un nom, qu'on interroge comme une table. Elle cache les jointures.

```sql
CREATE VIEW v_initiaux AS
SELECT e.idetudiant, e.nom, e.prenom, e.email, p.libelle,
       i.montant, g.nom AS nomGarant
FROM etudiant e
INNER JOIN initial i ON e.idetudiant = i.idetudiant
INNER JOIN promotion p ON e.idpromotion = p.idpromotion
INNER JOIN garant g ON i.idgarant = g.idgarant;

CREATE VIEW v_alternants AS
SELECT e.idetudiant, e.nom, e.prenom, e.email, p.libelle,
       a.salaire, en.raisonsociale
FROM etudiant e
INNER JOIN alternant a ON e.idetudiant = a.idetudiant
INNER JOIN promotion p ON e.idpromotion = p.idpromotion
INNER JOIN entreprise en ON a.identreprise = en.identreprise;

SELECT nom, prenom, montant FROM v_initiaux WHERE libelle = 'SLAM2';
```

L'application PHP ou Java n'a plus qu'à appeler les procédures pour écrire, et à lire les vues.

## Faire respecter l'exclusion

Rien dans les tables n'empêche d'insérer le même `idetudiant` dans `initial` et dans `alternant`. Un trigger peut le refuser :

```sql
DELIMITER $
CREATE TRIGGER avant_insert_alternant
BEFORE INSERT ON alternant
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT idetudiant FROM initial WHERE idetudiant = NEW.idetudiant) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Cet étudiant est déjà en formation initiale';
    END IF;
END $
DELIMITER ;
```

Le trigger symétrique se place sur `initial`.

## Exercices

1. Écris `insertAlternant`, `deleteAlternant` et `updateAlternant`.
2. Ajoute une transaction à `insertInitial` pour que les deux insertions réussissent ou échouent ensemble.
3. Écris une procédure `passerEnAlternance(p_idetudiant, p_salaire, p_identreprise)` qui transforme un étudiant en initial en alternant, sans changer son identifiant.
4. Crée une vue `v_etudiants` qui liste tous les étudiants avec une colonne `statut` valant « Initial » ou « Alternant ».

## QCM

```qcm
? Dans le modèle à une seule entité, quel est le principal défaut ?
- On ne peut pas lister tous les étudiants
+ Beaucoup de colonnes restent vides selon le statut
- Il faut une UNION pour chaque requête
- Les identifiants se répètent
> Un alternant n'a pas de montant ni de garant, par exemple.

? Dans l'héritage, quelle clé porte la table initial ?
- Une clé AUTO_INCREMENT indépendante
+ idetudiant, à la fois clé primaire et clé étrangère vers etudiant
- Aucune clé
- La clé de la promotion
> L'étudiant en initial a le même identifiant que l'étudiant générique.

? Que signifie la contrainte XT ?
- Un étudiant peut avoir plusieurs spécialisations
- Un étudiant peut n'avoir aucune spécialisation
+ Chaque étudiant a exactement une spécialisation
- Les tables filles n'ont pas de clé
> X pour exclusion, T pour totalité : ensemble, on parle de partition.

? Comment récupérer l'identifiant de l'étudiant qui vient d'être inséré ?
- SELECT MAX(idetudiant) FROM etudiant
+ LAST_INSERT_ID()
- SELECT COUNT(*) FROM etudiant
- NEW.idetudiant
> MAX peut renvoyer l'identifiant inséré par un autre utilisateur au même moment.

? Dans quel ordre supprime-t-on un étudiant en initial ?
+ D'abord la ligne de initial, puis celle de etudiant
- D'abord la ligne de etudiant, puis celle de initial
- L'ordre n'a pas d'importance
- On ne supprime que dans etudiant
> La clé étrangère de initial bloque la suppression de l'étudiant tant qu'il y est référencé.

? Qu'est-ce qu'une vue ?
- Une copie physique d'une table
+ Une requête enregistrée sous un nom, interrogeable comme une table
- Un trigger en lecture seule
- Une procédure sans paramètre
> La vue ne stocke pas les données : elle exécute sa requête à chaque appel.

? Que faut-il pour qu'une insertion dans deux tables réussisse ou échoue entièrement ?
- Un index
+ Une transaction
- Une vue
- Une clé étrangère
> START TRANSACTION, puis COMMIT, ou ROLLBACK en cas d'erreur.
```
