---
title: TP corrigé, les triggers d'un CFA
summary: Un TP complet sur une base de promotions et d'étudiants, avec la correction de chaque trigger. Tenir à jour l'effectif et le budget d'une promotion, imposer un montant minimum, construire l'e-mail, historiser les départs et gérer le changement de promotion.
level: avance
---
## La base

```text
promotion (idpromotion, libelle, salle, nbetudiants, budget)
etudiant (idetudiant, nom, prenom, email, montant, #idpromotion)
anciens (idetudiant, nom, prenom, email, montant, idpromotion, dateDepart)
```

- `nbetudiants` est le nombre d'étudiants de la promotion.
- `budget` est la somme des montants de scolarité payés par ses étudiants.
- `anciens` garde la trace des étudiants qui ont quitté le CFA.

```sql
CREATE TABLE promotion (
    idpromotion INT NOT NULL AUTO_INCREMENT,
    libelle VARCHAR(50),
    salle VARCHAR(20),
    nbetudiants INT DEFAULT 0,
    budget FLOAT DEFAULT 0,
    PRIMARY KEY (idpromotion)
);

CREATE TABLE etudiant (
    idetudiant INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(100),
    montant FLOAT,
    idpromotion INT NOT NULL,
    PRIMARY KEY (idetudiant),
    FOREIGN KEY (idpromotion) REFERENCES promotion (idpromotion)
);

CREATE TABLE anciens (
    idetudiant INT NOT NULL,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(100),
    montant FLOAT,
    idpromotion INT,
    dateDepart DATE,
    PRIMARY KEY (idetudiant)
);

INSERT INTO promotion (libelle, salle) VALUES ('SLAM2', 'B12'), ('SISR2', 'B14');
```

Cherche chaque trigger avant de lire sa correction.

## Question 1 : l'effectif et le budget à l'insertion

À chaque nouvel étudiant, la promotion gagne un étudiant et son budget augmente du montant payé.

```sql
DELIMITER $
CREATE TRIGGER apres_insertion
AFTER INSERT ON etudiant
FOR EACH ROW
BEGIN
    UPDATE promotion
    SET nbetudiants = nbetudiants + 1,
        budget = budget + NEW.montant
    WHERE idpromotion = NEW.idpromotion;
END $
DELIMITER ;
```

Test :

```sql
INSERT INTO etudiant VALUES (NULL, 'Dupont', 'Léa', NULL, 6500, 1);
SELECT libelle, nbetudiants, budget FROM promotion;
-- SLAM2 : 1 étudiant, budget 6500
```

## Question 2 : l'effectif et le budget à la suppression

```sql
DELIMITER $
CREATE TRIGGER apres_suppression
AFTER DELETE ON etudiant
FOR EACH ROW
BEGIN
    UPDATE promotion
    SET nbetudiants = nbetudiants - 1,
        budget = budget - OLD.montant
    WHERE idpromotion = OLD.idpromotion;
END $
DELIMITER ;
```

À la suppression, l'étudiant n'existe plus que dans `OLD`.

## Question 3 : contrôler l'insertion

Avant d'enregistrer un étudiant :

- si le montant est inférieur à 6000, on le ramène à 6000 ;
- on construit son e-mail sous la forme prenom.nom@gmail.com, en minuscules.

```sql
DELIMITER $
CREATE TRIGGER avant_insertion
BEFORE INSERT ON etudiant
FOR EACH ROW
BEGIN
    IF NEW.montant < 6000 THEN
        SET NEW.montant = 6000;
    END IF;
    SET NEW.email = LOWER(CONCAT(NEW.prenom, '.', NEW.nom, '@gmail.com'));
END $
DELIMITER ;
```

Test :

```sql
INSERT INTO etudiant VALUES (NULL, 'Martin', 'Hugo', NULL, 4000, 2);
SELECT nom, email, montant FROM etudiant WHERE nom = 'Martin';
-- hugo.martin@gmail.com, 6000
```

> **À retenir** : le trigger `BEFORE INSERT` s'exécute avant `AFTER INSERT`. Le budget de la promotion reçoit donc le montant corrigé, 6000, et pas 4000.

> **Attention** : `LOWER` ne retire pas les accents. Pour « Léa », l'e-mail devient léa.dupont@gmail.com. Une fonction de remplacement des caractères accentués serait nécessaire pour une adresse valide.

## Question 4 : historiser les départs

Avant de supprimer un étudiant, on le copie dans `anciens` avec la date du jour.

```sql
DELIMITER $
CREATE TRIGGER historisation
BEFORE DELETE ON etudiant
FOR EACH ROW
BEGIN
    INSERT INTO anciens VALUES (OLD.idetudiant, OLD.nom, OLD.prenom, OLD.email,
                                OLD.montant, OLD.idpromotion, CURDATE());
END $
DELIMITER ;
```

Test :

```sql
DELETE FROM etudiant WHERE nom = 'Martin';
SELECT * FROM anciens;
SELECT libelle, nbetudiants, budget FROM promotion;
```

