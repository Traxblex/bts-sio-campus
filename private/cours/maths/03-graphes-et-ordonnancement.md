---
title: Chapitre III : les graphes et l'ordonnancement
summary: Graphe orienté, tableaux des successeurs et des prédécesseurs, matrice d'adjacence, nombre de chemins et de circuits, chemin hamiltonien, matrices booléennes et fermeture transitive.
level: intermediaire
---
## Graphe orienté

**Définition** : un graphe orienté est la donnée d'un ensemble **S** et d'un ensemble **A ⊂ S × S**.

- Les éléments de S sont les **sommets**.
- Les éléments de A sont les **arcs**.
- Pour un arc (i ; j), i est l'**origine** et j l'**extrémité**.
- Un arc qui va d'un sommet à lui-même s'appelle une **boucle**.
- L'**ordre** du graphe est le nombre de sommets : card(S).

## Représentation sagittale

On dessine les sommets par des points et chaque arc par une flèche de l'origine vers l'extrémité. Le graphe d'exemple de ce chapitre a 5 sommets (ordre 5) et les arcs suivants :

```text
A → C    A → E
B → A    B → E
C → A    C → D    C → E
E → D
```

## Tableaux des successeurs et des prédécesseurs

Un **successeur** de x est l'extrémité d'un arc qui part de x. Un **prédécesseur** de x est l'origine d'un arc qui arrive sur x.

| Sommet | A | B | C | D | E |
|---|---|---|---|---|---|
| Successeurs | C, E | A, E | A, D, E | aucun | D |
| Prédécesseurs | B, C | aucun | A | C, E | A, B, C |

## Matrice d'adjacence

Pour un graphe d'ordre n, la matrice d'adjacence M est une matrice carrée n × n : le coefficient de la ligne i et de la colonne j vaut **1 s'il existe un arc de i vers j**, 0 sinon. Les lignes sont les origines (prédécesseurs), les colonnes les extrémités (successeurs).

```text
          A B C D E
     A  ┌ 0 0 1 0 1 ┐
     B  │ 1 0 0 0 1 │
M =  C  │ 1 0 0 1 1 │
     D  │ 0 0 0 0 0 │
     E  └ 0 0 0 1 0 ┘
```

> **Astuce** : la somme des coefficients d'une ligne donne le nombre de successeurs du sommet, la somme d'une colonne le nombre de ses prédécesseurs.

## Nombre de chemins de longueur p

Un **chemin** est une suite d'arcs consécutifs. Sa **longueur** est son nombre d'arcs.

**Propriété** : le coefficient de la ligne i et de la colonne j de **Mᵖ** est le nombre de chemins de longueur p qui vont de i à j.

Pour trouver le nombre total de chemins de longueur p :

1. calculer la matrice Mᵖ ;
2. faire la somme de tous ses coefficients.

Exemple : chemins de longueur 2 dans le graphe d'exemple.

```text
           A B C D E
      A  ┌ 1 0 0 2 1 ┐
      B  │ 0 0 1 1 1 │
M² =  C  │ 0 0 1 1 1 │
      D  │ 0 0 0 0 0 │
      E  └ 0 0 0 0 0 ┘

Somme des coefficients : 4 + 3 + 3 = 10
```

Il y a donc **10 chemins de longueur 2**. Le 2 de la ligne A, colonne D correspond aux deux chemins A → C → D et A → E → D.

## Circuits

**Définition** : dans un graphe orienté, un **circuit** est un chemin dont le sommet de départ et le sommet d'arrivée sont identiques.

Pour trouver le nombre de circuits de longueur p :

1. écrire la matrice d'adjacence M ;
2. calculer Mᵖ ;
3. faire la somme des coefficients de la **diagonale** de Mᵖ.

Sur l'exemple, la diagonale de M² contient 1 (ligne A) et 1 (ligne C) : il y a **2 circuits de longueur 2**, A → C → A et C → A → C.

## Chemin hamiltonien

**Définition** : un chemin hamiltonien passe **une seule fois par chacun des sommets** du graphe.

