---
title: Chapitre 2 : les alternatives
summary: L'alternative simple, l'alternative double, les alternatives imbriquées et le choix multiple, en algorithme puis en C et en PHP, avec l'équation du premier degré, le prix du cinéma et la validité d'une date.
level: debutant
---
## Pourquoi des alternatives

Sans structure de contrôle, les instructions s'exécutent les unes après les autres. Une **alternative** permet de n'exécuter certaines instructions que si une **condition** est vérifiée.

Une condition est une expression qui vaut vrai ou faux :

- **simple** : une comparaison, par exemple `note >= 10` ;
- **composée** : plusieurs comparaisons reliées par `ET`, `OU`, `NON`, par exemple `note < 0 OU note > 20`.

Priorité des opérateurs logiques : `NON` avant `ET`, `ET` avant `OU`. On met des parenthèses pour imposer un autre ordre.

## L'alternative simple

Le bloc est exécuté si la condition est vraie. Sinon, il est sauté.

```text
Si note < 0 OU note > 20
    Alors Afficher ("La note saisie est erronée.")
FinSi
```

```c
if (note < 0 || note > 20) {
    printf("La note saisie est erronée.");
}
```

En C et en PHP : `&&` pour ET, `||` pour OU, `!` pour NON, `==` pour l'égalité et `!=` pour la différence.

## L'alternative double

On exécute un bloc ou l'autre, jamais les deux.

```text
Si moyenne >= 10
    Alors Afficher ("Étudiant admis")
    Sinon Afficher ("Étudiant recalé")
FinSi
```

```c
if (moyenne >= 10) {
    printf("Étudiant admis");
} else {
    printf("Étudiant recalé");
}
```

## Les alternatives imbriquées

On peut placer une alternative dans une autre. Chaque `Si` a son `FinSi`, et chaque `Sinon` se rapporte au `Si` le plus proche qui n'est pas encore fermé : l'indentation aide à ne pas se tromper.

```text
Si a > b
    Alors Afficher (a, " est supérieur à ", b)
    Sinon Si a < b
              Alors Afficher (a, " est inférieur à ", b)
              Sinon Afficher (a, " est égal à ", b)
          FinSi
FinSi
```

En C et en PHP, on écrit souvent `else if` :

```c
if (a > b) {
    printf("%d est supérieur à %d", a, b);
} else if (a < b) {
    printf("%d est inférieur à %d", a, b);
} else {
    printf("%d est égal à %d", a, b);
}
```

## Le choix multiple

Quand on compare une même variable à plusieurs valeurs, `Selon` est plus lisible qu'une série de `Si`. L'expression doit être de type entier ou caractère.

```text
Selon jour Faire
    1, 2, 3, 4, 5 : Afficher ("Jour de travail")
    6, 7          : Afficher ("Jour de repos")
    Sinon         : Afficher ("Erreur de saisie")
FinSelon
```

```c
switch (jour) {
    case 1: case 2: case 3: case 4: case 5:
        printf("Jour de travail");
        break;
    case 6: case 7:
        printf("Jour de repos");
        break;
    default:
        printf("Erreur de saisie");
        break;
}
```

> **Attention** : en C et en PHP, chaque `case` se termine par `break`. Sans lui, l'exécution continue dans le `case` suivant.

## Exercices corrigés

### Nombre pair ou impair

```c
#include <stdio.h>

int main() {
    int nb;
    printf("Donner un nombre entier : ");
    scanf("%d", &nb);
    if (nb % 2 == 0) {
        printf("Nombre pair");
    } else {
        printf("Nombre impair");
    }
    return 0;
}
```

### Équation du premier degré a·x + b = 0

Si a = 0, l'équation devient b = 0 : soit tous les réels sont solutions (b = 0), soit aucun (b ≠ 0). Sinon, x = −b / a.

```text
Algo : equation_1
Déclarations
    a, b, x : réel
Début
    Afficher ("Donner a puis b : ")
    Saisir (a, b)
    Si a = 0
        Alors Si b = 0
                  Alors Afficher ("Tous les réels sont solutions.")
                  Sinon Afficher ("Pas de solution.")
              FinSi
        Sinon x ← -b / a
              Afficher ("La solution est : ", x)
    FinSi
Fin equation_1
```