La ligne est dans `anciens` et la promotion SISR2 a perdu un étudiant et 6000 de budget : les deux triggers sur `DELETE` se sont exécutés, l'un avant et l'autre après.

## Question 5 : modifier un étudiant

Un étudiant peut changer de montant, de promotion, ou les deux. Il faut :

- garder le montant minimum de 6000 ;
- retirer l'étudiant et son ancien montant de son ancienne promotion ;
- l'ajouter avec son nouveau montant à sa nouvelle promotion.

```sql
DELIMITER $
CREATE TRIGGER avant_mise_ajour
BEFORE UPDATE ON etudiant
FOR EACH ROW
BEGIN
    IF NEW.montant < 6000 THEN
        SET NEW.montant = 6000;
    END IF;

    UPDATE promotion
    SET nbetudiants = nbetudiants - 1,
        budget = budget - OLD.montant
    WHERE idpromotion = OLD.idpromotion;

    UPDATE promotion
    SET nbetudiants = nbetudiants + 1,
        budget = budget + NEW.montant
    WHERE idpromotion = NEW.idpromotion;
END $
DELIMITER ;
```

> **Méthode** : retirer puis ajouter couvre tous les cas. Si la promotion ne change pas, l'effectif fait -1 puis +1 et le budget varie de la différence entre le nouveau et l'ancien montant. Pas besoin d'écrire un `IF` par cas.

Tests :

```sql
-- changement de montant seul
UPDATE etudiant SET montant = 7000 WHERE nom = 'Dupont';

-- changement de promotion
UPDATE etudiant SET idpromotion = 2 WHERE nom = 'Dupont';

SELECT libelle, nbetudiants, budget FROM promotion;
```

## Vérifier la cohérence

Après une série de tests, l'effectif et le budget doivent correspondre au contenu de `etudiant` :

```sql
SELECT p.libelle, p.nbetudiants, COUNT(e.idetudiant) AS compte,
       p.budget, COALESCE(SUM(e.montant), 0) AS somme
FROM promotion p
LEFT JOIN etudiant e ON e.idpromotion = p.idpromotion
GROUP BY p.idpromotion, p.libelle, p.nbetudiants, p.budget;
```

Si `nbetudiants` diffère de `compte`, un trigger manque ou est faux. Le `LEFT JOIN` garde les promotions vides.

## Pour aller plus loin

1. Refuse, avec `SIGNAL`, l'insertion d'un étudiant dans une promotion qui a déjà 30 étudiants.
2. Ajoute à `anciens` une colonne `motif` et écris une procédure `faireSortir(p_idetudiant, p_motif)` qui supprime l'étudiant et renseigne le motif.
3. Écris un trigger qui refuse la suppression d'une promotion qui a encore des étudiants.

## QCM

```qcm
? Quel trigger met à jour le budget quand un étudiant est inséré ?
- BEFORE DELETE
+ AFTER INSERT avec NEW.montant
- AFTER INSERT avec OLD.montant
- BEFORE UPDATE
> À l'insertion, seule NEW existe.

? Pourquoi le contrôle du montant minimum est-il un trigger BEFORE INSERT ?
+ Parce qu'on ne peut modifier NEW qu'avant l'enregistrement de la ligne
- Parce qu'un AFTER INSERT ne peut pas lire NEW
- Parce que BEFORE est plus rapide
- Parce que MySQL l'impose pour les IF
> Dans un trigger AFTER, NEW est en lecture seule.

? Que produit LOWER(CONCAT('Hugo', '.', 'Martin', '@gmail.com')) ?
- Hugo.Martin@gmail.com
+ hugo.martin@gmail.com
- hugomartin@gmail.com
- HUGO.MARTIN@GMAIL.COM
> CONCAT assemble les morceaux, LOWER met tout en minuscules.

? Quelle fonction renvoie la date du jour sous MySQL ?
- TODAY()
+ CURDATE()
- DATE()
- SYSDATE_DAY()
> NOW() renvoie la date et l'heure.

? L'étudiant reste dans la même promotion et son montant passe de 6500 à 7000. Comment varie le budget avec le trigger avant_mise_ajour ?
- Il augmente de 7000
- Il ne change pas
+ Il augmente de 500
- Il baisse de 6500
> Le trigger retire 6500 puis ajoute 7000 à la même promotion.

? Pourquoi utiliser un LEFT JOIN dans la requête de vérification ?
- Pour aller plus vite
+ Pour garder les promotions qui n'ont aucun étudiant
- Pour éviter les doublons
- Parce que GROUP BY l'exige
> Avec un INNER JOIN, une promotion vide disparaîtrait du résultat.

? On supprime un étudiant. Dans quel ordre s'exécutent historisation (BEFORE DELETE) et apres_suppression (AFTER DELETE) ?
+ historisation, puis la suppression, puis apres_suppression
- apres_suppression, puis historisation
- Les deux en même temps
- Seul le premier créé s'exécute
> BEFORE s'exécute avant l'opération, AFTER après.
```
