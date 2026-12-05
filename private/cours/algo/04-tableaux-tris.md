---
title: Chapitre 4 : les tableaux, la recherche et les tris
summary: Déclarer et parcourir un tableau, chercher une valeur, calculer le minimum, le maximum et la moyenne, faire une rotation, trier par permutation, par sélection et par bulle, et chercher par dichotomie.
level: intermediaire
---
## Définition

Un **tableau** est un ensemble d'éléments **de même type**, rangés dans des cases mémoire contiguës et repérés par un **indice** (leur position).

Un tableau est défini par :

- **son nom**, construit comme un nom de variable ;
- **sa taille** : le nombre maximum d'éléments ;
- **sa dimension** : une ligne (vecteur) ou plusieurs lignes et colonnes (matrice).

| | Algorithme | C | PHP |
|---|---|---|---|
| Vecteur | `tab : tableau [10] de entier` | `int tab[10];` | `$tab = array();` |
| Matrice | `m : tableau [3][4] de réel` | `float m[3][4];` | `$m = array();` |
| Accès | `tab[i]`, `m[i][j]` | `tab[i]`, `m[i][j]` | `$tab[$i]`, `$m[$i][$j]` |

> **Attention** : en algorithmique, les indices vont de 1 à la taille. En C, en PHP et en Java, ils vont de **0 à taille − 1**. Un tableau C de 10 cases va de `tab[0]` à `tab[9]`.

## Remplir et afficher

On parcourt toutes les cases avec une boucle Pour.

```text
Pour i allant de 1 à 10 Faire
    Afficher ("Donner l'élément ", i, " : ")
    Saisir (tab[i])
FinPour

Pour i allant de 1 à 10 Faire
    Afficher ("Élément ", i, " : ", tab[i])
FinPour
```

```c
for (i = 0; i < 10; i++) {
    printf("Donner l'élément %d : ", i + 1);
    scanf("%d", &tab[i]);
}
```

## Minimum, maximum et moyenne

On part du premier élément, puis on compare chaque élément au minimum et au maximum trouvés jusque-là.

```c
min = tab[0];
max = tab[0];
somme = 0;
for (i = 0; i < 10; i++) {
    if (tab[i] < min) { min = tab[i]; }
    if (tab[i] > max) { max = tab[i]; }
    somme = somme + tab[i];
}
moyenne = somme / 10;
```

## Recherche séquentielle

On compare chaque case à la valeur cherchée et on s'arrête dès qu'on la trouve. Un booléen `trouve` sert à arrêter la boucle.

```text
i ← 1
trouve ← faux
Tant que i <= 10 ET trouve = faux Faire
    Si tab[i] = valeur
        Alors trouve ← vrai
        Sinon i ← i + 1
    FinSi
FinTantque
Si trouve = vrai
    Alors Afficher ("Trouvée à la position ", i)
    Sinon Afficher ("Valeur absente")
FinSi
```

**Variante** : compter le nombre d'occurrences. On ne s'arrête pas, on parcourt tout le tableau et on incrémente un compteur à chaque égalité.

## Rotation d'un tableau

Une rotation à gauche décale chaque élément d'une case vers la gauche, le premier passe à la fin.

```c
/* rotation à gauche d'un tableau de n éléments */
temp = tab[0];
for (i = 0; i < n - 1; i++) {
    tab[i] = tab[i + 1];
}
tab[n - 1] = temp;
```

Pour une rotation à droite, on part de la fin : `temp = tab[n-1]`, puis `tab[i] = tab[i-1]` pour i de n − 1 à 1, et enfin `tab[0] = temp`. Pour faire k rotations, on place ce code dans une boucle qui tourne k fois.

## Les tris

Les exemples trient le tableau `7 5 4 3 6` par ordre croissant.

### Tri par permutation

Pour chaque case i, on compare tab[i] à toutes les cases suivantes et on les échange si elles ne sont pas dans l'ordre. Après le passage i, la case i contient la bonne valeur.

```text
7 5 4 3 6
3 7 5 4 6    après le passage 1
3 4 7 5 6    après le passage 2
3 4 5 7 6    après le passage 3
3 4 5 6 7    après le passage 4
```

```c
for (i = 0; i < n - 1; i++) {
    for (j = i + 1; j < n; j++) {
        if (tab[i] > tab[j]) {
            temp = tab[i];
            tab[i] = tab[j];
            tab[j] = temp;
        }
    }
}
```

> **Méthode** : pour échanger deux cases, il faut une variable temporaire. Sans elle, `tab[i] = tab[j]` écraserait l'ancienne valeur de tab[i].

### Tri par sélection

Pour chaque case i, on cherche le plus petit élément du reste du tableau, puis on fait **un seul échange**.

