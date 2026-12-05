---
title: Chapitre IV : l'algèbre de Boole
summary: Opérations OU, ET et NON, propriétés et lois de De Morgan, démonstrations par table de vérité, simplification de fonctions logiques et tableaux de Karnaugh jusqu'à 4 variables.
level: intermediaire
---
## Introduction

Soit **B = {0, 1}** l'ensemble constitué de deux éléments appelés **valeurs de vérité** : faux, noté 0, et vrai, noté 1.

B est muni de trois opérations :

| Opération | Nom logique | Notation |
|---|---|---|
| Union | OU (OR) | a + b |
| Intersection | ET (AND) | a · b, ou ab |
| Complémentation | NON (NOT) | ā, se lit « a barre » |

## Tables des fonctions OU, ET et NON

| a | b | a + b (OU) | a · b (ET) |
|---|---|---|---|
| 0 | 0 | 0 | 0 |
| 0 | 1 | 1 | 0 |
| 1 | 0 | 1 | 0 |
| 1 | 1 | 1 | 1 |

| a | ā (NON) |
|---|---|
| 0 | 1 |
| 1 | 0 |

## Règles de calcul

| Avec le OU | Avec le ET | Avec le NON |
|---|---|---|
| a + 0 = a | a · 1 = a | 0̄ = 1 |
| a + 1 = 1 | a · 0 = 0 | 1̄ = 0 |
| a + a = a | a · a = a | non(ā) = a |
| a + ā = 1 | a · ā = 0 | |

## Propriétés

| Propriété | Avec le OU | Avec le ET |
|---|---|---|
| Commutativité | a + b = b + a | a · b = b · a |
| Associativité | a + (b + c) = (a + b) + c | a · (b · c) = (a · b) · c |
| Distributivité | a + (b · c) = (a + b) · (a + c) | a · (b + c) = a · b + a · c |
| Élément neutre | a + 0 = 0 + a = a | a · 1 = 1 · a = a |

> **Attention** : la distributivité du OU sur le ET, a + (b · c) = (a + b) · (a + c), n'existe pas avec les nombres ordinaires. Elle est propre à l'algèbre de Boole.

## Démontrer avec une table de vérité

Une égalité est démontrée si les deux membres ont la même valeur pour **toutes** les combinaisons des variables. Avec n variables, il y a **2ⁿ combinaisons** à tester : 2 pour une variable, 4 pour deux, 8 pour trois.

Démontrons a + ā = 1 et a · ā = 0 :

| a | ā | a + ā | a · ā |
|---|---|---|---|
| 0 | 1 | 1 | 0 |
| 1 | 0 | 1 | 0 |

La colonne a + ā vaut toujours 1 et la colonne a · ā vaut toujours 0.

## Absorption

**a + a · b = a**

```text
a + a·b = a·1 + a·b      (a = a·1)
        = a·(1 + b)      (on factorise par a)
        = a·1            (1 + b = 1)
        = a
```

**a · (a + b) = a**

```text
a·(a + b) = a·a + a·b    (distributivité)
          = a + a·b      (a·a = a)
          = a            (absorption ci-dessus)
```

## Lois de De Morgan

- **non(a + b) = ā · b̄**
- **non(a · b) = ā + b̄**

Le complément d'un OU est le ET des compléments, et inversement.

## Identités remarquables

| Identité | Nom |
|---|---|
| a + a · b = a | absorption |
| a + ā · b = a + b | |
| a · b + a · c = a · (b + c) | mise en facteur |
| a · b̄ + b · c = (a + b) · (b̄ + c) | |

### Exercice corrigé 1 : démontrer que a + ā · b = a + b

```text
a + ā·b = (a + ā)·(a + b)    (distributivité du OU sur le ET)
        = 1·(a + b)          (a + ā = 1)
        = a + b
```

### Exercice corrigé 2 : simplifier une fonction logique

Simplifier **F = abc + abc̄ + ab̄c + ab̄c̄ + āb̄c**.

```text
F = ab(c + c̄) + ab̄(c + c̄) + āb̄c     (mise en facteur)
  = ab + ab̄ + āb̄c                     (c + c̄ = 1)
  = a(b + b̄) + āb̄c                    (mise en facteur)
  = a + āb̄c                           (b + b̄ = 1)
  = a + b̄c                            (a + ā·X = a + X, avec X = b̄c)
```

Résultat : **F = a + b̄c**.

## Tableaux de Karnaugh

Le tableau de Karnaugh sert à simplifier une fonction logique sans calcul algébrique. On l'utilise jusqu'à **4 variables**.

