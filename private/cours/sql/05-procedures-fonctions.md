---
title: Procédures stockées et fonctions
summary: Écrire du code dans MySQL : procédures avec paramètres IN/OUT, variables, conditions, boucles, curseurs, fonctions, gestion des erreurs et appel depuis PHP.
level: avance
---
## Pourquoi du code dans la base ?

Une **procédure stockée** est un programme enregistré **dans le serveur MySQL**, qu'on appelle par son nom.

- **Centraliser** les règles métier : toutes les applications (site PHP, appli Java, script) utilisent la même logique.
- **Performance** : moins d'allers-retours entre l'application et la base.
- **Sécurité** : on peut donner le droit d'exécuter une procédure sans donner l'accès direct aux tables.

> **À retenir** : procédures, fonctions et triggers forment la **programmation côté serveur de base de données** (au programme du bloc 2 SLAM).

## Le DELIMITER

Le corps d'une procédure contient des `;`. Pour que le client MySQL ne coupe pas l'instruction au premier `;`, on change temporairement le délimiteur :

```sql
DELIMITER //

CREATE PROCEDURE p_bonjour()
BEGIN
    SELECT 'Bonjour depuis MySQL !' AS message;
END //

DELIMITER ;

CALL p_bonjour();
```

> **Astuce** : dans phpMyAdmin, onglet SQL, renseigne le champ **« Délimiteur »** sous la zone de texte (par exemple `//`) au lieu d'écrire la ligne `DELIMITER`. Ou utilise l'onglet **Routines** de la base.

## Les paramètres

| Mode | Rôle |
|---|---|
| `IN` (défaut) | valeur fournie à la procédure |
| `OUT` | valeur renvoyée par la procédure |
| `INOUT` | fournie puis modifiée |

```sql
DELIMITER //
CREATE PROCEDURE p_commandes_client(IN p_id_client INT)
BEGIN
    SELECT id_commande, date_commande
    FROM commande
    WHERE id_client = p_id_client
    ORDER BY date_commande DESC;
END //

CREATE PROCEDURE p_nb_commandes(IN p_id_client INT, OUT p_nb INT)
BEGIN
    SELECT COUNT(*) INTO p_nb FROM commande WHERE id_client = p_id_client;
END //
DELIMITER ;

CALL p_commandes_client(1);

CALL p_nb_commandes(1, @nb);   -- @nb : variable de session
SELECT @nb;
```

> **Piège** : préfixe tes paramètres (`p_`) ou tes variables (`v_`). Un paramètre nommé `id_client` serait confondu avec la colonne `id_client` dans le `WHERE`… et la condition serait toujours vraie !

## Variables, conditions et boucles

```sql
DELIMITER //
CREATE PROCEDURE p_appliquer_remise(IN p_categorie VARCHAR(30), IN p_taux DECIMAL(4,2))
BEGIN
    DECLARE v_nb INT DEFAULT 0;

    IF p_taux <= 0 OR p_taux > 0.5 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Taux de remise invalide (entre 0 et 50 %)';
    END IF;

    UPDATE produit SET prix = ROUND(prix * (1 - p_taux), 2) WHERE categorie = p_categorie;
    SET v_nb = ROW_COUNT();       -- nombre de lignes modifiées

    SELECT CONCAT(v_nb, ' produit(s) remisé(s)') AS resultat;
END //
DELIMITER ;

CALL p_appliquer_remise('Accessoires', 0.10);
```

Structures disponibles :

```sql
-- Condition
IF v_stock = 0 THEN
    SET v_etat = 'rupture';
ELSEIF v_stock < 10 THEN
    SET v_etat = 'faible';
ELSE
    SET v_etat = 'ok';
END IF;

-- Choix multiple
CASE v_categorie
    WHEN 'Livre' THEN SET v_tva = 0.055;
    ELSE SET v_tva = 0.20;
END CASE;

-- Boucle TANT QUE
WHILE v_i <= 10 DO
    SET v_i = v_i + 1;
END WHILE;

-- Boucle avec sortie explicite
ma_boucle: LOOP
    SET v_i = v_i + 1;
    IF v_i > 10 THEN LEAVE ma_boucle; END IF;
END LOOP;
```