```c
for (i = 0; i < n - 1; i++) {
    indiceMin = i;
    for (j = i + 1; j < n; j++) {
        if (tab[j] < tab[indiceMin]) {
            indiceMin = j;
        }
    }
    temp = tab[i];
    tab[i] = tab[indiceMin];
    tab[indiceMin] = temp;
}
```

### Tri à bulle

On compare les éléments **voisins** deux à deux et on les échange s'ils sont mal placés. Les grandes valeurs « remontent » vers la fin. On recommence tant qu'un passage a fait au moins un échange.

```text
7 5 4 3 6
5 4 3 6 7    passage 1 : quatre échanges
4 3 5 6 7    passage 2 : deux échanges
3 4 5 6 7    passage 3 : un échange
3 4 5 6 7    passage 4 : aucun échange, le tableau est trié
```

```c
do {
    permut = 0;
    for (i = 0; i < n - 1; i++) {
        if (tab[i] > tab[i + 1]) {
            temp = tab[i];
            tab[i] = tab[i + 1];
            tab[i + 1] = temp;
            permut = 1;
        }
    }
} while (permut == 1);
```

## Recherche dichotomique

Elle ne marche que sur un tableau **trié**. On compare la valeur au milieu du tableau : si elle est plus petite, on continue dans la moitié gauche, sinon dans la moitié droite. À chaque étape, la zone de recherche est divisée par deux.

Exemple : chercher 9 dans `1 3 5 6 7 9 11`. Le milieu est 6 ; 9 > 6, on garde `7 9 11` ; le milieu est 9 : trouvé en deux comparaisons.

```text
debut ← 1
fin ← n
trouve ← faux
Tant que trouve = faux ET debut <= fin Faire
    milieu ← (debut + fin) DIV 2
    Si valeur < tab[milieu]
        Alors fin ← milieu - 1
        Sinon Si valeur > tab[milieu]
                  Alors debut ← milieu + 1
                  Sinon trouve ← vrai
              FinSi
    FinSi
FinTantque
```

> **Attention** : la condition est `debut <= fin` et non `debut < fin`. Avec `<`, la recherche s'arrête trop tôt quand il ne reste qu'une case, et on peut manquer la valeur.

## Exercices

1. Saisis dix prix dans un tableau et affiche le minimum, le maximum et la moyenne.
2. Une classe a 25 élèves avec trois notes chacun : mathématiques (coefficient 3), français (2), informatique (5). Range les moyennes dans un tableau, affiche « admis » ou « recalé » pour chacun puis la moyenne de la classe.
3. Un pilote fait des essais chronométrés jusqu'à obtenir 10 temps différents : un temps déjà réalisé est refusé. Affiche ensuite le temps moyen et le record.
4. Fusionne deux tableaux triés dans un troisième tableau trié. Exemple : `12 15 16 18 20 25` et `2 3 19 22 29 30 31`.

## QCM

```qcm
? Quel est l'indice du dernier élément d'un tableau C déclaré int tab[10] ?
- 10
+ 9
- 11
- 1
> En C, les indices vont de 0 à taille − 1.

? Quelle est la condition indispensable pour une recherche dichotomique ?
- Le tableau contient des entiers
+ Le tableau est trié
- Le tableau a une taille paire
- La valeur cherchée est au milieu
> On élimine la moitié du tableau à chaque étape grâce à l'ordre des éléments.

? Pourquoi utilise-t-on une variable temp pour échanger deux cases ?
+ Pour ne pas perdre la première valeur quand on l'écrase
- Pour accélérer le tri
- Parce que le C l'impose
- Pour compter les échanges
> Sans elle, après tab[i] = tab[j], l'ancienne valeur de tab[i] est perdue.

? Que compare le tri à bulle ?
- Chaque élément au premier élément
+ Les éléments voisins deux à deux
- Le minimum et le maximum
- L'élément du milieu à la valeur cherchée
> Il compare tab[i] et tab[i+1] et les échange s'ils sont mal placés.

? Quand le tri à bulle s'arrête-t-il ?
- Après n passages exactement
+ Quand un passage complet ne fait aucun échange
- Quand le premier élément est le plus petit
- Après le premier échange
> S'il n'y a eu aucun échange, tous les voisins sont dans l'ordre.

? Combien d'échanges le tri par sélection fait-il au plus à chaque passage ?
+ Un seul
- Autant que d'éléments
- Deux
- Aucun
> On cherche d'abord l'indice du minimum, puis on fait un seul échange.

? Un tableau trié contient 1 000 éléments. Combien de comparaisons faut-il au maximum avec la dichotomie ?
- 1 000
- 500
+ Environ 10
- 100
> On divise par deux à chaque étape : 2¹⁰ = 1 024.
```
