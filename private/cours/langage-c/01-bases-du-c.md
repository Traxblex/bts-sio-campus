---
title: Les bases du langage C
summary: Structure d'un programme C, types, printf et scanf, opérateurs, conditions et boucles, avec la traduction des algorithmes du rectangle et des équations du premier et du second degré.
level: debutant
---
## Un langage compilé

Le C date de 1972. C'est un langage **compilé** : le compilateur traduit le code source en un exécutable avant de pouvoir le lancer. On l'utilise pour les systèmes, les pilotes et les programmes qui doivent être rapides. C'est aussi un excellent langage pour apprendre, car il oblige à tout déclarer.

## Structure d'un programme

```c
#include <stdio.h>      /* bibliothèque des entrées-sorties : printf, scanf */

int main() {            /* point d'entrée du programme */
    printf("Bonjour");
    return 0;           /* 0 signifie : le programme s'est bien terminé */
}
```

- Chaque instruction se termine par un point-virgule.
- Les blocs sont délimités par des accolades.
- Les commentaires s'écrivent `/* … */` ou `// …`.

## Du pseudo-code au C

| Algorithme | C |
|---|---|
| `x : entier` | `int x;` |
| `prix : réel` | `float prix;` ou `double prix;` |
| `c : caractère` | `char c;` |
| `trouve : booléen` | `int trouve;` (0 = faux, 1 = vrai), ou `bool` avec `<stdbool.h>` |
| `Saisir (x)` | `scanf("%d", &x);` |
| `Afficher ("x = ", x)` | `printf("x = %d", x);` |
| `x ← 5` | `x = 5;` |
| `x = 5` (test) | `x == 5` |
| `ET`, `NON` | `&&`, `!` |

Le `OU` logique s'écrit `||` (deux barres verticales).

## printf et scanf

Le **format** indique le type de la valeur :

| Format | Type |
|---|---|
| `%d` | int |
| `%f` | float (`%.2f` pour 2 décimales) |
| `%lf` | double (dans scanf) |
| `%c` | char |
| `%s` | chaîne de caractères |

```c
int age;
float taille;
printf("Âge et taille : ");
scanf("%d %f", &age, &taille);
printf("Tu as %d ans et tu mesures %.2f m\n", age, taille);
```

> **Attention** : dans `scanf`, on donne l'**adresse** de la variable avec `&`. Oublier le `&` fait planter le programme ou donne des valeurs fausses. Exception : pour une chaîne (`char nom[30]`), le nom du tableau est déjà une adresse, on écrit `scanf("%29s", nom);`.

`\n` passe à la ligne dans un `printf`.

## Exemple : surface et périmètre d'un rectangle

```c
#include <stdio.h>

int main() {
    float lg, lr, s, p;
    printf("Donner la longueur : ");
    scanf("%f", &lg);
    printf("Donner la largeur : ");
    scanf("%f", &lr);
    s = lg * lr;
    p = 2 * (lg + lr);
    printf("La surface est de : %.2f\n", s);
    printf("Le périmètre est de : %.2f\n", p);
    return 0;
}
```

## La division entière

Entre deux entiers, `/` donne le **quotient entier** et `%` le **reste**. `7 / 2` vaut 3, alors que `7.0 / 2` vaut 3.5.

```c
int total = 3725;
int h = total / 3600;          /* 1 */
int m = (total % 3600) / 60;   /* 2 */
int s = total % 60;            /* 5 */
```

## Conditions et boucles

```c
if (condition) { … } else if (autre) { … } else { … }

switch (choix) {
    case 1: … break;
    default: … break;
}

while (condition) { … }
do { … } while (condition);
for (i = 0; i < 10; i++) { … }
```

`i++` ajoute 1 à i, `i--` retire 1, `x += 5` ajoute 5 à x.

## Exercice corrigé : l'équation du second degré

On résout a·x² + b·x + c = 0. Si a = 0, on se ramène au premier degré. Sinon on calcule le discriminant Δ = b² − 4ac.

```c
#include <stdio.h>
#include <math.h>   /* pour sqrt ; compiler avec -lm sous Linux */

int main() {
    float a, b, c, delta;
    printf("Donner a, b et c : ");
    scanf("%f %f %f", &a, &b, &c);

    if (a == 0) {
        if (b == 0) {
            printf(c == 0 ? "Tous les réels sont solutions\n" : "Pas de solution\n");
        } else {
            printf("Solution unique : %.2f\n", -c / b);
        }
    } else {
        delta = b * b - 4 * a * c;
        if (delta < 0) {
            printf("Pas de solution réelle\n");
        } else if (delta == 0) {
            printf("Solution double : %.2f\n", -b / (2 * a));
        } else {
            printf("x1 = %.2f et x2 = %.2f\n",
                   (-b - sqrt(delta)) / (2 * a),
                   (-b + sqrt(delta)) / (2 * a));
        }
    }
    return 0;
}
```

> **Piège** : `-b / 2*a` se lit `(-b / 2) * a`, car `/` et `*` ont la même priorité et s'évaluent de gauche à droite. Il faut écrire `-b / (2 * a)`.

## Exercices

1. Calcule le prix TTC et la TVA d'un produit à partir de son prix HT, de sa quantité et du taux de TVA.
2. Écris le programme du prix de cinéma : tarif de base, âge et numéro du jour (réduction le mardi et le dimanche, gratuit le mercredi pour les moins de 18 ans).
3. Calcule la factorielle d'un entier saisi. À partir de quelle valeur le résultat devient-il faux avec un `int` ? Essaie avec `long long` et le format `%lld`.

## QCM

```qcm
? Quel format utiliser dans printf pour afficher un float avec deux décimales ?
- %d
+ %.2f
- %2d
- %c
> %f affiche un réel, .2 limite à deux chiffres après la virgule.

? Pourquoi écrit-on &x dans scanf("%d", &x) ?
+ scanf a besoin de l'adresse de x pour y ranger la valeur
- Pour convertir x en entier
- C'est une faute de frappe courante
- Pour afficher x
> & donne l'adresse mémoire de la variable.

? Que vaut 7 / 2 en C si 7 et 2 sont des int ?
- 3.5
+ 3
- 4
- 1
> La division entre deux entiers donne le quotient entier.

? Comment écrit-on le test d'égalité en C ?
- =
+ ==
- ===
- :=
> = est l'affectation, == compare deux valeurs.

? Que vaut -b / 2*a avec b = 4 et a = 2 ?
- -1
+ -4
- -0,5
- 1
> (-4 / 2) × 2 = -4 : il fallait écrire -b / (2 * a), qui vaut -1.

? Que renvoie main quand le programme se termine normalement ?
+ 0
- 1
- -1
- Rien
> Par convention, 0 signifie que tout s'est bien passé.
```
