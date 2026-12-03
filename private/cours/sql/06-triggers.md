---
title: Les triggers (déclencheurs) en MySQL
summary: Le cours complet sur les triggers : BEFORE / AFTER, INSERT / UPDATE / DELETE, NEW et OLD, contrôles avec SIGNAL, calculs automatiques, historisation, limites et bonnes pratiques.
level: avance
---
## Qu'est-ce qu'un trigger ?

Un **trigger** (déclencheur) est un bloc de code SQL **exécuté automatiquement** par le serveur quand un événement se produit sur une table : une insertion, une modification ou une suppression de ligne.

On ne l'appelle jamais soi-même : c'est la base qui le **déclenche**. Personne ne peut donc l'oublier ou le contourner, que la modification vienne du site PHP, d'une appli Java ou de phpMyAdmin.

Usages typiques :

| Usage | Exemple |
|---|---|
| **Contrôler** une règle métier | refuser une commande si le stock est insuffisant |
| **Compléter / corriger** une donnée | mettre le nom en majuscules, remplir une date |
| **Calculer** une valeur dérivée | mettre à jour le montant total d'une commande |
| **Répercuter** une action | décrémenter le stock quand une ligne de commande est ajoutée |
| **Historiser / auditer** | garder la trace des changements de prix |
| **Archiver** | copier un client supprimé dans une table d'archive |

## La base d'exemple

Tout le cours utilise ce script. Copie-le dans phpMyAdmin pour tester au fur et à mesure.

```sql
CREATE DATABASE IF NOT EXISTS boutique CHARACTER SET utf8mb4;
USE boutique;

CREATE TABLE client (
  id_client INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  ville VARCHAR(50),
  date_inscription DATE
);

CREATE TABLE produit (
  id_produit INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(100) NOT NULL,
  prix DECIMAL(8,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  categorie VARCHAR(30) NOT NULL DEFAULT 'Divers'
);

CREATE TABLE commande (
  id_commande INT AUTO_INCREMENT PRIMARY KEY,
  date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_client INT NOT NULL,
  montant_total DECIMAL(10,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_client) REFERENCES client(id_client)
);

CREATE TABLE ligne_commande (
  id_commande INT NOT NULL,
  id_produit INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire DECIMAL(8,2),
  PRIMARY KEY (id_commande, id_produit),
  FOREIGN KEY (id_commande) REFERENCES commande(id_commande) ON DELETE CASCADE,
  FOREIGN KEY (id_produit) REFERENCES produit(id_produit)
);

CREATE TABLE historique_prix (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_produit INT NOT NULL,
  ancien_prix DECIMAL(8,2) NOT NULL,
  nouveau_prix DECIMAL(8,2) NOT NULL,
  date_modif DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  utilisateur VARCHAR(100) NOT NULL
);

CREATE TABLE client_archive (
  id_client INT PRIMARY KEY,
  nom VARCHAR(50),
  email VARCHAR(100),
  date_suppression DATETIME
);

INSERT INTO client (nom, email, ville, date_inscription) VALUES
  ('Martin', 'martin@mail.fr', 'Lyon', '2025-09-01'),
  ('Diallo', 'diallo@mail.fr', 'Paris', '2026-01-15');

INSERT INTO produit (libelle, prix, stock, categorie) VALUES
  ('Clavier mécanique', 79.90, 15, 'Accessoires'),
  ('Souris sans fil', 24.50, 3, 'Accessoires'),
  ('Écran 27 pouces', 249.00, 8, 'Écrans');
```

## La syntaxe

```sql
DELIMITER //

CREATE TRIGGER nom_du_trigger
{BEFORE | AFTER} {INSERT | UPDATE | DELETE}
ON nom_table
FOR EACH ROW
BEGIN
    -- instructions
END //

DELIMITER ;
```

- **Moment** : `BEFORE` (avant que la ligne soit écrite) ou `AFTER` (après).
- **Événement** : `INSERT`, `UPDATE` ou `DELETE`.
- `FOR EACH ROW` : le code s'exécute **une fois par ligne** concernée. Un `UPDATE` qui modifie 50 lignes déclenche le trigger 50 fois.

