---
title: Chapitre I : les matrices
summary: Vocabulaire des matrices, addition, soustraction, produit, matrice inverse et résolution d'un système d'équations linéaires avec X = A⁻¹ × B.
level: intermediaire
---
## Vocabulaire

On note **aᵢⱼ** le coefficient placé à la **i-ème ligne** et à la **j-ème colonne**.

```text
      ┌ a₁₁  a₁₂  a₁₃  ...  a₁ₚ ┐
      │ a₂₁  a₂₂  a₂₃  ...  a₂ₚ │
A  =  │ a₃₁  a₃₂  a₃₃  ...  a₃ₚ │
      │  :    :    :         :  │
      └ aₙ₁  aₙ₂  aₙ₃  ...  aₙₚ ┘
```

Une matrice qui a **n lignes** et **p colonnes** est une matrice de **dimension n × p**.

## Matrices particulières

| Nom | Définition | Exemple |
|---|---|---|
| Matrice nulle | Tous les coefficients sont nuls. | `(0 0 ; 0 0)` |
| Matrice ligne | Elle n'a qu'une ligne. | `(7 11 15)` |
| Matrice colonne | Elle n'a qu'une colonne. | `(1 ; 3)` |
| Matrice carrée | Autant de lignes que de colonnes (n = p). | `(6 3 ; 4 2)` |
| Matrice diagonale | Matrice carrée dont tous les coefficients sont nuls sauf ceux de la diagonale. | `(2 0 ; 0 5)` |
| Matrice identité Iₙ | Matrice diagonale avec des 1 sur la diagonale. | voir ci-dessous |

Dans ce tableau, le point-virgule sépare les lignes de la matrice.

```text
       ┌ 1 0 ┐          ┌ 1 0 0 ┐
I₂  =  └ 0 1 ┘    I₃ =  │ 0 1 0 │   (dimension 3 × 3)
                        └ 0 0 1 ┘
```

## Addition et soustraction

On ne peut additionner ou soustraire que deux matrices **de même dimension**. On calcule coefficient par coefficient.

```text
    ┌ 3 7  8 7 ┐       ┌ 0 3 4 7 ┐               ┌ 3 10 12 14 ┐
A = │ 2 1  4 5 │   B = │ 1 3 6 1 │      A + B =  │ 3  4 10  6 │
    └ 5 6 10 2 ┘       └ 0 0 1 9 ┘               └ 5  6 11 11 ┘
```

```text
    ┌  4 -3 -1 ┐       ┌  1 0 2 ┐               ┌  3 -3 -3 ┐
C = └ -2  1  1 ┘   D = └ -1 1 1 ┘      C - D =  └ -1  0  0 ┘
```

## Produit de deux matrices

**Condition** : le nombre de colonnes de la première matrice doit être égal au nombre de lignes de la deuxième.

Une matrice n × p multipliée par une matrice p × q donne une matrice **n × q**.

> **Exemple** : A est de dimension 3 × 2, B de dimension 2 × 3 et C de dimension 3 × 2.
> A × B est possible (2 colonnes, 2 lignes) et donne une matrice 3 × 3.
> A × C est impossible : A a 2 colonnes mais C a 3 lignes.
> B × C est possible et donne une matrice 2 × 2.

### Méthode : ligne × colonne

Le coefficient de la ligne i et de la colonne j du résultat s'obtient en multipliant la ligne i de la première matrice par la colonne j de la seconde, terme à terme, puis en additionnant.

```text
┌ 2 4 7 ┐   ┌ 0 1 4 ┐
└ 3 2 2 ┘ × │ 0 1 7 │
            └ 1 5 6 ┘

ligne 1 × colonne 1 : 2×0 + 4×0 + 7×1 = 7
ligne 1 × colonne 2 : 2×1 + 4×1 + 7×5 = 41
ligne 1 × colonne 3 : 2×4 + 4×7 + 7×6 = 78
ligne 2 × colonne 1 : 3×0 + 2×0 + 2×1 = 2
ligne 2 × colonne 2 : 3×1 + 2×1 + 2×5 = 15
ligne 2 × colonne 3 : 3×4 + 2×7 + 2×6 = 38

            ┌ 7 41 78 ┐
Résultat =  └ 2 15 38 ┘     dimension 2 × 3
```

### Propriétés

- En général **A × B ≠ B × A** : le produit de matrices n'est pas commutatif.
- Le produit est distributif : **A × (B + C) = A × B + A × C**.
- Pour une matrice carrée A d'ordre n : A × Iₙ = Iₙ × A = A.

## Matrice inverse

**Définition** : soit A une matrice carrée n × n. La matrice **A⁻¹** est l'inverse de A si :

`A × A⁻¹ = A⁻¹ × A = Iₙ`

### Méthode par système

On cherche `A⁻¹ = (a b ; c d)` telle que `A × A⁻¹ = I₂`.

Exemple avec `A = (3 2 ; 2 -1)` :

```text
┌ 3  2 ┐   ┌ a b ┐   ┌ 1 0 ┐
└ 2 -1 ┘ × └ c d ┘ = └ 0 1 ┘

3a + 2c = 1   (1)        3b + 2d = 0   (3)
2a -  c = 0   (2)        2b -  d = 1   (4)
```

- (2) × 2 donne 4a − 2c = 0. On l'ajoute à (1) : 7a = 1, donc **a = 1/7**. Avec (2) : c = 2a, donc **c = 2/7**.
- (4) × 2 donne 4b − 2d = 2. On l'ajoute à (3) : 7b = 2, donc **b = 2/7**. Avec (4) : d = 2b − 1, donc **d = −3/7**.

