---
title: Transactions et contraintes d'intégrité
summary: Garantir la cohérence des données avec les contraintes (NOT NULL, UNIQUE, CHECK, clés étrangères, ON DELETE) et les transactions ACID, y compris depuis PHP avec PDO.
level: intermediaire
---
## L'intégrité des données

Une base doit refuser les données incohérentes. On le garantit à trois niveaux :

1. les **contraintes** déclarées dans les tables (ce cours) ;
2. les **transactions** pour les opérations en plusieurs étapes (ce cours) ;
3. les **triggers** pour les règles métier plus complexes (cours suivant).

## Les contraintes

```sql
CREATE TABLE produit (
  id_produit INT AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(20) NOT NULL UNIQUE,
  libelle VARCHAR(100) NOT NULL,
  prix DECIMAL(8,2) NOT NULL,
  stock INT NOT NULL DEFAULT 0,
  categorie VARCHAR(30) NOT NULL DEFAULT 'Divers',
  CONSTRAINT chk_prix CHECK (prix >= 0),
  CONSTRAINT chk_stock CHECK (stock >= 0)
);
```

| Contrainte | Rôle |
|---|---|
| `PRIMARY KEY` | identifiant unique, non nul |
| `NOT NULL` | valeur obligatoire |
| `UNIQUE` | pas de doublon (ex. : e-mail) |
| `DEFAULT` | valeur par défaut |
| `CHECK` | condition à respecter (appliquée par MySQL depuis la version 8.0.16) |
| `FOREIGN KEY` | la valeur doit exister dans la table référencée |

## Les clés étrangères et leurs actions

Que se passe-t-il si on supprime un client qui a des commandes ?

```sql
CREATE TABLE commande (
  id_commande INT AUTO_INCREMENT PRIMARY KEY,
  date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  id_client INT NOT NULL,
  CONSTRAINT fk_commande_client FOREIGN KEY (id_client)
    REFERENCES client(id_client)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
);
```

| Action | Effet à la suppression du parent |
|---|---|
| `RESTRICT` / `NO ACTION` (défaut) | suppression **refusée** s'il existe des enfants |
| `CASCADE` | les enfants sont **supprimés** aussi |
| `SET NULL` | la clé étrangère des enfants passe à `NULL` |