## Les fonctions stockées

Une **fonction** renvoie **une seule valeur** et s'utilise **dans une requête**, comme `UPPER()` ou `ROUND()`.

```sql
DELIMITER //
CREATE FUNCTION f_prix_ttc(p_prix_ht DECIMAL(8,2), p_categorie VARCHAR(30))
RETURNS DECIMAL(8,2)
DETERMINISTIC
BEGIN
    DECLARE v_taux DECIMAL(4,3);
    IF p_categorie = 'Livre' THEN
        SET v_taux = 0.055;
    ELSE
        SET v_taux = 0.20;
    END IF;
    RETURN ROUND(p_prix_ht * (1 + v_taux), 2);
END //

CREATE FUNCTION f_ca_client(p_id_client INT)
RETURNS DECIMAL(10,2)
READS SQL DATA
BEGIN
    DECLARE v_ca DECIMAL(10,2);
    SELECT IFNULL(SUM(l.quantite * l.prix_unitaire), 0) INTO v_ca
    FROM commande c JOIN ligne_commande l ON l.id_commande = c.id_commande
    WHERE c.id_client = p_id_client;
    RETURN v_ca;
END //
DELIMITER ;

SELECT libelle, prix, f_prix_ttc(prix, categorie) AS prix_ttc FROM produit;
SELECT nom, f_ca_client(id_client) AS ca FROM client ORDER BY ca DESC;
```

| | Procédure | Fonction |
|---|---|---|
| Appel | `CALL p(...)` | dans un `SELECT`, `WHERE`… |
| Retour | aucun, ou via `OUT`, ou des résultats de `SELECT` | une seule valeur (`RETURN`) |
| Transactions | autorisées | interdites |

> **Attention** : MySQL exige qu'une fonction déclare `DETERMINISTIC` (même entrée = même sortie), `READS SQL DATA` ou `NO SQL`, sinon la création peut être refusée quand la journalisation binaire est active.

## Gérer les erreurs

`SIGNAL` **lève** une erreur personnalisée ; un `HANDLER` **intercepte** une erreur.

```sql
DELIMITER //
CREATE PROCEDURE p_passer_commande(IN p_id_client INT, IN p_id_produit INT, IN p_qte INT)
BEGIN
    DECLARE v_prix DECIMAL(8,2);
    DECLARE v_stock INT;

    -- En cas d'erreur SQL : on annule tout et on relance l'erreur
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT prix, stock INTO v_prix, v_stock
    FROM produit WHERE id_produit = p_id_produit FOR UPDATE;

    IF v_stock IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Produit inconnu';
    ELSEIF v_stock < p_qte THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stock insuffisant';
    END IF;

    INSERT INTO commande (id_client) VALUES (p_id_client);
    INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire)
    VALUES (LAST_INSERT_ID(), p_id_produit, p_qte, v_prix);
    UPDATE produit SET stock = stock - p_qte WHERE id_produit = p_id_produit;

    COMMIT;
END //
DELIMITER ;

CALL p_passer_commande(1, 2, 3);
```

`SQLSTATE '45000'` est le code réservé aux **erreurs définies par l'utilisateur**.

## Les curseurs

Un **curseur** permet de parcourir **ligne par ligne** le résultat d'un `SELECT`.

```sql
DELIMITER //
CREATE PROCEDURE p_relance_stocks()
BEGIN
    DECLARE v_fini BOOLEAN DEFAULT FALSE;
    DECLARE v_id INT;
    DECLARE v_libelle VARCHAR(100);
    DECLARE cur CURSOR FOR SELECT id_produit, libelle FROM produit WHERE stock < 5;
    DECLARE CONTINUE HANDLER FOR NOT FOUND SET v_fini = TRUE;

    OPEN cur;
    lecture: LOOP
        FETCH cur INTO v_id, v_libelle;
        IF v_fini THEN
            LEAVE lecture;
        END IF;
        INSERT INTO alerte_stock (id_produit, message)
        VALUES (v_id, CONCAT('Réapprovisionner : ', v_libelle));
    END LOOP;
    CLOSE cur;
END //
DELIMITER ;
```