```c
#include <stdio.h>

int main() {
    float a, b, x;
    printf("Donner a : ");
    scanf("%f", &a);
    printf("Donner b : ");
    scanf("%f", &b);
    if (a == 0) {
        if (b == 0) {
            printf("Tous les réels sont solutions.");
        } else {
            printf("Pas de solution.");
        }
    } else {
        x = -b / a;
        printf("La solution est : %.2f", x);
    }
    return 0;
}
```

### Le prix d'une place de cinéma

Le prix dépend du tarif de base, de l'âge et du numéro du jour (1 = lundi) :

- mardi et dimanche : 50 % de réduction pour les moins de 18 ans et les plus de 60 ans ;
- mercredi : gratuit pour les moins de 18 ans ;
- les autres jours : tarif de base.

```php
<?php
switch ($jour) {
    case 2: case 7:
        $prix = ($age < 18 || $age > 60) ? $tarif * 0.5 : $tarif;
        break;
    case 3:
        $prix = ($age < 18) ? 0 : $tarif;
        break;
    case 1: case 4: case 5: case 6:
        $prix = $tarif;
        break;
    default:
        $prix = null;
}
echo $prix === null ? "Erreur de saisie" : "Prix à payer : $prix euros";
```

### Vérifier qu'une date est valide

Une année est **bissextile** si elle est divisible par 4 et pas par 100, ou si elle est divisible par 400.

```text
Algo : date_valide
Déclarations
    jour, mois, annee, nbJours : entier
Début
    Afficher ("Jour, mois et année : ")
    Saisir (jour, mois, annee)
    Selon mois Faire
        4, 6, 9, 11 : nbJours ← 30
        2           : Si (annee % 4 = 0 ET annee % 100 ≠ 0) OU annee % 400 = 0
                          Alors nbJours ← 29
                          Sinon nbJours ← 28
                      FinSi
        Sinon       : nbJours ← 31
    FinSelon
    Si mois < 1 OU mois > 12 OU annee <= 0 OU jour < 1 OU jour > nbJours
        Alors Afficher ("Date invalide")
        Sinon Afficher ("Date valide")
    FinSi
Fin date_valide
```

## Exercices

1. Écris l'algorithme puis le programme C qui résout l'équation du second degré a·x² + b·x + c = 0 (pense au cas a = 0 et au signe du discriminant).
2. Un élève a trois notes : mathématiques (coefficient 3), informatique (4) et français (2). Calcule sa moyenne et affiche une appréciation selon la tranche : 0-5, 5-10, 10-15, 15-20.
3. Simule un retrait d'argent : on saisit le solde et le montant, on affiche un message et le nouveau solde. Ajoute ensuite une autorisation de découvert.
4. Écris une mini-calculatrice : deux nombres et une opération (+, -, ×, /, %) avec un `Selon`. Gère la division par zéro.

## QCM

```qcm
? Quand le bloc d'une alternative simple est-il exécuté ?
+ Seulement si la condition est vraie
- Toujours
- Seulement si la condition est fausse
- Une fois sur deux
> Si la condition est fausse, le bloc est sauté.

? Dans une alternative double, combien de blocs sont exécutés ?
- Les deux
+ Un seul des deux
- Aucun
- Cela dépend du nombre de Sinon
> Les deux blocs s'excluent : c'est l'un ou l'autre.

? Comment écrit-on « a différent de b » en C et en PHP ?
- a <> b
- a =! b
+ a != b
- a ≠ b
> L'opérateur de différence est !=.

? Que se passe-t-il si on oublie break à la fin d'un case ?
- Le programme ne compile pas
+ L'exécution continue dans le case suivant
- Le switch s'arrête
- Le default est exécuté à la place
> Sans break, on « tombe » dans les case suivants.

? Quelle condition détecte une note invalide (hors de 0 à 20) ?
- note < 0 ET note > 20
+ note < 0 OU note > 20
- note >= 0 OU note <= 20
- NON (note < 0)
> Une note ne peut pas être à la fois inférieure à 0 et supérieure à 20 : il faut un OU.

? L'année 1900 est-elle bissextile ?
- Oui, car elle est divisible par 4
+ Non, car elle est divisible par 100 sans l'être par 400
- Oui, car elle est divisible par 100
- Non, car elle n'est pas divisible par 4
> 1900 est divisible par 100 mais pas par 400. L'année 2000, elle, était bissextile.

? De quel type doit être l'expression d'un Selon ?
- Réel
- Booléen
+ Entier ou caractère
- Chaîne de caractères
> Le choix multiple compare l'expression à des valeurs précises et énumérables.
```