> **Exemple** : pour les lignes d'une commande, `ON DELETE CASCADE` est logique (supprimer une commande supprime ses lignes). Pour les commandes d'un client, `RESTRICT` est plus prudent (on garde l'historique comptable).

Modifier une table existante :

```sql
ALTER TABLE ligne_commande
  ADD CONSTRAINT fk_ligne_commande FOREIGN KEY (id_commande)
  REFERENCES commande(id_commande) ON DELETE CASCADE;

ALTER TABLE client ADD CONSTRAINT uq_client_email UNIQUE (email);
ALTER TABLE produit DROP CHECK chk_stock;
```

> **Attention** : les clés étrangères ne fonctionnent qu'avec le moteur **InnoDB** (le moteur par défaut de MySQL), pas MyISAM.

## Les transactions

Une **transaction** est un groupe d'instructions qui s'exécute **entièrement ou pas du tout**.

Exemple classique : un virement. Débiter un compte puis créditer l'autre. Si le serveur plante entre les deux, l'argent disparaît… sauf avec une transaction.

```sql
START TRANSACTION;

UPDATE compte SET solde = solde - 200 WHERE id_compte = 1;
UPDATE compte SET solde = solde + 200 WHERE id_compte = 2;

COMMIT;      -- valide définitivement
-- ou
ROLLBACK;    -- annule tout depuis START TRANSACTION
```

On peut aussi poser un point de sauvegarde intermédiaire :

```sql
START TRANSACTION;
INSERT INTO commande (id_client) VALUES (3);
SAVEPOINT apres_commande;
INSERT INTO ligne_commande VALUES (LAST_INSERT_ID(), 99, 1, 10.00);
ROLLBACK TO apres_commande;   -- annule seulement la ligne
COMMIT;
```

## Les propriétés ACID

| Lettre | Propriété | Signification |
|---|---|---|
| **A** | Atomicité | tout ou rien |
| **C** | Cohérence | la base passe d'un état valide à un autre état valide |
| **I** | Isolation | les transactions simultanées ne se voient pas en cours |
| **D** | Durabilité | une fois validée, la modification survit à une panne |

Niveaux d'isolation (du plus permissif au plus strict) : `READ UNCOMMITTED`, `READ COMMITTED`, `REPEATABLE READ` (défaut MySQL), `SERIALIZABLE`.

> **À retenir** : par défaut MySQL est en mode **autocommit** : chaque instruction est validée immédiatement. `START TRANSACTION` suspend ce mode jusqu'au `COMMIT` ou `ROLLBACK`.

## Transactions avec PDO

```php
<?php
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('INSERT INTO commande (id_client) VALUES (?)');
    $stmt->execute([$idClient]);
    $idCommande = $pdo->lastInsertId();

    $ligne = $pdo->prepare('INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?,?,?,?)');
    $stock = $pdo->prepare('UPDATE produit SET stock = stock - ? WHERE id_produit = ? AND stock >= ?');

    foreach ($panier as $p) {
        $stock->execute([$p['qte'], $p['id'], $p['qte']]);
        if ($stock->rowCount() === 0) {
            throw new RuntimeException("Stock insuffisant pour le produit {$p['id']}");
        }
        $ligne->execute([$idCommande, $p['id'], $p['qte'], $p['prix']]);
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();            // rien n'a été enregistré
    echo 'Commande annulée : ' . $e->getMessage();
}
```

## Les verrous

Pour éviter que deux clients achètent en même temps le dernier article :

```sql
START TRANSACTION;
SELECT stock FROM produit WHERE id_produit = 5 FOR UPDATE;  -- verrouille la ligne
-- … vérification et mise à jour …
COMMIT;   -- libère le verrou
```

Si deux transactions s'attendent mutuellement, MySQL détecte un **interblocage** (*deadlock*) et annule l'une d'elles.

## Exercices

1. Ajoute à la table `client` une contrainte qui interdit une date d'inscription dans le futur. Est-ce possible avec `CHECK` ? (Indice : les fonctions comme `CURDATE()` y sont interdites → il faudra un trigger.)
2. Écris la transaction SQL qui transfère 5 unités de stock du produit 1 au produit 2.
3. Choisis l'action `ON DELETE` la plus adaptée pour : les lignes d'une facture, les factures d'un client, le responsable d'un employé.

## QCM

```qcm
? Que signifie le A de ACID ?
+ Atomicité : tout ou rien
- Authentification
- Automatisation
- Accessibilité
> Les autres : Cohérence, Isolation, Durabilité.

? Quelle instruction annule toutes les modifications depuis START TRANSACTION ?
- COMMIT
+ ROLLBACK
- DELETE
- UNDO
> COMMIT les valide définitivement.

? Quelle action ON DELETE supprime automatiquement les lignes enfants ?
- RESTRICT
+ CASCADE
- SET NULL
- NO ACTION
> Pratique pour les lignes d'une commande ; dangereux pour l'historique comptable.

? Avec quel moteur MySQL les clés étrangères et les transactions fonctionnent-elles ?
+ InnoDB
- MyISAM
- CSV
- MEMORY
> InnoDB est le moteur par défaut de MySQL.

? Pourquoi `CHECK (date_inscription <= CURDATE())` est-il refusé par MySQL ?
- La syntaxe CHECK n'existe pas
+ Les fonctions non déterministes comme CURDATE() sont interdites dans un CHECK
- Les dates ne peuvent pas être comparées
- Il faut écrire NOW()
> Il faut alors utiliser un trigger BEFORE INSERT / BEFORE UPDATE.
```
