---
title: Tris, recherche et complexité
summary: Recherche séquentielle et dichotomique, tri par sélection, à bulles et par insertion, et notion de complexité (notation O).
level: intermediaire
---
## Recherche séquentielle

On parcourt le tableau du début à la fin.

```text
FONCTION rechercher(t : tableau[1..n], x) : entier
DÉBUT
    POUR i DE 1 À n FAIRE
        SI t[i] = x ALORS
            RETOURNER i
        FIN SI
    FIN POUR
    RETOURNER -1     // non trouvé
FIN
```

Dans le pire cas on fait **n** comparaisons : complexité **O(n)**.

## Recherche dichotomique

Uniquement sur un tableau **trié**. On compare avec l'élément du milieu et on élimine la moitié du tableau à chaque étape.

```text
FONCTION dicho(t : tableau[1..n] trié, x) : entier
VARIABLES deb, fin, milieu : entier
DÉBUT
    deb ← 1
    fin ← n
    TANT QUE deb <= fin FAIRE
        milieu ← (deb + fin) DIV 2
        SI t[milieu] = x ALORS
            RETOURNER milieu
        SINON SI t[milieu] < x ALORS
            deb ← milieu + 1
        SINON
            fin ← milieu - 1
        FIN SI
    FIN TANT QUE
    RETOURNER -1
FIN
```

Pour 1 million d'éléments : 20 comparaisons au maximum ! Complexité **O(log n)**.

## Tri par sélection

On cherche le minimum et on le place en première position, puis on recommence sur le reste.

```php
function triSelection(array $t): array
{
    $n = count($t);
    for ($i = 0; $i < $n - 1; $i++) {
        $min = $i;
        for ($j = $i + 1; $j < $n; $j++) {
            if ($t[$j] < $t[$min]) {
                $min = $j;
            }
        }
        [$t[$i], $t[$min]] = [$t[$min], $t[$i]];   // échange
    }
    return $t;
}
```

## Tri à bulles

On compare les éléments voisins et on les échange s'ils sont mal placés ; les plus grands « remontent » à la fin.

```java
static void triBulles(int[] t) {
    boolean echange = true;
    for (int fin = t.length - 1; fin > 0 && echange; fin--) {
        echange = false;
        for (int j = 0; j < fin; j++) {
            if (t[j] > t[j + 1]) {
                int tmp = t[j]; t[j] = t[j + 1]; t[j + 1] = tmp;
                echange = true;
            }
        }
    }
}
```

## Tri par insertion

Comme quand on trie des cartes en main : on insère chaque élément à sa place parmi ceux déjà triés.

```javascript
function triInsertion(t) {
  for (let i = 1; i < t.length; i++) {
    const cle = t[i];
    let j = i - 1;
    while (j >= 0 && t[j] > cle) {
      t[j + 1] = t[j];
      j--;
    }
    t[j + 1] = cle;
  }
  return t;
}
```

## La complexité

La complexité mesure **comment le temps d'exécution évolue** quand la taille des données (n) augmente.

| Notation | Nom | Exemple | n = 1 000 |
|---|---|---|---|
| O(1) | constante | accès `t[i]` | 1 |
| O(log n) | logarithmique | dichotomie | ≈ 10 |
| O(n) | linéaire | recherche séquentielle | 1 000 |
| O(n log n) | quasi-linéaire | tri fusion, `sort()` | ≈ 10 000 |
| O(n²) | quadratique | tris sélection / bulles / insertion | 1 000 000 |

> **À retenir** : deux boucles imbriquées sur n éléments → O(n²). En pratique on utilise les fonctions de tri du langage (`sort`, `Arrays.sort`), qui sont en O(n log n).

## La récursivité

Une fonction récursive s'appelle elle-même. Il faut **toujours un cas de base** pour s'arrêter.

```php
function factorielle(int $n): int
{
    if ($n <= 1) {
        return 1;            // cas de base
    }
    return $n * factorielle($n - 1);
}
```

## Exercices

1. Fais la trace du tri par sélection sur `[5, 2, 9, 1, 7]`.
2. Combien de comparaisons fait au maximum une recherche dichotomique sur 1 024 éléments ?
3. Écris une fonction récursive qui calcule la somme des chiffres d'un nombre (`1234` → `10`).

## QCM

```qcm
? Quelle condition est nécessaire pour une recherche dichotomique ?
- Le tableau doit contenir des nombres positifs
+ Le tableau doit être trié
- Le tableau doit avoir une taille paire
- Aucune
> On compare avec l'élément du milieu pour éliminer la moitié qui ne peut pas contenir la valeur.

? Quelle est la complexité de la recherche dichotomique ?
- O(n)
+ O(log n)
- O(n²)
- O(1)
> À chaque étape on divise par deux : 20 comparaisons suffisent pour un million d'éléments.

? Quelle est la complexité des tris par sélection, à bulles et par insertion dans le pire cas ?
- O(n)
- O(n log n)
+ O(n²)
- O(log n)
> Deux boucles imbriquées sur n éléments.

? Qu'est-ce qui est indispensable dans une fonction récursive ?
+ Un cas de base qui arrête les appels
- Une boucle POUR
- Un tableau
- Une variable globale
> Sans cas de base, la fonction s'appelle à l'infini (dépassement de pile).

? Combien de comparaisons fait au maximum une recherche séquentielle dans un tableau de 1 000 éléments ?
- 10
- 500
+ 1 000
- 1 000 000
> Dans le pire cas (élément absent ou en dernière position), on parcourt tout le tableau.
```
