---
title: Logique, algèbre de Boole et ensembles
summary: Propositions, tables de vérité, lois de De Morgan, simplification d'expressions booléennes, tableaux de Karnaugh et ensembles.
level: intermediaire
---
## Propositions et connecteurs

Une **proposition** est un énoncé qui est soit vrai (1) soit faux (0).

| a | b | non a | a ET b | a OU b | a ⇒ b |
|---|---|---|---|---|---|
| 0 | 0 | 1 | 0 | 0 | 1 |
| 0 | 1 | 1 | 0 | 1 | 1 |
| 1 | 0 | 0 | 0 | 1 | 0 |
| 1 | 1 | 0 | 1 | 1 | 1 |

Notations booléennes : `a · b` (ET), `a + b` (OU), `ā` (NON a).

> **Piège** : « a ⇒ b » est vraie dès que a est fausse. Elle n'est fausse que si a est vraie et b fausse.

## Propriétés de l'algèbre de Boole

| Propriété | ET | OU |
|---|---|---|
| Élément neutre | a · 1 = a | a + 0 = a |
| Élément absorbant | a · 0 = 0 | a + 1 = 1 |
| Idempotence | a · a = a | a + a = a |
| Complément | a · ā = 0 | a + ā = 1 |
| Absorption | a · (a + b) = a | a + a · b = a |
| Distributivité | a · (b + c) = a·b + a·c | a + b·c = (a + b)·(a + c) |

## Lois de De Morgan

- non (a ET b) = (non a) OU (non b)
- non (a OU b) = (non a) ET (non b)

> **Exemple** en programmation : `!(age >= 18 && inscrit)` équivaut à `age < 18 || !inscrit`.

## Simplifier une expression

E = a·b + a·b̄ + ā·b

- a·b + a·b̄ = a·(b + b̄) = a·1 = a
- donc E = a + ā·b = (a + ā)·(a + b) = a + b

## Tableaux de Karnaugh

Pour 3 variables, on place les valeurs de la fonction dans un tableau où deux cases voisines ne diffèrent que d'une variable (ordre de Gray : 00, 01, 11, 10). On regroupe les 1 par paquets de 1, 2, 4 ou 8 cases (rectangles, les bords se touchent).

| c \ ab | 00 | 01 | 11 | 10 |
|---|---|---|---|---|
| 0 | 0 | 1 | 1 | 0 |
| 1 | 0 | 1 | 1 | 1 |

- Groupe de 4 (colonnes 01 et 11) : b ne change pas (b = 1) → **b**
- Groupe de 2 (colonnes 11 et 10, ligne c = 1) : a = 1, c = 1 → **a·c**
- Résultat : F = b + a·c

## Ensembles

| Notion | Notation | Signification |
|---|---|---|
| Appartenance | x ∈ A | x est un élément de A |
| Inclusion | A ⊂ B | tout élément de A est dans B |
| Intersection | A ∩ B | éléments dans A **et** dans B |
| Réunion | A ∪ B | éléments dans A **ou** dans B |
| Complémentaire | Ā | éléments de E qui ne sont pas dans A |
| Différence | A \ B | éléments de A qui ne sont pas dans B |
| Produit cartésien | A × B | couples (a, b) |

Cardinal : |A ∪ B| = |A| + |B| − |A ∩ B|.

> **Exemple** : sur 30 étudiants, 18 font du PHP, 12 du Java et 5 les deux. Nombre faisant au moins un des deux : 18 + 12 − 5 = 25.

Lien avec SQL : `INNER JOIN` ≈ intersection, `UNION` ≈ réunion, `NOT IN` / `EXCEPT` ≈ différence.

## Quantificateurs

- ∀ : « pour tout » — ∀x ∈ ℕ, x ≥ 0
- ∃ : « il existe » — ∃x ∈ ℤ, x < 0
- Négation : non (∀x, P(x)) ⇔ ∃x, non P(x)

## Exercices

1. Dresse la table de vérité de (a ⇒ b) ET (b ⇒ a). Que reconnais-tu ?
2. Simplifie E = ā·b·c + a·b·c + a·b·c̄.
3. Une alarme sonne si la porte est ouverte (p) et que le système est armé (s), ou si un mouvement (m) est détecté et que le système est armé. Écris F, simplifie-la, puis traduis-la en condition PHP.

## QCM

```qcm
? Quand l'implication a ⇒ b est-elle fausse ?
- Quand a est faux
+ Uniquement quand a est vrai et b est faux
- Quand b est vrai
- Jamais
> Si a est faux, l'implication est toujours vraie.

? Selon les lois de De Morgan, non(a ET b) est équivalent à…
- non a ET non b
+ non a OU non b
- a OU b
- non(a OU b)
> On inverse chaque terme et on échange ET et OU.

? Que vaut a + a·b en algèbre de Boole ?
+ a
- b
- a·b
- 1
> C'est la loi d'absorption.

? 18 étudiants font du PHP, 12 du Java, 5 les deux. Combien font au moins l'un des deux ?
- 30
+ 25
- 35
- 23
> |A ∪ B| = |A| + |B| − |A ∩ B| = 18 + 12 − 5.

? Quelle est la négation de « ∀x, P(x) » ?
- ∀x, non P(x)
+ ∃x, non P(x)
- ∃x, P(x)
- non ∃x, P(x)
> Pour contredire « tous », il suffit d'un contre-exemple.
```