**Méthode** : on part du sommet qui n'a pas de prédécesseur et on termine par le sommet qui n'a pas de successeur, en vérifiant chaque arc dans le tableau des successeurs.

Sur l'exemple, B n'a pas de prédécesseur et D n'a pas de successeur :

`B → A → C → E → D`

Chaque arc existe (B → A, A → C, C → E, E → D) et les 5 sommets apparaissent une fois.

> **À retenir** : en ordonnancement, quand les sommets sont des tâches et les arcs des contraintes « doit être faite avant », un chemin hamiltonien donne un ordre dans lequel enchaîner toutes les tâches.

## Matrices booléennes

**Définition** : une matrice booléenne ne contient que des 0 et des 1. On l'obtient en remplaçant chaque entier non nul par 1 et en laissant les 0.

```text
┌ 0 3 2 0 ┐                     ┌ 0 1 1 0 ┐
│ 3 0 0 2 │   matrice           │ 1 0 0 1 │
│ 2 0 0 1 │   booléenne    =>   │ 1 0 0 1 │
└ 1 2 1 0 ┘   associée          └ 1 1 1 0 ┘
```

### Addition et multiplication booléennes

Soient M et M′ deux matrices booléennes.

- La **somme booléenne** se note **M ⊕ M′** : on calcule coefficient par coefficient avec 0 + 0 = 0 et 1 + 1 = 1 (c'est un OU logique).
- Le **produit booléen** se note **M ⊗ M′** : on fait comme un produit de matrices, mais avec le OU à la place de l'addition et le ET à la place de la multiplication. Le résultat ne contient que des 0 et des 1.
- On note **M⁽ᵖ⁾** la puissance booléenne : M⁽²⁾ = M ⊗ M. Son coefficient vaut 1 s'il existe **au moins un** chemin de longueur p.

## Fermeture transitive

Pour un graphe d'ordre n de matrice d'adjacence M, la matrice de fermeture transitive se note **M̂** :

`M̂ = M ⊕ M⁽²⁾ ⊕ M⁽³⁾ ⊕ … ⊕ M⁽ⁿ⁾`

Son coefficient (i ; j) vaut 1 s'il existe au moins un chemin, de n'importe quelle longueur, qui va de i à j.

### Exemple

Graphe d'ordre 4 avec les arcs A → B, B → C, B → D et C → D.

```text
     ┌ 0 1 0 0 ┐          ┌ 0 0 1 1 ┐          ┌ 0 0 0 1 ┐
M =  │ 0 0 1 1 │   M⁽²⁾ = │ 0 0 0 1 │   M⁽³⁾ = │ 0 0 0 0 │   M⁽⁴⁾ = matrice nulle
     │ 0 0 0 1 │          │ 0 0 0 0 │          │ 0 0 0 0 │
     └ 0 0 0 0 ┘          └ 0 0 0 0 ┘          └ 0 0 0 0 ┘

          A B C D
     A  ┌ 0 1 1 1 ┐
M̂ =  B  │ 0 0 1 1 │
     C  │ 0 0 0 1 │
     D  └ 0 0 0 0 ┘
```

Depuis A on peut atteindre B, C et D ; depuis C on ne peut atteindre que D.

## Exercice corrigé

Un graphe a 6 sommets et les successeurs suivants.

| Sommet | Prédécesseurs | Successeurs |
|---|---|---|
| A | B | C, D, E |
| B | aucun | A, C, E, F |
| C | A, B | E |
| D | A, E, F | aucun |
| E | A, B, C | D, F |
| F | B, E | D |

**1. Matrice d'adjacence.**

```text
          A B C D E F
     A  ┌ 0 0 1 1 1 0 ┐
     B  │ 1 0 1 0 1 1 │
M =  C  │ 0 0 0 0 1 0 │
     D  │ 0 0 0 0 0 0 │
     E  │ 0 0 0 1 0 1 │
     F  └ 0 0 0 1 0 0 ┘
```

**2. Nombre de chemins de longueur 3.** On calcule M³.

```text
           A B C D E F
      A  ┌ 0 0 0 2 0 1 ┐
      B  │ 0 0 0 3 1 2 │
M³ =  C  │ 0 0 0 1 0 0 │
      D  │ 0 0 0 0 0 0 │
      E  │ 0 0 0 0 0 0 │
      F  └ 0 0 0 0 0 0 ┘
```

La somme des coefficients vaut 2 + 1 + 3 + 1 + 2 + 1 = **10 chemins de longueur 3**.

Le nombre de chemins de longueur 3 qui vont de B à D se lit à l'intersection de la ligne B et de la colonne D : il y en a **3** (B → A → E → D, B → C → E → D et B → E → F → D).

**3. Fermeture transitive.** M̂ = M ⊕ M⁽²⁾ ⊕ M⁽³⁾ ⊕ M⁽⁴⁾ ⊕ M⁽⁵⁾ ⊕ M⁽⁶⁾.

```text
          A B C D E F
     A  ┌ 0 0 1 1 1 1 ┐
     B  │ 1 0 1 1 1 1 │
M̂ =  C  │ 0 0 0 1 1 1 │
     D  │ 0 0 0 0 0 0 │
     E  │ 0 0 0 1 0 1 │
     F  └ 0 0 0 1 0 0 ┘
```

**4. Chemin hamiltonien.** B n'a pas de prédécesseur, D n'a pas de successeur :

`B → A → C → E → F → D`

## Exercices

1. Un graphe a pour arcs A → B, A → C, B → C, C → D et D → B. Donne son tableau des successeurs et sa matrice d'adjacence.
2. Calcule M² pour ce graphe et déduis-en le nombre de chemins de longueur 2.
3. Combien ce graphe a-t-il de circuits de longueur 3 ? Utilise la diagonale de M³.
4. Calcule sa fermeture transitive.

## QCM

```qcm
? Qu'est-ce que l'ordre d'un graphe ?
- Le nombre d'arcs
+ Le nombre de sommets
- La longueur du plus long chemin
- Le nombre de circuits
> L'ordre est card(S), le nombre de sommets.

? Comment s'appelle un arc qui va d'un sommet à lui-même ?
- Un circuit hamiltonien
- Un prédécesseur
+ Une boucle
- Un chemin vide
> Une boucle est un arc dont l'origine et l'extrémité sont le même sommet.

? Dans la matrice d'adjacence, que signifie un 1 à la ligne B et à la colonne E ?
+ Il existe un arc de B vers E
- Il existe un arc de E vers B
- B et E sont à distance 1 dans les deux sens
- E est le premier successeur de B
> Les lignes sont les origines, les colonnes les extrémités.

? Comment obtient-on le nombre total de chemins de longueur 3 ?
- En additionnant les coefficients de M
- En faisant la somme de la diagonale de M³
+ En faisant la somme de tous les coefficients de M³
- En multipliant le nombre d'arcs par 3
> Chaque coefficient de M³ compte les chemins de longueur 3 entre deux sommets.

? Comment obtient-on le nombre de circuits de longueur p ?
- Somme des coefficients de la première ligne de Mᵖ
+ Somme des coefficients de la diagonale de Mᵖ
- Somme de tous les coefficients de Mᵖ
- Nombre de 0 dans Mᵖ
> Sur la diagonale, le sommet de départ et le sommet d'arrivée sont les mêmes.

? Qu'est-ce qu'un chemin hamiltonien ?
- Un chemin qui passe par tous les arcs une seule fois
+ Un chemin qui passe une seule fois par chacun des sommets
- Un chemin qui revient à son point de départ
- Le plus court chemin entre deux sommets
> Il visite chaque sommet exactement une fois.

? Que vaut 1 + 1 dans une addition booléenne ?
- 0
+ 1
- 2
- 10
> L'addition booléenne est un OU logique.

? Que donne la fermeture transitive d'un graphe ?
- Le nombre de chemins de longueur n
+ Pour chaque couple de sommets, s'il existe au moins un chemin de l'un vers l'autre
- La liste des boucles
- Le chemin hamiltonien
> M̂ = M ⊕ M⁽²⁾ ⊕ … ⊕ M⁽ⁿ⁾ vaut 1 dès qu'un chemin existe.
```
