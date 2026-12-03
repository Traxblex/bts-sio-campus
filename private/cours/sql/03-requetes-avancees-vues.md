---
title: Requêtes avancées, vues et index
summary: Sous-requêtes corrélées, EXISTS, UNION, CASE, fonctions de date et de texte, vues SQL et index pour accélérer les requêtes.
level: intermediaire
---
## La base d'exemple

On utilise une base « boutique » :

```text
client (id_client, nom, ville, date_inscription)
produit (id_produit, libelle, prix, stock, categorie)
commande (id_commande, date_commande, #id_client)
ligne_commande (#id_commande, #id_produit, quantite, prix_unitaire)
```

## Sous-requêtes avec IN et NOT IN

```sql
-- Clients ayant passé au moins une commande
SELECT nom FROM client
WHERE id_client IN (SELECT id_client FROM commande);

-- Produits jamais commandés
SELECT libelle FROM produit
WHERE id_produit NOT IN (SELECT id_produit FROM ligne_commande);
```

> **Piège** : si la sous-requête d'un `NOT IN` renvoie une valeur `NULL`, le résultat est **vide**. `NOT EXISTS` n'a pas ce problème.

## Sous-requêtes corrélées et EXISTS

Une sous-requête **corrélée** fait référence à la requête principale : elle est réévaluée pour chaque ligne.

```sql
-- Produits plus chers que la moyenne de LEUR catégorie
SELECT p.libelle, p.prix, p.categorie
FROM produit p
WHERE p.prix > (SELECT AVG(p2.prix) FROM produit p2 WHERE p2.categorie = p.categorie);

-- Clients sans commande depuis le 1er janvier
SELECT c.nom FROM client c
WHERE NOT EXISTS (
  SELECT 1 FROM commande co
  WHERE co.id_client = c.id_client AND co.date_commande >= '2026-01-01'
);
```

## Sous-requête dans le FROM (table dérivée)

```sql
-- Moyenne des chiffres d'affaires par client
SELECT AVG(ca) AS ca_moyen
FROM (
  SELECT co.id_client, SUM(l.quantite * l.prix_unitaire) AS ca
  FROM commande co JOIN ligne_commande l ON l.id_commande = co.id_commande
  GROUP BY co.id_client
) AS ca_par_client;
```

## UNION

```sql
SELECT nom, 'client' AS type FROM client
UNION
SELECT nom, 'fournisseur' FROM fournisseur
ORDER BY nom;
```

`UNION` supprime les doublons, `UNION ALL` les garde (plus rapide). Les deux requêtes doivent avoir le même nombre de colonnes.

## CASE : des conditions dans une requête

```sql
SELECT libelle, stock,
  CASE
    WHEN stock = 0 THEN 'Rupture'
    WHEN stock < 10 THEN 'Stock faible'
    ELSE 'OK'
  END AS etat_stock
FROM produit;
```

## Fonctions utiles (MySQL)

| Fonction | Exemple | Résultat |
|---|---|---|
| `CONCAT` | `CONCAT(prenom, ' ', nom)` | Léa Martin |
| `UPPER` / `LOWER` | `UPPER(nom)` | MARTIN |
| `SUBSTRING` | `SUBSTRING('BTS SIO', 5, 3)` | SIO |
| `LENGTH` | `LENGTH('abc')` | 3 |
| `ROUND` | `ROUND(12.456, 2)` | 12.46 |
| `NOW()` / `CURDATE()` | date et heure / date du jour | |
| `YEAR`, `MONTH` | `YEAR(date_commande)` | 2026 |
| `DATEDIFF` | `DATEDIFF(CURDATE(), date_inscription)` | nombre de jours |
| `DATE_ADD` | `DATE_ADD(CURDATE(), INTERVAL 30 DAY)` | dans 30 jours |
| `IFNULL` / `COALESCE` | `IFNULL(ville, 'inconnue')` | |

```sql
-- Chiffre d'affaires par mois de l'année 2026
SELECT MONTH(co.date_commande) AS mois,
       ROUND(SUM(l.quantite * l.prix_unitaire), 2) AS ca
FROM commande co
JOIN ligne_commande l ON l.id_commande = co.id_commande
WHERE YEAR(co.date_commande) = 2026
GROUP BY MONTH(co.date_commande)
ORDER BY mois;
```