> **Astuce** : nomme tes triggers de façon explicite : `trg_<table>_<moment>_<événement>`, par exemple `trg_produit_before_update`.

Comme pour les procédures, le `DELIMITER` est nécessaire dès que le corps contient plusieurs instructions. Dans phpMyAdmin, utilise le champ « Délimiteur » de l'onglet SQL, ou l'onglet **Déclencheurs** de la table.

## NEW et OLD

Dans un trigger, on accède à la ligne concernée grâce à deux pseudo-enregistrements :

| Événement | `OLD` (valeurs avant) | `NEW` (valeurs après) |
|---|---|---|
| `INSERT` | n'existe pas | la ligne insérée |
| `UPDATE` | ligne avant modification | ligne après modification |
| `DELETE` | ligne supprimée | n'existe pas |

- `OLD` est toujours en **lecture seule**.
- `NEW` est **modifiable** uniquement dans un trigger **BEFORE** (`SET NEW.colonne = …`).

> **À retenir** : BEFORE sert à **vérifier ou corriger** la ligne avant son écriture. AFTER sert à **agir sur d'autres tables** une fois la ligne écrite avec succès.

## Exemple 1 — Corriger les données (BEFORE INSERT)

Le nom est toujours enregistré en majuscules, l'e-mail en minuscules, et la date d'inscription est remplie si elle est absente.

```sql
DELIMITER //
CREATE TRIGGER trg_client_before_insert
BEFORE INSERT ON client
FOR EACH ROW
BEGIN
    SET NEW.nom = UPPER(TRIM(NEW.nom));
    SET NEW.email = LOWER(TRIM(NEW.email));
    IF NEW.date_inscription IS NULL THEN
        SET NEW.date_inscription = CURDATE();
    END IF;
END //
DELIMITER ;

INSERT INTO client (nom, email) VALUES ('  dupont ', 'Dupont@Mail.FR');
SELECT nom, email, date_inscription FROM client WHERE email = 'dupont@mail.fr';
-- DUPONT | dupont@mail.fr | (date du jour)
```

## Exemple 2 — Refuser une opération (SIGNAL)

Un trigger peut **annuler** l'opération en levant une erreur avec `SIGNAL`. La ligne n'est alors pas écrite et l'instruction échoue.

```sql
DELIMITER //
CREATE TRIGGER trg_produit_before_update
BEFORE UPDATE ON produit
FOR EACH ROW
BEGIN
    IF NEW.prix <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Le prix doit être positif';
    END IF;
    -- Règle métier : une baisse de prix de plus de 50 % est interdite
    IF NEW.prix < OLD.prix * 0.5 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Baisse de prix supérieure à 50 % interdite';
    END IF;
END //
DELIMITER ;

UPDATE produit SET prix = 10 WHERE id_produit = 1;
-- ERROR 1644 (45000): Baisse de prix supérieure à 50 % interdite
```

> **Exemple** : c'est le seul moyen d'imposer une règle qui compare **l'ancienne et la nouvelle valeur**, ou qui utilise la date du jour : une contrainte `CHECK` ne sait pas faire ça.

## Exemple 3 — Contrôler à partir d'une autre table (BEFORE INSERT)

Avant d'ajouter une ligne de commande, on vérifie le stock et on **fige le prix** du produit au moment de l'achat.

```sql
DELIMITER //
CREATE TRIGGER trg_ligne_before_insert
BEFORE INSERT ON ligne_commande
FOR EACH ROW
BEGIN
    DECLARE v_stock INT;
    DECLARE v_prix DECIMAL(8,2);

    SELECT stock, prix INTO v_stock, v_prix
    FROM produit WHERE id_produit = NEW.id_produit;

    IF NEW.quantite <= 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'La quantité doit être supérieure à 0';
    END IF;

    IF v_stock < NEW.quantite THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuffisant pour ce produit';
    END IF;

    -- Le prix payé est celui du catalogue au moment de la commande
    SET NEW.prix_unitaire = v_prix;
END //
DELIMITER ;
```

