---
title: Chapitre 3 : les boucles
summary: Les boucles Tant que, Faire tant que (Répéter) et Pour, leur initialisation et leur progression, avec les traductions en C et en PHP et des exercices corrigés sur les diviseurs et les nombres parfaits.
level: debutant
---
## À quoi sert une boucle

Une boucle répète une suite d'instructions, appelée **corps de la boucle**. Il en existe trois.

| Boucle | Test de la condition | Nombre de passages |
|---|---|---|
| Tant que | avant le corps | de 0 à plusieurs, inconnu à l'avance |
| Faire tant que (Répéter) | après le corps | au moins 1, inconnu à l'avance |
| Pour | géré par la boucle | connu à l'avance |

## La boucle Tant que

```text
Tant que condition Faire
    instructions
FinTantque
```

```c
while (condition) {
    instructions;
}
```

La condition est testée **avant** chaque passage. Si elle est fausse dès le départ, le corps n'est jamais exécuté.

Deux points à surveiller :

- **l'initialisation** : les variables de la condition doivent avoir une valeur avant la boucle ;
- **la progression** : le corps doit modifier une variable de la condition, sinon la condition reste vraie et la boucle ne s'arrête jamais (boucle infinie).

> **Exemple** : afficher les nombres pairs de 2 à 20.

```text
nb ← 2                       { initialisation }
Tant que nb <= 20 Faire
    Afficher (nb)
    nb ← nb + 2              { progression }
FinTantque
```

## La boucle Faire tant que (Répéter)

```text
Faire
    instructions
Tant que condition
```

```c
do {
    instructions;
} while (condition);
```

La condition est testée **après** le corps : il est exécuté **au moins une fois**. C'est la boucle idéale pour contrôler une saisie.

```c
do {
    printf("Donner une note entre 0 et 20 : ");
    scanf("%f", &note);
} while (note < 0 || note > 20);
```

> **À retenir** : en algorithmique, on trouve aussi `Répéter … Jusqu'à condition`. La logique est inversée : on s'arrête **quand** la condition devient vraie. `Répéter … Jusqu'à i > 20` équivaut à `Faire … Tant que i <= 20`.

## La boucle Pour

```text
Pour i allant de valeurDebut à valeurFin pas de pas Faire
    instructions
FinPour
```

```c
for (i = valeurDebut; i <= valeurFin; i = i + pas) {
    instructions;
}
```

Le nombre de passages est connu à l'avance. Le pas vaut 1 par défaut et peut être négatif pour compter à rebours. La variable de boucle est gérée par la boucle : on ne la modifie pas dans le corps.

## La même somme avec les trois boucles

Somme des entiers de 10 à 20 :

```text
{ Tant que }                 { Faire tant que }           { Pour }
i ← 10                       i ← 10                       somme ← 0
somme ← 0                    somme ← 0                    Pour i allant de 10 à 20 Faire
Tant que i <= 20 Faire       Faire                            somme ← somme + i
    somme ← somme + i            somme ← somme + i        FinPour
    i ← i + 1                    i ← i + 1
FinTantque                   Tant que i <= 20
```

Dans les trois cas, somme vaut 165.

## Exercices corrigés

### Table de multiplication

```c
#include <stdio.h>

int main() {
    int nb, m;
    printf("Saisir un entier : ");
    scanf("%d", &nb);
    for (m = 1; m <= 10; m++) {
        printf("%d x %d = %d\n", nb, m, nb * m);
    }
    return 0;
}
```

### Les diviseurs d'un nombre

d est un diviseur de nb si le reste de nb divisé par d est nul : `nb % d == 0`.

```text
Algo : diviseurs
Déclarations
    nb, div : entier
Début
    Afficher ("Donner un entier : ")
    Saisir (nb)
    Pour div allant de 1 à nb Faire
        Si nb % div = 0
            Alors Afficher ("Diviseur : ", div)
        FinSi
    FinPour