## Les vues

Une **vue** est une requête enregistrée qu'on interroge comme une table. Elle ne stocke pas de données (elle est recalculée à chaque appel).

```sql
CREATE VIEW v_ca_client AS
SELECT c.id_client, c.nom,
       COUNT(DISTINCT co.id_commande) AS nb_commandes,
       IFNULL(SUM(l.quantite * l.prix_unitaire), 0) AS ca
FROM client c
LEFT JOIN commande co ON co.id_client = c.id_client
LEFT JOIN ligne_commande l ON l.id_commande = co.id_commande
GROUP BY c.id_client, c.nom;

-- Utilisation
SELECT * FROM v_ca_client WHERE ca > 500 ORDER BY ca DESC;

DROP VIEW v_ca_client;
```

Intérêts des vues :

- **simplifier** des requêtes complexes souvent utilisées ;
- **sécuriser** : on donne à un utilisateur le droit de lire la vue, sans accès aux tables (et donc aux colonnes sensibles) ;
- **masquer** les changements de structure aux applications.

```sql
-- Le service marketing voit les clients, sans les données personnelles
CREATE VIEW v_clients_marketing AS SELECT id_client, ville, date_inscription FROM client;
GRANT SELECT ON boutique.v_clients_marketing TO 'marketing'@'localhost';
```

## Les index

Un **index** est une structure (arbre B) qui permet de retrouver des lignes sans parcourir toute la table, comme l'index d'un livre.

```sql
CREATE INDEX idx_client_ville ON client(ville);
CREATE UNIQUE INDEX idx_client_email ON client(email);

-- Voir si une requête utilise un index
EXPLAIN SELECT * FROM client WHERE ville = 'Lyon';
```

- Les clés primaires et les contraintes `UNIQUE` sont **automatiquement** indexées ; MySQL indexe aussi les clés étrangères.
- On indexe les colonnes souvent utilisées dans `WHERE`, `JOIN`, `ORDER BY`.

> **Attention** : chaque index **ralentit les écritures** (INSERT, UPDATE, DELETE) et prend de la place. On n'indexe pas tout !

## Exercices

1. Liste des produits dont le prix est supérieur au prix de tous les produits de la catégorie « Accessoires » (utilise `ALL` ou `MAX`).
2. Pour chaque client, son nombre de commandes, y compris 0.
3. Crée une vue `v_produits_a_commander` listant les produits dont le stock est inférieur à 5.
4. Affiche « Nouveau » pour les clients inscrits depuis moins de 30 jours, « Fidèle » sinon.

## QCM

```qcm
? Qu'est-ce qu'une sous-requête corrélée ?
+ Une sous-requête qui fait référence à une colonne de la requête principale
- Une sous-requête dans le FROM
- Une requête avec UNION
- Une requête sur une vue
> Elle est réévaluée pour chaque ligne de la requête principale.

? Pourquoi NOT EXISTS est-il souvent plus sûr que NOT IN ?
- Il est plus court à écrire
+ NOT IN renvoie un résultat vide si la sous-requête contient un NULL
- NOT IN n'existe pas en MySQL
- NOT EXISTS trie les résultats
> Avec NULL, la comparaison devient « inconnue » et aucune ligne ne passe.

? Quelle différence entre UNION et UNION ALL ?
+ UNION supprime les doublons, UNION ALL les garde
- UNION ALL supprime les doublons
- UNION trie par la clé primaire
- Aucune
> UNION ALL est plus rapide puisqu'il n'a pas à dédoublonner.

? Qu'est-ce qu'une vue SQL ?
- Une copie physique d'une table
+ Une requête enregistrée qu'on interroge comme une table
- Un index
- Un trigger
> Elle ne stocke pas de données : elle est recalculée à chaque utilisation.

? Quel est l'inconvénient des index ?
- Ils ralentissent les SELECT
+ Ils ralentissent les écritures et occupent de l'espace
- Ils suppriment les doublons
- Ils empêchent les jointures
> Chaque INSERT, UPDATE ou DELETE doit aussi mettre à jour les index.
```