Ordre obligatoire des déclarations : **variables**, puis **curseurs**, puis **handlers**.

> **Astuce** : un curseur est lent. Si une seule requête ensembliste suffit (`INSERT … SELECT …`), préfère-la : `INSERT INTO alerte_stock (id_produit, message) SELECT id_produit, CONCAT('Réapprovisionner : ', libelle) FROM produit WHERE stock < 5;`

## Appeler une procédure depuis PHP

```php
<?php
// Procédure avec paramètres IN
$stmt = $pdo->prepare('CALL p_passer_commande(?, ?, ?)');
try {
    $stmt->execute([$idClient, $idProduit, $quantite]);
} catch (PDOException $e) {
    // Le MESSAGE_TEXT du SIGNAL se retrouve dans le message de l'exception
    echo 'Erreur : ' . $e->getMessage();
}

// Procédure qui renvoie un SELECT
$stmt = $pdo->prepare('CALL p_commandes_client(?)');
$stmt->execute([$idClient]);
$commandes = $stmt->fetchAll();
$stmt->closeCursor();   // indispensable avant la requête suivante

// Paramètre OUT : via une variable de session
$pdo->prepare('CALL p_nb_commandes(?, @nb)')->execute([$idClient]);
$nb = $pdo->query('SELECT @nb')->fetchColumn();

// Fonction stockée
$ca = $pdo->prepare('SELECT f_ca_client(?)');
$ca->execute([$idClient]);
echo $ca->fetchColumn();
```

## Gérer les routines

```sql
SHOW PROCEDURE STATUS WHERE Db = 'boutique';
SHOW FUNCTION STATUS WHERE Db = 'boutique';
SHOW CREATE PROCEDURE p_passer_commande;
DROP PROCEDURE IF EXISTS p_passer_commande;
DROP FUNCTION IF EXISTS f_prix_ttc;
GRANT EXECUTE ON PROCEDURE boutique.p_passer_commande TO 'appli'@'localhost';
```

Il n'y a pas de `ALTER PROCEDURE` pour modifier le corps : on fait `DROP` puis `CREATE`.

## Exercices

1. Écris une fonction `f_age(date_naissance DATE)` qui renvoie l'âge en années (indice : `TIMESTAMPDIFF(YEAR, …, CURDATE())`).
2. Écris une procédure `p_augmenter_prix(IN p_categorie, IN p_pourcentage)` qui refuse un pourcentage négatif avec `SIGNAL`.
3. Écris une procédure `p_stats_client(IN p_id, OUT p_nb_commandes, OUT p_ca)` et appelle-la depuis PHP.
4. Réécris `p_relance_stocks` sans curseur.

## QCM

```qcm
? Pourquoi utilise-t-on DELIMITER avant de créer une procédure ?
+ Pour que les ; du corps de la procédure ne terminent pas l'instruction CREATE
- Pour accélérer la procédure
- Pour la rendre publique
- C'est obligatoire dans phpMyAdmin uniquement
> Dans phpMyAdmin, on remplit plutôt le champ « Délimiteur ».

? Comment appelle-t-on une procédure stockée ?
- SELECT ma_procedure()
+ CALL ma_procedure()
- EXEC FUNCTION ma_procedure
- RUN ma_procedure
> Une fonction stockée, elle, s'utilise dans un SELECT.

? Quel mode de paramètre permet à une procédure de renvoyer une valeur à l'appelant ?
- IN
+ OUT
- RETURN
- VAR
> On récupère la valeur dans une variable de session : `CALL p(1, @nb); SELECT @nb;`

? Quel SQLSTATE est réservé aux erreurs définies par l'utilisateur avec SIGNAL ?
- 00000
- 23000
+ 45000
- 42S02
> `SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = '…';`

? Pourquoi préfixer les paramètres (p_id_client) ?
+ Pour éviter la confusion avec une colonne du même nom
- C'est imposé par MySQL
- Pour qu'ils soient plus rapides
- Pour les rendre obligatoires
> `WHERE id_client = id_client` serait toujours vrai si le paramètre portait le nom de la colonne.
```
