---
title: SQL : requêtes, jointures et agrégats
summary: Du modèle relationnel aux requêtes : SELECT, WHERE, ORDER BY, jointures, GROUP BY, sous-requêtes et commandes de mise à jour.
level: debutant
---
## Le modèle relationnel

Une base relationnelle est un ensemble de **tables**. Chaque table a :

- une **clé primaire** (PK) qui identifie chaque ligne de façon unique ;
- éventuellement des **clés étrangères** (FK) qui font référence à la clé primaire d'une autre table.

Exemple (schéma relationnel) :

```text
CLASSE (id_classe, libelle)
ETUDIANT (id_etudiant, nom, prenom, date_naissance, #id_classe)
MATIERE (id_matiere, nom, coefficient)
NOTE (#id_etudiant, #id_matiere, date_eval, valeur)
```

## Créer les tables (LDD)

```sql
CREATE TABLE classe (
  id_classe INT AUTO_INCREMENT PRIMARY KEY,
  libelle VARCHAR(20) NOT NULL
);

CREATE TABLE etudiant (
  id_etudiant INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL,
  prenom VARCHAR(50) NOT NULL,
  id_classe INT NOT NULL,
  FOREIGN KEY (id_classe) REFERENCES classe(id_classe)
);
```

## Sélectionner (LMD)

```sql
SELECT nom, prenom
FROM etudiant
WHERE id_classe = 2
  AND nom LIKE 'D%'          -- commence par D
ORDER BY nom ASC, prenom
LIMIT 10;
```

| Opérateur | Exemple |
|---|---|
| `=`, `<>`, `<`, `>=` | `coefficient >= 3` |
| `BETWEEN` | `valeur BETWEEN 10 AND 15` |
| `IN` | `id_classe IN (1, 2)` |
| `LIKE` | `nom LIKE '%son'` |
| `IS NULL` | `email IS NULL` |

## Jointures

On relie les tables grâce aux clés étrangères.

```sql
SELECT e.nom, e.prenom, c.libelle
FROM etudiant e
INNER JOIN classe c ON c.id_classe = e.id_classe;
```

- `INNER JOIN` : seulement les lignes qui ont une correspondance des deux côtés.
- `LEFT JOIN` : toutes les lignes de la table de gauche, même sans correspondance (colonnes à `NULL`).

```sql
-- Les étudiants qui n'ont aucune note
SELECT e.nom
FROM etudiant e
LEFT JOIN note n ON n.id_etudiant = e.id_etudiant
WHERE n.id_etudiant IS NULL;
```

## Fonctions d'agrégat et GROUP BY

```sql
SELECT c.libelle, COUNT(*) AS nb_etudiants
FROM etudiant e
JOIN classe c ON c.id_classe = e.id_classe
GROUP BY c.libelle;

SELECT e.nom, ROUND(AVG(n.valeur), 2) AS moyenne
FROM note n
JOIN etudiant e ON e.id_etudiant = n.id_etudiant
GROUP BY e.id_etudiant, e.nom
HAVING AVG(n.valeur) >= 10          -- filtre APRÈS regroupement
ORDER BY moyenne DESC;
```

> **À retenir** : `WHERE` filtre les lignes **avant** le regroupement, `HAVING` filtre les groupes **après**. Fonctions : `COUNT`, `SUM`, `AVG`, `MIN`, `MAX`.

## Sous-requêtes

```sql
-- Étudiants ayant une note supérieure à la moyenne générale
SELECT DISTINCT e.nom
FROM etudiant e
JOIN note n ON n.id_etudiant = e.id_etudiant
WHERE n.valeur > (SELECT AVG(valeur) FROM note);
```

## Modifier les données

```sql
INSERT INTO classe (libelle) VALUES ('SIO1'), ('SIO2');

UPDATE etudiant SET id_classe = 2 WHERE id_etudiant = 15;

DELETE FROM note WHERE date_eval < '2025-09-01';
```

> **Attention** : un `UPDATE` ou un `DELETE` **sans `WHERE`** modifie toute la table !

## Droits (LCD)

```sql
CREATE USER 'appli'@'localhost' IDENTIFIED BY 'MotDePasseSolide!';
GRANT SELECT, INSERT, UPDATE ON ecole.* TO 'appli'@'localhost';
REVOKE UPDATE ON ecole.* FROM 'appli'@'localhost';
```

Principe du **moindre privilège** : l'application n'a que les droits dont elle a besoin.

## Exercices

1. Liste des étudiants de SIO2 triés par nom.
2. Nombre de notes par matière.
3. Moyenne de chaque étudiant en maths.
4. La matière où la moyenne générale est la plus basse.
5. Les classes sans aucun étudiant.

## QCM

```qcm
? Quelle clause filtre les groupes après un GROUP BY ?
- WHERE
+ HAVING
- ORDER BY
- LIMIT
> WHERE filtre les lignes avant le regroupement, HAVING les groupes après.

? Quelle jointure garde toutes les lignes de la table de gauche, même sans correspondance ?
- INNER JOIN
+ LEFT JOIN
- CROSS JOIN
- NATURAL JOIN
> Les colonnes de la table de droite valent alors NULL.

? Que se passe-t-il avec `DELETE FROM note;` sans clause WHERE ?
- Rien
- Une erreur de syntaxe
+ Toutes les lignes de la table sont supprimées
- Seule la première ligne est supprimée
> Toujours vérifier le WHERE d'un UPDATE ou d'un DELETE !

? Quelles fonctions sont des fonctions d'agrégat ?
+ COUNT
+ AVG
+ MAX
- UPPER
> UPPER agit sur une valeur de chaque ligne, pas sur un groupe.

? Comment trouver les étudiants qui n'ont aucune note ?
+ LEFT JOIN note puis WHERE note.id_etudiant IS NULL
- INNER JOIN note
- WHERE note = 0
- GROUP BY note
> L'INNER JOIN ferait justement disparaître les étudiants sans note.
```
