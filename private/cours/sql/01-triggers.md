---
title: Les triggers sous MySQL
summary: Définition d'un déclencheur, les événements INSERT, UPDATE et DELETE, le moment BEFORE ou AFTER, les valeurs OLD et NEW, la syntaxe avec DELIMITER, les usages courants et l'exemple de la mise à jour automatique du nombre d'employés par service.
level: intermediaire
---
## Définition

Un **trigger** (déclencheur) est un objet de la base de données associé à **une table**. Il exécute automatiquement un traitement quand un événement se produit sur cette table.

Trois événements peuvent déclencher un trigger :

- `INSERT` : l'insertion d'une ligne ;
- `UPDATE` : la modification d'une ligne ;
- `DELETE` : la suppression d'une ligne.

Un trigger est lié à une seule table. Il reste actif jusqu'à ce qu'on le supprime, ou que sa table soit supprimée.

## Avant ou après l'événement

| Moment | Usage typique |
|---|---|
| `BEFORE` | Contrôler ou corriger les valeurs **avant** qu'elles soient enregistrées : imposer un minimum, construire une valeur, refuser une opération. |
| `AFTER` | Répercuter l'opération **après** son enregistrement : mettre à jour une autre table, tenir un historique. |

## Pour chaque ligne : OLD et NEW

Sous MySQL, un trigger s'exécute **pour chaque ligne** concernée (`FOR EACH ROW`). Si une requête insère cinq lignes, le trigger s'exécute cinq fois.

Dans le corps du trigger, on accède aux valeurs de la ligne :

| Événement | `OLD.colonne` | `NEW.colonne` |
|---|---|---|
| `INSERT` | n'existe pas | la valeur insérée |
| `UPDATE` | la valeur avant la modification | la valeur après la modification |
| `DELETE` | la valeur supprimée | n'existe pas |

Dans un trigger `BEFORE`, on peut modifier la ligne avant son enregistrement : `SET NEW.montant = 6000;`.

## Syntaxe

```sql
DELIMITER $
CREATE TRIGGER nom_trigger
BEFORE | AFTER  INSERT | UPDATE | DELETE
ON nom_table
FOR EACH ROW
BEGIN
    -- instructions, chacune terminée par ;
END $
DELIMITER ;
```

> **À retenir** : le corps du trigger contient des points-virgules. `DELIMITER $` change temporairement le séparateur de requêtes pour que MySQL ne coupe pas la création du trigger au premier point-virgule. On remet `DELIMITER ;` à la fin.

## Les usages des triggers

- **Contraintes et vérifications** : refuser ou corriger une valeur incorrecte.
- **Intégrité des données** : garder cohérentes des informations réparties dans plusieurs tables.
- **Historisation** : garder une trace des suppressions ou des modifications.
- **Calculs dérivés** : tenir à jour un compteur ou un total qui dépend d'autres données.

## Exemple : le nombre d'employés par service

```text
SERVICE (NUMSERV, NOMSERV, ETAGE, NBEMP)
EMPLOYE (NUMEMP, NOM, SALAIRE, #NUMSERV)
```

On veut que `NBEMP` soit toujours égal au nombre d'employés du service, sans avoir à le recalculer à la main.

### Après chaque insertion d'un employé

```sql
DELIMITER $
CREATE TRIGGER after_insert_employe
AFTER INSERT ON EMPLOYE
FOR EACH ROW
BEGIN
    UPDATE SERVICE SET NBEMP = NBEMP + 1
    WHERE NUMSERV = NEW.NUMSERV;
END $
DELIMITER ;
```

### Avant chaque suppression d'un employé

```sql
DELIMITER $
CREATE TRIGGER before_delete_employe
BEFORE DELETE ON EMPLOYE
FOR EACH ROW
BEGIN
    UPDATE SERVICE SET NBEMP = NBEMP - 1
    WHERE NUMSERV = OLD.NUMSERV;
END $
DELIMITER ;
```

À l'insertion, l'employé est dans `NEW` ; à la suppression, il est dans `OLD`.

> **Méthode** : pour un compteur juste, il faut penser aux trois événements. Si un employé **change de service** (`UPDATE` de `NUMSERV`), il faut un troisième trigger qui décrémente l'ancien service (`OLD.NUMSERV`) et incrémente le nouveau (`NEW.NUMSERV`).

## Refuser une opération

Un trigger `BEFORE` peut bloquer l'opération en levant une erreur avec `SIGNAL` :

```sql
DELIMITER $
CREATE TRIGGER before_insert_employe
BEFORE INSERT ON EMPLOYE
FOR EACH ROW
BEGIN
    IF NEW.SALAIRE < 1800 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Salaire inférieur au minimum';
    END IF;
END $
DELIMITER ;
```

L'`INSERT` échoue et le message est renvoyé à l'application.

## Lister et supprimer un trigger

```sql
SHOW TRIGGERS;
DROP TRIGGER IF EXISTS after_insert_employe;
```

MySQL ne permet pas de modifier un trigger : on le supprime puis on le recrée. On ne peut pas non plus créer deux triggers du même nom dans une base.

## Exercices

1. Écris le trigger qui met à jour `NBEMP` quand un employé change de service.
2. Ajoute à `SERVICE` une colonne `MASSE_SALARIALE` et écris les triggers qui la tiennent à jour à l'insertion, à la suppression et à la modification du salaire d'un employé.
3. Écris un trigger qui refuse la suppression d'un service qui a encore des employés.

## QCM

```qcm
? À quoi un trigger est-il associé ?
- À une base de données entière
+ À une seule table
- À un utilisateur
- À une procédure stockée
> Un trigger surveille les événements d'une table précise.

? Quels événements peuvent déclencher un trigger ?
- SELECT, INSERT, UPDATE
+ INSERT, UPDATE, DELETE
- CREATE, ALTER, DROP
- CALL, INSERT, DELETE
> Un SELECT ne déclenche aucun trigger.

? Dans un trigger AFTER DELETE, comment accède-t-on à la colonne NUMSERV de la ligne supprimée ?
- NEW.NUMSERV
+ OLD.NUMSERV
- DELETED.NUMSERV
- NUMSERV
> Pour un DELETE, seule OLD existe.

? Pour un UPDATE, que contient NEW ?
- Les valeurs avant la modification
+ Les valeurs après la modification
- Rien
- La requête UPDATE
> OLD contient les valeurs d'avant.

? Pourquoi écrit-on DELIMITER $ avant CREATE TRIGGER ?
+ Pour que le ; à l'intérieur du corps ne termine pas la création du trigger
- Pour séparer les colonnes
- Parce que $ est obligatoire dans un trigger
- Pour déclarer une variable
> On remet DELIMITER ; une fois le trigger créé.

? Une requête insère 5 lignes. Combien de fois un trigger FOR EACH ROW s'exécute-t-il ?
- 1
+ 5
- 0
- Cela dépend du moment BEFORE ou AFTER
> Il s'exécute une fois par ligne concernée.

? Quel type de trigger choisir pour imposer un montant minimum avant l'enregistrement ?
+ BEFORE INSERT avec SET NEW.montant = ...
- AFTER INSERT avec SET NEW.montant = ...
- AFTER DELETE
- BEFORE DELETE avec OLD
> Après l'enregistrement, il est trop tard pour modifier NEW.

? Comment modifier un trigger existant sous MySQL ?
- ALTER TRIGGER
- CREATE OR REPLACE TRIGGER
+ Le supprimer avec DROP TRIGGER puis le recréer
- UPDATE TRIGGER
> MySQL n'a pas d'instruction de modification de trigger.
```