## Exemple 4 — Répercuter sur une autre table (AFTER INSERT)

Une fois la ligne enregistrée, on décrémente le stock et on met à jour le montant de la commande.

```sql
DELIMITER //
CREATE TRIGGER trg_ligne_after_insert
AFTER INSERT ON ligne_commande
FOR EACH ROW
BEGIN
    UPDATE produit
    SET stock = stock - NEW.quantite
    WHERE id_produit = NEW.id_produit;

    UPDATE commande
    SET montant_total = montant_total + NEW.quantite * NEW.prix_unitaire
    WHERE id_commande = NEW.id_commande;
END //
DELIMITER ;

-- Test
INSERT INTO commande (id_client) VALUES (1);
INSERT INTO ligne_commande (id_commande, id_produit, quantite) VALUES (LAST_INSERT_ID(), 1, 2);
SELECT stock FROM produit WHERE id_produit = 1;       -- 13 (au lieu de 15)
SELECT montant_total FROM commande ORDER BY id_commande DESC LIMIT 1;   -- 159.80

INSERT INTO ligne_commande (id_commande, id_produit, quantite) VALUES (1, 2, 50);
-- ERROR 1644 (45000): Stock insuffisant pour ce produit
```

Pourquoi deux triggers ? Le BEFORE **vérifie et complète** la ligne ; le AFTER n'agit qu'une fois qu'on est **sûr** que la ligne a bien été insérée (si une contrainte avait échoué, le stock n'aurait pas été modifié).

## Exemple 5 — Annuler l'effet (AFTER DELETE et AFTER UPDATE)

Si on supprime ou modifie une ligne de commande, il faut **remettre le stock** et **recalculer** le montant.

```sql
DELIMITER //
CREATE TRIGGER trg_ligne_after_delete
AFTER DELETE ON ligne_commande
FOR EACH ROW
BEGIN
    UPDATE produit SET stock = stock + OLD.quantite
    WHERE id_produit = OLD.id_produit;

    UPDATE commande SET montant_total = montant_total - OLD.quantite * OLD.prix_unitaire
    WHERE id_commande = OLD.id_commande;
END //

CREATE TRIGGER trg_ligne_after_update
AFTER UPDATE ON ligne_commande
FOR EACH ROW
BEGIN
    -- on rend l'ancienne quantité et on retire la nouvelle
    UPDATE produit SET stock = stock + OLD.quantite WHERE id_produit = OLD.id_produit;
    UPDATE produit SET stock = stock - NEW.quantite WHERE id_produit = NEW.id_produit;

    UPDATE commande
    SET montant_total = montant_total - OLD.quantite * OLD.prix_unitaire
                                      + NEW.quantite * NEW.prix_unitaire
    WHERE id_commande = NEW.id_commande;
END //
DELIMITER ;
```

> **Attention** : quand on supprime une **commande**, ses lignes sont supprimées par `ON DELETE CASCADE`… mais **MySQL ne déclenche pas les triggers lors des actions en cascade des clés étrangères**. Le stock ne serait donc pas remis ! Solution : un trigger `BEFORE DELETE ON commande` qui remet le stock lui-même (voir les exercices corrigés).

## Exemple 6 — Historiser (AFTER UPDATE)

On garde la trace de chaque changement de prix : qui, quand, avant, après.

```sql
DELIMITER //
CREATE TRIGGER trg_produit_after_update
AFTER UPDATE ON produit
FOR EACH ROW
BEGIN
    IF NEW.prix <> OLD.prix THEN
        INSERT INTO historique_prix (id_produit, ancien_prix, nouveau_prix, utilisateur)
        VALUES (NEW.id_produit, OLD.prix, NEW.prix, CURRENT_USER());
    END IF;
END //
DELIMITER ;

UPDATE produit SET prix = 69.90 WHERE id_produit = 1;
UPDATE produit SET stock = 20 WHERE id_produit = 1;   -- pas d'historique : le prix n'a pas changé
SELECT * FROM historique_prix;
```