Les lignes et les colonnes sont numérotées dans l'ordre **00, 01, 11, 10** : d'une case à sa voisine, une seule variable change. C'est ce qui permet de regrouper les cases.

### Deux variables : 2² = 4 cases

| | b = 0 | b = 1 |
|---|---|---|
| **a = 0** | āb̄ | āb |
| **a = 1** | ab̄ | ab |

### Trois variables : 2³ = 8 cases

| c \ ab | 00 | 01 | 11 | 10 |
|---|---|---|---|---|
| **0** | āb̄c̄ | ābc̄ | abc̄ | ab̄c̄ |
| **1** | āb̄c | ābc | abc | ab̄c |

### Quatre variables : 2⁴ = 16 cases

| cd \ ab | 00 | 01 | 11 | 10 |
|---|---|---|---|---|
| **00** | āb̄c̄d̄ | ābc̄d̄ | abc̄d̄ | ab̄c̄d̄ |
| **01** | āb̄c̄d | ābc̄d | abc̄d | ab̄c̄d |
| **11** | āb̄cd | ābcd | abcd | ab̄cd |
| **10** | āb̄cd̄ | ābcd̄ | abcd̄ | ab̄cd̄ |

### Règle de simplification

1. On place un 1 dans chaque case qui correspond à un terme de la fonction.
2. On regroupe les cases à 1 **adjacentes** par paquets de **1, 2, 4 ou 8** (une puissance de 2), en faisant les paquets les plus grands possibles. Les bords opposés du tableau sont considérés comme adjacents.
3. Dans chaque paquet, on **élimine les variables qui changent** de valeur et on garde celles qui restent constantes.
4. La fonction simplifiée est la somme (OU) des termes obtenus pour chaque paquet.

### Exemple

Simplifier **F = āb̄c̄d + ābc̄d + abc̄d + ab̄c̄d + ābcd + abcd**.

| cd \ ab | 00 | 01 | 11 | 10 |
|---|---|---|---|---|
| **00** | 0 | 0 | 0 | 0 |
| **01** | 1 | 1 | 1 | 1 |
| **11** | 0 | 1 | 1 | 0 |
| **10** | 0 | 0 | 0 | 0 |

- **Paquet 1** : toute la ligne cd = 01 (4 cases). a et b changent, c = 0 et d = 1 restent constants. Terme : **c̄d**.
- **Paquet 2** : le carré colonnes ab = 01 et 11, lignes cd = 01 et 11 (4 cases). a et c changent, b = 1 et d = 1 restent constants. Terme : **bd**.

Résultat : **F = c̄d + bd**.

## Exercices

1. Démontre avec une table de vérité la loi de De Morgan non(a + b) = ā · b̄.
2. Simplifie G = ab + ab̄ + āb.
3. Simplifie H = abc + abc̄ + ābc avec les règles de calcul, puis vérifie avec un tableau de Karnaugh à 3 variables.
4. Simplifie avec un tableau de Karnaugh la fonction K = āb̄c̄d̄ + ab̄c̄d̄ + āb̄cd̄ + ab̄cd̄ (pense aux bords).

## QCM

```qcm
? Que vaut a + 1 en algèbre de Boole ?
- a
+ 1
- 0
- ā
> Avec un OU, dès qu'une entrée vaut 1, le résultat vaut 1.

? Que vaut a · ā ?
+ 0
- 1
- a
- ā
> Une variable et son complément ne valent jamais 1 en même temps.

? Combien de lignes compte la table de vérité d'une fonction de 3 variables ?
- 3
- 6
+ 8
- 9
> Il y a 2³ = 8 combinaisons possibles.

? Quelle est la forme simplifiée de a + a · b ?
+ a
- b
- a + b
- a · b
> C'est la loi d'absorption : a + ab = a(1 + b) = a.

? Selon De Morgan, non(a · b) est égal à :
- ā · b̄
+ ā + b̄
- a + b
- non(a) · b
> Le complément d'un ET est le OU des compléments.

? À quoi est égal a + ā · b ?
- a · b
- 1
+ a + b
- ā + b
> (a + ā)(a + b) = 1 · (a + b) = a + b.

? Dans un tableau de Karnaugh, dans quel ordre numérote-t-on les colonnes pour deux variables ?
- 00, 01, 10, 11
+ 00, 01, 11, 10
- 11, 10, 01, 00
- 00, 10, 01, 11
> D'une colonne à la suivante, une seule variable doit changer.

? Quelle taille de paquet est interdite dans un tableau de Karnaugh ?
- 1 case
- 2 cases
+ 3 cases
- 4 cases
> Les paquets ont une taille qui est une puissance de 2 : 1, 2, 4, 8 ou 16.
```