```text
        ┌ 1/7   2/7 ┐
A⁻¹ =   └ 2/7  -3/7 ┘
```

### Formule pour une matrice 2 × 2

Pour `A = (a b ; c d)`, on calcule le **déterminant** `det(A) = a×d − b×c`.

- Si det(A) = 0, A n'a pas d'inverse.
- Sinon `A⁻¹ = 1/det(A) × (d −b ; −c a)`.

> **Astuce** : sur l'exemple, det(A) = 3×(−1) − 2×2 = −7, et 1/(−7) × (−1 −2 ; −2 3) redonne bien (1/7 2/7 ; 2/7 −3/7). La formule sert aussi à vérifier le résultat de la méthode par système.

## Résolution d'un système de n équations

Un système d'équations linéaires s'écrit sous forme matricielle **A × X = B** :

- **A** est la matrice des coefficients ;
- **X** est la matrice colonne des inconnues ;
- **B** est la matrice colonne des résultats (second membre).

```text
 3x + 2y +  z = 4          ┌  3 2 1 ┐   ┌ x ┐   ┌ 4 ┐
      4y + 5z = 2    <=>   │  0 4 5 │ × │ y │ = │ 2 │
 -x + 3y      = 7          └ -1 3 0 ┘   └ z ┘   └ 7 ┘
```

Si A est inversible, on multiplie à gauche par A⁻¹ :

```text
A⁻¹ × A × X = A⁻¹ × B
     I × X  = A⁻¹ × B
         X  = A⁻¹ × B
```

### Exemple complet

Résoudre `2x − 3y = 8` et `3x + 5y = −7`.

```text
┌ 2 -3 ┐   ┌ x ┐   ┌  8 ┐
└ 3  5 ┘ × └ y ┘ = └ -7 ┘
```

**Étape 1, l'inverse.** On pose `A⁻¹ = (a b ; c d)` et on écrit `A × A⁻¹ = I` :

```text
2a - 3c = 1   (1)        2b - 3d = 0   (3)
3a + 5c = 0   (2)        3b + 5d = 1   (4)
```

- (1) × 3 − (2) × 2 : −9c − 10c = 3, donc **c = −3/19**, puis 3a = −5c = 15/19, donc **a = 5/19**.
- (3) × 3 − (4) × 2 : −9d − 10d = −2, donc **d = 2/19**, puis 2b = 3d = 6/19, donc **b = 3/19**.

```text
        ┌  5/19  3/19 ┐
A⁻¹ =   └ -3/19  2/19 ┘
```

**Étape 2, le calcul de X.**

```text
X = A⁻¹ × B
x = (5×8 + 3×(-7)) / 19 = (40 - 21) / 19 = 1
y = (-3×8 + 2×(-7)) / 19 = (-24 - 14) / 19 = -2
```

La solution est **x = 1 et y = −2**.

**Vérification** : 2×1 − 3×(−2) = 2 + 6 = 8 et 3×1 + 5×(−2) = 3 − 10 = −7.

## Exercices

1. Calcule A + B et A − B avec `A = (1 4 ; −2 0)` et `B = (3 −1 ; 5 2)`.
2. Avec A de dimension 2 × 3 et B de dimension 3 × 4, quels produits parmi A × B et B × A sont possibles ? Donne la dimension du résultat.
3. Calcule l'inverse de `(4 1 ; 3 1)` par la méthode du système, puis vérifie avec le déterminant.
4. Résous le système `x + 2y = 5` et `3x − y = 1` avec X = A⁻¹ × B.

## QCM

```qcm
? Que désigne le coefficient a₂₃ d'une matrice ?
- Le coefficient de la ligne 3 et de la colonne 2
+ Le coefficient de la ligne 2 et de la colonne 3
- Le produit de la ligne 2 par la colonne 3
- Le coefficient de la diagonale numéro 23
> Le premier indice donne la ligne, le second la colonne.

? Une matrice a 4 lignes et 2 colonnes. Quelle est sa dimension ?
- 2 × 4
+ 4 × 2
- 8
- 6
> On donne d'abord le nombre de lignes, puis le nombre de colonnes.

? A est de dimension 2 × 3 et B de dimension 3 × 4. Quelle est la dimension de A × B ?
- 3 × 3
- 2 × 3
+ 2 × 4
- Le produit est impossible
> Le nombre de colonnes de A (3) est égal au nombre de lignes de B (3). Le résultat a les lignes de A et les colonnes de B.

? Quelle égalité est fausse en général ?
+ A × B = B × A
- A × (B + C) = A × B + A × C
- A + B = B + A
- A × I = A
> Le produit de matrices n'est pas commutatif.

? Quel est le déterminant de la matrice (2 −3 ; 3 5) ?
- 1
- −19
+ 19
- 10
> det = 2×5 − (−3)×3 = 10 + 9 = 19.

? Dans un système écrit A × X = B, comment trouve-t-on X si A est inversible ?
- X = B × A
- X = A × B
+ X = A⁻¹ × B
- X = B − A
> On multiplie les deux membres à gauche par A⁻¹, et A⁻¹ × A = I.

? Quand une matrice 2 × 2 n'a-t-elle pas d'inverse ?
- Quand elle contient un 0
+ Quand son déterminant vaut 0
- Quand elle est diagonale
- Quand ses coefficients sont négatifs
> Il faudrait diviser par det(A), ce qui est impossible s'il est nul.
```