> **Astuce** : le test `IF NEW.prix <> OLD.prix` évite de remplir l'historique quand une autre colonne est modifiée. Attention si la colonne peut être `NULL` : utilise alors `NOT (NEW.prix <=> OLD.prix)` (`<=>` est l'égalité qui gère `NULL`).

C'est exactement ce que demandent les sujets d'examen du type « garder une trace des modifications pour l'audit » : c'est aussi un élément de **traçabilité** utile pour le RGPD et la cybersécurité.

## Exemple 7 — Archiver avant suppression (BEFORE DELETE)

```sql
DELIMITER //
CREATE TRIGGER trg_client_before_delete
BEFORE DELETE ON client
FOR EACH ROW
BEGIN
    IF EXISTS (SELECT 1 FROM commande WHERE id_client = OLD.id_client) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Impossible : ce client a des commandes';
    END IF;

    INSERT INTO client_archive (id_client, nom, email, date_suppression)
    VALUES (OLD.id_client, OLD.nom, OLD.email, NOW());
END //
DELIMITER ;
```

## BEFORE ou AFTER : comment choisir ?

| Je veux… | Moment |
|---|---|
| modifier la ligne en cours (`SET NEW.x`) | **BEFORE** |
| refuser l'opération selon une règle | **BEFORE** (on évite un travail inutile) |
| modifier / insérer dans **une autre table** | **AFTER** |
| historiser une modification réussie | **AFTER** |
| archiver une ligne avant qu'elle disparaisse | **BEFORE DELETE** ou **AFTER DELETE** (`OLD` existe dans les deux) |

## Triggers et transactions

Avec InnoDB, le trigger fait partie de **la même transaction** que l'instruction qui l'a déclenché :

- si le trigger lève une erreur (`SIGNAL`), l'instruction est **annulée**, y compris ce que le trigger avait déjà fait ;
- si l'instruction échoue après un trigger BEFORE, les modifications de ce trigger sont annulées aussi ;
- un trigger AFTER ne s'exécute que si l'opération a réussi.

Un trigger ne peut **pas** contenir `START TRANSACTION`, `COMMIT` ni `ROLLBACK`.

## Les limites des triggers MySQL

- Un trigger **ne peut pas modifier la table sur laquelle il est posé** avec un `UPDATE`/`INSERT`/`DELETE` (erreur 1442). Pour modifier la ligne courante, on utilise `SET NEW.colonne` dans un BEFORE.
- Pas de trigger sur un `SELECT`, ni sur une vue.
- Pas de `CALL` d'une procédure qui renvoie un résultat (`SELECT`) ou fait un `COMMIT`.
- Les actions `ON DELETE CASCADE` / `ON UPDATE CASCADE` **ne déclenchent pas** les triggers des tables enfants.
- `TRUNCATE TABLE` ne déclenche pas les triggers `DELETE`.
- Plusieurs triggers pour le même moment et le même événement sont permis (MySQL 5.7+) ; on règle l'ordre avec `FOLLOWS` ou `PRECEDES` :

```sql
CREATE TRIGGER trg_produit_before_update_2
BEFORE UPDATE ON produit
FOR EACH ROW
FOLLOWS trg_produit_before_update
SET NEW.libelle = TRIM(NEW.libelle);
```

(Une seule instruction : `BEGIN … END` et `DELIMITER` ne sont pas obligatoires.)

## Gérer les triggers

```sql
SHOW TRIGGERS FROM boutique;
SHOW TRIGGERS LIKE 'ligne%';            -- filtre sur le nom de la table
SHOW CREATE TRIGGER trg_ligne_after_insert;
SELECT TRIGGER_NAME, EVENT_MANIPULATION, ACTION_TIMING, EVENT_OBJECT_TABLE
FROM information_schema.TRIGGERS WHERE TRIGGER_SCHEMA = 'boutique';

DROP TRIGGER IF EXISTS trg_ligne_after_insert;
```

Il n'existe pas de `ALTER TRIGGER` : pour modifier un trigger, on le supprime puis on le recrée. Le droit nécessaire est le privilège `TRIGGER` sur la table.

