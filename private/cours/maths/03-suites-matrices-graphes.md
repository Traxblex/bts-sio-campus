---
title: Suites, matrices et graphes
summary: Suites arithmétiques et géométriques, calcul matriciel, matrices d'adjacence et algorithmes sur les graphes (Dijkstra).
level: intermediaire
---
## Suites arithmétiques

Une suite est **arithmétique** si on ajoute toujours la même raison r : u(n+1) = u(n) + r.

- Terme général : u(n) = u(0) + n × r
- Somme de termes : S = (nombre de termes) × (premier + dernier) / 2

> **Exemple** : un abonnement coûte 20 € le premier mois et augmente de 2 € par mois. Le 12ᵉ mois : u(11) = 20 + 11 × 2 = 42 €. Total sur un an : 12 × (20 + 42) / 2 = 372 €.

## Suites géométriques

Une suite est **géométrique** si on multiplie toujours par la même raison q : u(n+1) = q × u(n).

- Terme général : u(n) = u(0) × qⁿ
- Somme : S = premier terme × (1 − q^(nombre de termes)) / (1 − q)

> **Exemple** : un parc de 200 serveurs augmente de 5 % par an → q = 1,05. Dans 10 ans : 200 × 1,05¹⁰ ≈ 326 serveurs.

Augmenter de t % revient à multiplier par (1 + t/100) ; diminuer de t %, par (1 − t/100).

## Matrices

Une matrice est un tableau de nombres à n lignes et p colonnes.

**Addition** : terme à terme (mêmes dimensions).

**Produit** A × B (A de taille n×p, B de taille p×m) : le coefficient ligne i, colonne j est la somme des produits de la ligne i de A par la colonne j de B.

```text
| 1  2 |   | 5  6 |   | 1×5+2×7  1×6+2×8 |   | 19  22 |
| 3  4 | × | 7  8 | = | 3×5+4×7  3×6+4×8 | = | 43  50 |
```

> **Attention** : en général A × B ≠ B × A.

**Matrice identité** I : des 1 sur la diagonale, des 0 ailleurs. A × I = A.

**Application** : un magasin vend 3 produits dans 2 boutiques. Quantités Q (2×3) × prix P (3×1) = chiffre d'affaires par boutique (2×1).

## Graphes

Un graphe est un ensemble de **sommets** reliés par des **arêtes** (ou des **arcs** s'il est orienté). On l'utilise pour modéliser des réseaux, des liens entre pages web, des dépendances de tâches…

- **Degré** d'un sommet : nombre d'arêtes qui y arrivent.
- **Chemin** : suite de sommets reliés ; **circuit** : chemin qui revient au départ.
- Somme des degrés = 2 × nombre d'arêtes.

### Matrice d'adjacence

Pour un graphe à n sommets : M[i][j] = 1 s'il y a un arc de i vers j, 0 sinon.

Propriété clé : le coefficient (i, j) de **Mᵏ** donne le **nombre de chemins de longueur k** de i vers j.

### Plus court chemin : Dijkstra

Sur un graphe pondéré (poids positifs), par exemple des routeurs avec des coûts de liaison :

1. Distance 0 pour le départ, ∞ pour les autres.
2. Choisir le sommet non traité de plus petite distance.
3. Mettre à jour les distances de ses voisins : nouvelle distance = distance du sommet + poids de l'arête, si c'est plus petit.
4. Marquer le sommet comme traité et recommencer jusqu'à l'arrivée.

> **À retenir** : c'est le principe utilisé par le protocole de routage **OSPF** (option SISR).

### Ordonnancement

Pour planifier un projet (tâches et durées), on construit un graphe des antériorités, puis on calcule les dates au plus tôt et au plus tard. Les tâches dont les deux dates sont égales forment le **chemin critique** : tout retard sur elles retarde le projet.

## Exercices

1. Une suite géométrique a pour premier terme 3 et raison 2. Calcule u(10) et la somme des 11 premiers termes.
2. Calcule A² pour A = [[0, 1], [1, 1]].
3. Dessine le graphe de matrice d'adjacence [[0,1,1],[0,0,1],[1,0,0]] et compte les chemins de longueur 2 de 1 vers 3.

## QCM

```qcm
? Une suite arithmétique a u(0) = 20 et r = 2. Que vaut u(11) ?
- 40
+ 42
- 44
- 22
> u(n) = u(0) + n × r = 20 + 22.

? Une augmentation de 5 % par an correspond à une suite géométrique de raison…
- 0,05
- 5
+ 1,05
- 0,95
> Augmenter de t % revient à multiplier par 1 + t/100.

? Le produit A × B de deux matrices est-il toujours égal à B × A ?
- Oui
+ Non, en général A × B ≠ B × A
- Seulement pour les matrices 2 × 2
- Seulement si elles sont nulles
> Le produit matriciel n'est pas commutatif.

? Dans une matrice d'adjacence M, que donne le coefficient (i, j) de M³ ?
- La distance entre i et j
+ Le nombre de chemins de longueur 3 de i vers j
- Le degré du sommet i
- Le poids de l'arête (i, j)
> Propriété fondamentale des puissances de la matrice d'adjacence.

? Que contient le chemin critique d'un projet ?
+ Les tâches dont tout retard retarde l'ensemble du projet
- Les tâches les plus coûteuses
- Les tâches facultatives
- Les tâches réalisées en premier
> Pour ces tâches, la date au plus tôt est égale à la date au plus tard.
```
