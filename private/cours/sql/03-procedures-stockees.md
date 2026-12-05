---
title: Les procédures stockées
summary: Définition et avantages d'une procédure stockée, sa syntaxe, les paramètres IN, OUT et INOUT, l'appel avec CALL, la récupération d'un résultat dans une variable de session, et des exemples sur une base de rayons et de produits puis sur une base d'étudiants.
level: intermediaire
---
## Définition

Une **procédure stockée** est une suite d'instructions SQL enregistrée dans la base sous un nom. Comme une procédure dans un langage de programmation, elle réalise un traitement précis et peut être appelée autant de fois qu'on veut.

Une fois créée, elle est conservée dans la base au même titre qu'une table.

## Les avantages

- **Moins d'échanges** entre l'application et le serveur : un seul appel exécute tout un traitement.
- **Un code SQL mieux structuré** : le traitement est écrit une fois, dans la base, et toutes les applications (PHP, Java…) l'utilisent.
- **Une exécution plus rapide** : la procédure est analysée une fois et réutilisée.
- **Plus de sécurité** : on peut autoriser un utilisateur à appeler une procédure sans lui donner accès direct aux tables.

## Syntaxe

```sql
DELIMITER $
CREATE PROCEDURE nomProcedure (paramètres)
BEGIN
    -- instructions
END $
DELIMITER ;

CALL nomProcedure (valeurs);
DROP PROCEDURE IF EXISTS nomProcedure;
```

## Les paramètres

| Mode | Sens | Exemple |
|---|---|---|
| `IN` | La valeur est fournie à la procédure, qui l'utilise. C'est le mode par défaut. | `IN p_libelle VARCHAR(50)` |
| `OUT` | La procédure calcule la valeur et la renvoie à l'appelant. | `OUT p_nb INT` |
| `INOUT` | La valeur est fournie, modifiée par la procédure, et renvoyée. | `INOUT p_compteur INT` |

> **Astuce** : préfixe les paramètres par `p_` (`p_idrayon`). Sinon, un paramètre qui porte le même nom qu'une colonne rend la requête ambiguë, et MySQL utilise le paramètre partout, ce qui donne des résultats faux sans message d'erreur.

## Exemple 1 : compter les produits d'un rayon

```text
Rayon (idRayon, nomRayon, nbProd)
Produit (reference, designation, prix, quantite, #idRayon)
```

La procédure calcule le nombre de produits du rayon reçu en paramètre et met à jour la colonne `nbProd`.

```sql
DELIMITER $
CREATE PROCEDURE compteProduit (IN p_idRayon INT)
BEGIN
    DECLARE nb INT;
    SELECT COUNT(*) INTO nb FROM Produit WHERE idRayon = p_idRayon;
    UPDATE Rayon SET nbProd = nb WHERE idRayon = p_idRayon;
END $
DELIMITER ;

CALL compteProduit(1);
```

## Exemple 2 : une base d'étudiants

```text
promotion (idpromotion, libelle, salle, nbetudiants, budget)
etudiant (idetudiant, nom, prenom, email, montant, #idpromotion)
```

### Sans paramètre : afficher les étudiants et leur promotion

```sql
DELIMITER $
CREATE PROCEDURE afficher_etudiants ()
BEGIN
    SELECT e.nom, e.prenom, p.libelle
    FROM etudiant e
    INNER JOIN promotion p ON e.idpromotion = p.idpromotion;
END $
DELIMITER ;

CALL afficher_etudiants();
```

### Un paramètre IN : les étudiants d'une promotion

```sql
DELIMITER $
CREATE PROCEDURE liste_etudiants (IN p_libelle VARCHAR(50))
BEGIN
    SELECT e.nom, e.prenom, e.email
    FROM etudiant e
    INNER JOIN promotion p ON e.idpromotion = p.idpromotion
    WHERE p.libelle = p_libelle;
END $
DELIMITER ;

CALL liste_etudiants('SLAM2');
CALL liste_etudiants('SISR2');
```

### Un paramètre OUT : compter les étudiants au-dessus d'un montant

```sql
DELIMITER $
CREATE PROCEDURE nb_etudiants_montant (IN p_montant FLOAT, OUT p_nb INT)
BEGIN
    SELECT COUNT(*) INTO p_nb FROM etudiant WHERE montant >= p_montant;
END $
DELIMITER ;

CALL nb_etudiants_montant(6500, @resultat);
SELECT @resultat;
```

Le résultat est renvoyé dans la variable de session `@resultat`, que l'on lit ensuite avec un `SELECT`.

### Un paramètre INOUT

```sql
DELIMITER $
CREATE PROCEDURE augmenter (INOUT p_valeur FLOAT, IN p_taux FLOAT)
BEGIN
    SET p_valeur = p_valeur * (1 + p_taux / 100);
END $
DELIMITER ;

SET @prix = 100;
CALL augmenter(@prix, 5);
SELECT @prix;      -- 105
```

## Appeler une procédure depuis PHP

```php
<?php
$exec = $pdo->prepare("CALL liste_etudiants(:libelle)");
$exec->execute(array(":libelle" => "SLAM2"));
$etudiants = $exec->fetchAll(PDO::FETCH_ASSOC);
```

## Exercices

1. Écris une procédure `ajouter_etudiant` qui reçoit le nom, le prénom, le montant et le libellé de la promotion, retrouve l'identifiant de la promotion et insère l'étudiant.
2. Écris une procédure qui renvoie en sortie le montant total et le montant moyen payés par les étudiants d'une promotion.
3. Écris une procédure qui transfère un étudiant d'une promotion à une autre et met à jour le `nbetudiants` des deux promotions.

## QCM

```qcm
? Où une procédure stockée est-elle enregistrée ?
- Dans un fichier PHP
+ Dans la base de données
- Dans le navigateur
- Dans un fichier .sql obligatoirement
> Elle fait partie de la base, comme les tables et les vues.

? Comment exécute-t-on une procédure stockée ?
- EXEC nomProc
+ CALL nomProc(...)
- RUN nomProc
- SELECT nomProc
> EXEC est la syntaxe de SQL Server.

? Quel mode de paramètre permet à la procédure de renvoyer un résultat à l'appelant ?
- IN
+ OUT
- RETURN
- BACK
> INOUT le permet aussi, en recevant une valeur de départ.

? Comment récupère-t-on la valeur d'un paramètre OUT après l'appel ?
+ En passant une variable @resultat puis en faisant SELECT @resultat
- Avec RETURN
- Elle s'affiche automatiquement
- Avec FETCH
> La variable de session reste disponible pendant la connexion.

? Quel est le mode par défaut d'un paramètre ?
+ IN
- OUT
- INOUT
- Aucun, il faut toujours le préciser
> Un paramètre sans mode est un paramètre d'entrée.

? Pourquoi préfixer les paramètres par p_ ?
- Parce que MySQL l'exige
+ Pour éviter la confusion entre un paramètre et une colonne du même nom
- Pour les rendre plus rapides
- Pour les rendre publics
> Avec un nom identique, la condition WHERE idRayon = idRayon serait toujours vraie.

? Quel est un avantage des procédures stockées ?
- Elles remplacent les tables
+ Un seul appel exécute tout un traitement côté serveur
- Elles fonctionnent sans base de données
- Elles s'écrivent en Java
> On limite les échanges entre l'application et le serveur.
```