## Récupérer l'erreur d'un trigger en PHP

```php
<?php
try {
    $stmt = $pdo->prepare('INSERT INTO ligne_commande (id_commande, id_produit, quantite) VALUES (?, ?, ?)');
    $stmt->execute([$idCommande, $idProduit, $quantite]);
} catch (PDOException $e) {
    if ($e->getCode() === '45000') {
        // Erreur métier levée par SIGNAL : on peut l'afficher à l'utilisateur
        $message = $e->errorInfo[2];          // "Stock insuffisant pour ce produit"
    } else {
        $message = 'Erreur technique, réessayez plus tard.';
        error_log($e->getMessage());
    }
}
```

## Bonnes pratiques

- Garder les triggers **courts et rapides** : ils s'exécutent pour chaque ligne.
- **Documenter** leur existence : un développeur qui ne les connaît pas sera surpris par des effets « magiques ».
- Ne pas mettre toute la logique applicative dans des triggers : ils sont parfaits pour l'**intégrité** et l'**audit**, moins pour des traitements complexes.
- Toujours tester les trois cas : insertion, modification, suppression.
- Penser aux opérations en masse (`UPDATE` sans `WHERE` = un déclenchement par ligne).

## Bonus : les événements planifiés

Un trigger réagit à une modification ; un **événement** s'exécute à une **date** ou à intervalle régulier (comme une tâche cron, mais dans MySQL).

```sql
SET GLOBAL event_scheduler = ON;

CREATE EVENT ev_purge_historique
ON SCHEDULE EVERY 1 DAY
STARTS '2026-01-01 03:00:00'
DO
  DELETE FROM historique_prix WHERE date_modif < NOW() - INTERVAL 2 YEAR;

SHOW EVENTS;
DROP EVENT ev_purge_historique;
```

## Résumé

| Notion | À savoir |
|---|---|
| Déclenchement | automatique, sur INSERT / UPDATE / DELETE |
| BEFORE | contrôler (`SIGNAL`) et corriger (`SET NEW.x`) |
| AFTER | agir sur d'autres tables, historiser |
| NEW / OLD | nouvelle / ancienne valeur ; `NEW` modifiable en BEFORE seulement |
| SIGNAL SQLSTATE '45000' | annule l'opération avec un message |
| Limites | pas de modif de la même table, pas déclenché par les CASCADE ni TRUNCATE |

## QCM

```qcm
? Quand un trigger s'exécute-t-il ?
- Quand on l'appelle avec CALL
+ Automatiquement lors d'un INSERT, UPDATE ou DELETE sur sa table
- Une fois par jour
- Au démarrage du serveur MySQL
> Pour une exécution planifiée, on utilise un événement (CREATE EVENT).

? Dans quel type de trigger peut-on modifier NEW.colonne ?
+ BEFORE
- AFTER
- Les deux
- Aucun
> En AFTER, la ligne est déjà écrite : NEW est en lecture seule.

? Dans un trigger sur INSERT, que contient OLD ?
- L'ancienne ligne
- La ligne insérée
+ Rien : OLD n'existe pas pour un INSERT
- La dernière ligne de la table
> OLD existe pour UPDATE et DELETE ; NEW pour INSERT et UPDATE.

? Comment un trigger peut-il empêcher une opération ?
- RETURN FALSE
- ROLLBACK
+ SIGNAL SQLSTATE '45000'
- DELETE NEW
> L'instruction échoue avec le message défini ; ROLLBACK est interdit dans un trigger.

? Quelles opérations ne déclenchent PAS les triggers DELETE d'une table enfant ?
+ Un ON DELETE CASCADE depuis la table parent
+ Un TRUNCATE TABLE
- Un DELETE avec WHERE
- Un DELETE sans WHERE
> Pour gérer ces cas, on place un trigger BEFORE DELETE sur la table parent.

? Un UPDATE modifie 20 lignes. Combien de fois un trigger FOR EACH ROW s'exécute-t-il ?
- 1
+ 20
- 0
- 2
> Le trigger s'exécute pour chaque ligne concernée.
```