Fin diviseurs
```

Pour nb = 10, l'algorithme affiche 1, 2, 5 et 10.

### Somme des diviseurs

```c
#include <stdio.h>

int main() {
    int nb, div = 1, somme = 0;
    printf("Donner un nombre entier : ");
    scanf("%d", &nb);
    while (div <= nb) {
        if (nb % div == 0) {
            somme = somme + div;
        }
        div = div + 1;
    }
    printf("La somme des diviseurs est : %d", somme);
    return 0;
}
```

### Les nombres parfaits

Un nombre est **parfait** s'il est égal à la somme de ses diviseurs, sauf lui-même : 28 = 1 + 2 + 4 + 7 + 14.

```text
Algo : parfaits
Déclarations
    b1, b2, nb, div, somme : entier
Début
    Afficher ("Donner deux bornes : ")
    Saisir (b1, b2)
    Pour nb allant de b1 à b2 Faire
        somme ← 0
        Pour div allant de 1 à nb - 1 Faire
            Si nb % div = 0
                Alors somme ← somme + div
            FinSi
        FinPour
        Si somme = nb ET nb > 1
            Alors Afficher (nb, " est parfait")
        FinSi
    FinPour
Fin parfaits
```

Entre 1 et 10 000, on trouve 6, 28, 496 et 8128.

> **Méthode** : on a ici une boucle dans une boucle. La boucle externe parcourt les nombres, la boucle interne calcule la somme des diviseurs du nombre en cours. Il faut remettre somme à 0 à chaque nouveau nombre.

## Exercices

1. Que calcule l'algorithme suivant ? Réécris-le avec une boucle Tant que, puis avec une boucle Faire tant que.

```text
total ← 0
Pour i allant de 1 à 30 Faire
    Saisir (nombre)
    total ← total + nombre
FinPour
Afficher (total)
```

2. On relève la température d'un malade toutes les deux heures pendant 24 heures. Calcule la moyenne et son écart avec 37 °C.
3. Calcule la factorielle n! = 1 × 2 × … × n d'un entier saisi.
4. Écris un programme qui affiche un menu (1 : ajouter, 2 : afficher, 0 : quitter) tant que l'utilisateur ne choisit pas 0.

## QCM

```qcm
? Quelle boucle exécute son corps au moins une fois ?
- Tant que
+ Faire tant que
- Pour
- Aucune
> La condition est testée après le corps.

? Combien de fois s'exécute « Pour i allant de 3 à 7 » ?
- 4
+ 5
- 7
- 3
> 7 − 3 + 1 = 5 passages (i = 3, 4, 5, 6, 7).

? Que provoque l'oubli de la progression dans une boucle Tant que ?
- Une erreur de syntaxe
+ Une boucle infinie si la condition est vraie au départ
- Le corps n'est jamais exécuté
- La boucle s'exécute une seule fois
> La condition ne change jamais : elle reste vraie.

? Quelle boucle choisir quand le nombre de répétitions est connu à l'avance ?
- Tant que
- Faire tant que
+ Pour
- Selon
> La boucle Pour est la seule boucle déterminée.

? Quelle boucle convient le mieux pour redemander une saisie tant qu'elle est incorrecte ?
- Pour
+ Faire tant que
- Selon
- Si
> Il faut saisir au moins une fois avant de pouvoir tester la valeur.

? Pourquoi 28 est-il un nombre parfait ?
- Parce qu'il est pair
- Parce qu'il est divisible par 7
+ Parce que 1 + 2 + 4 + 7 + 14 = 28
- Parce que 2 + 8 = 10
> La somme de ses diviseurs, sauf lui-même, est égale à 28.

? Quelle condition teste en C que div est un diviseur de nb ?
- nb / div == 0
+ nb % div == 0
- div % nb == 0
- nb == div
> Le reste de la division de nb par div doit être nul.
```
