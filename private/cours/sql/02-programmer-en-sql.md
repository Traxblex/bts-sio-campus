---
title: Programmer en SQL : variables, conditions et boucles
summary: Les éléments de programmation utilisables dans les triggers et les procédures stockées de MySQL, avec DECLARE, SET, SELECT INTO, IF, CASE et WHILE, comparés au PL/SQL d'Oracle.
level: intermediaire
---
## SQL procédural

Le SQL classique décrit **ce qu'on veut** (une requête). Pour écrire des triggers et des procédures, il faut aussi des variables, des conditions et des boucles.

- Chez Oracle, ce langage s'appelle **PL/SQL** (Procedural Language / SQL).
- MySQL propose l'équivalent dans ses triggers, procédures et fonctions stockées. La syntaxe est proche, avec quelques différences.

Toutes les instructions ci-dessous s'écrivent dans un bloc `BEGIN … END`.

## Les variables

### Variable locale

```sql
DECLARE nbEtudiants INT DEFAULT 0;
DECLARE libellePromo VARCHAR(50);
```

- `DECLARE` se place **au début** du bloc `BEGIN … END`, avant toute autre instruction.
- La variable n'existe que dans ce bloc.

### Affecter une valeur

```sql
SET nbEtudiants = 10;
SET nbEtudiants = nbEtudiants + 1;
```

### Affecter le résultat d'une requête

```sql
SELECT libelle INTO libellePromo
FROM promotion
WHERE idpromotion = 1;

SELECT COUNT(*), AVG(montant) INTO nbEtudiants, moyenne
FROM etudiant;
```

> **Attention** : `SELECT … INTO` doit renvoyer **une seule ligne**. S'il en renvoie plusieurs, MySQL lève une erreur. S'il n'en renvoie aucune, la variable garde sa valeur précédente et MySQL émet un avertissement.

### Variable de session

Une variable qui commence par `@` existe pendant toute la connexion, en dehors des procédures. On s'en sert pour récupérer un paramètre de sortie.

```sql
SET @total = 0;
SELECT @total;
```

## La condition IF

```sql
IF montant < 6000 THEN
    SET montant = 6000;
ELSEIF montant > 9000 THEN
    SET montant = 9000;
ELSE
    SET remise = 0;
END IF;
```

> **Piège** : sous MySQL, on écrit `ELSEIF` en un seul mot. `ELSE IF` en deux mots ouvre un nouveau `IF`, qui demande alors son propre `END IF`.

## Le choix CASE

```sql
CASE
    WHEN moyenne >= 16 THEN SET mention = 'Très bien';
    WHEN moyenne >= 14 THEN SET mention = 'Bien';
    WHEN moyenne >= 12 THEN SET mention = 'Assez bien';
    ELSE SET mention = 'Sans mention';
END CASE;
```

Dans une requête `SELECT`, `CASE` s'utilise aussi comme une expression :

```sql
SELECT nom,
       CASE WHEN montant >= 6500 THEN 'Plein tarif' ELSE 'Tarif réduit' END AS tarif
FROM etudiant;
```

## La boucle WHILE

```sql
DECLARE i INT DEFAULT 1;
WHILE i <= 10 DO
    INSERT INTO numeros VALUES (i);
    SET i = i + 1;
END WHILE;
```

MySQL propose aussi `REPEAT … UNTIL condition END REPEAT` (au moins un passage) et `LOOP` avec `LEAVE` pour sortir.

## Exemple complet : une fonction stockée

Une **fonction** stockée renvoie une valeur et s'utilise directement dans une requête.

```sql
DELIMITER $
CREATE FUNCTION mention(moyenne FLOAT) RETURNS VARCHAR(20)
DETERMINISTIC
BEGIN
    DECLARE resultat VARCHAR(20);
    IF moyenne >= 16 THEN
        SET resultat = 'Très bien';
    ELSEIF moyenne >= 14 THEN
        SET resultat = 'Bien';
    ELSEIF moyenne >= 12 THEN
        SET resultat = 'Assez bien';
    ELSE
        SET resultat = 'Sans mention';
    END IF;
    RETURN resultat;
END $
DELIMITER ;

SELECT nom, moyenne, mention(moyenne) FROM eleve;
```

`DETERMINISTIC` indique que la fonction renvoie toujours le même résultat pour les mêmes paramètres.

## Exercices

1. Écris une procédure qui insère dans une table `calendrier` toutes les dates du mois en cours, avec une boucle `WHILE` et `DATE_ADD`.
2. Écris une fonction `prixTTC(prixHT, taux)` et utilise-la dans un `SELECT` sur une table de produits.
3. Dans un trigger, utilise `CASE` pour remplir une colonne `categorie` selon l'âge : mineur, adulte, senior.

## QCM

```qcm
? Comment s'appelle le langage procédural d'Oracle ?
+ PL/SQL
- T-SQL
- MySQL Script
- SQL Plus
> T-SQL est l'équivalent chez Microsoft SQL Server.

? Où doit-on placer les DECLARE dans un bloc BEGIN … END ?
- À la fin du bloc
+ Au début du bloc, avant les autres instructions
- N'importe où
- En dehors du bloc
> MySQL refuse un DECLARE placé après une autre instruction.

? Quelle instruction range le résultat d'une requête dans une variable ?
- SET var = SELECT ...
+ SELECT colonne INTO var FROM ...
- DECLARE var FROM ...
- INSERT INTO var
> La requête doit renvoyer une seule ligne.

? Comment s'écrit le « sinon si » en MySQL ?
- ELSE IF
+ ELSEIF
- ELIF
- ELSIF
> ELSIF est la syntaxe d'Oracle PL/SQL.

? Que désigne @total ?
- Une variable locale déclarée avec DECLARE
+ Une variable de session, valable pendant toute la connexion
- Une colonne
- Un paramètre de trigger
> On s'en sert pour récupérer un paramètre OUT après un CALL.

? Quelle boucle MySQL teste sa condition avant chaque passage ?
+ WHILE … DO … END WHILE
- REPEAT … UNTIL … END REPEAT
- LOOP … END LOOP
- FOR EACH ROW
> REPEAT teste sa condition après le passage.
```
