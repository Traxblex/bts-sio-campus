---
title: Chapitre 5 : les procédures et les fonctions
summary: Découper un programme en sous-programmes, déclarer une procédure et une fonction, passer des paramètres en entrée, en sortie ou en entrée-sortie, variables locales et globales, et la récursivité avec la factorielle et Fibonacci.
level: intermediaire
---
## Pourquoi des sous-programmes

Les procédures et les fonctions appliquent la méthode descendante : chaque sous-problème devient un sous-programme. On y gagne :

- **pas de répétition** : un traitement utilisé à plusieurs endroits n'est écrit qu'une fois ;
- **de la lisibilité** : le programme principal se lit comme une suite d'étapes nommées ;
- **une maintenance plus facile** : une correction se fait à un seul endroit.

## La procédure

Une procédure réalise une tâche. Elle a ses propres déclarations et instructions. Elle ne renvoie pas de valeur directement, mais elle peut modifier des paramètres de sortie.

```text
Procédure nom_procedure (liste de paramètres)
Déclarations
    { variables locales }
Début
    instructions
Fin nom_procedure
```

Exemple : afficher la somme des entiers entre deux bornes.

```text
Procédure somme (E a, b : entier)
Déclarations
    i, s : entier
Début
    s ← 0
    Pour i allant de a à b Faire
        s ← s + i
    FinPour
    Afficher ("La somme est : ", s)
Fin somme
```

```c
void somme(int a, int b) {
    int i, s = 0;
    for (i = a; i <= b; i++) {
        s = s + i;
    }
    printf("La somme est : %d", s);
}
```

En C, une procédure est une fonction de type `void`.

## La fonction

Une fonction renvoie **toujours une seule valeur**. Le type de cette valeur est le type de la fonction.

```text
Fonction somme (E a, b : entier) : entier
Déclarations
    i, s : entier
Début
    s ← 0
    Pour i allant de a à b Faire
        s ← s + i
    FinPour
    Retourner s
Fin somme
```

```c
int somme(int a, int b) {
    int i, s = 0;
    for (i = a; i <= b; i++) {
        s = s + i;
    }
    return s;
}
```

## L'appel

On appelle un sous-programme par son nom suivi des **paramètres effectifs** (les valeurs réelles). Ils doivent correspondre aux **paramètres formels** de la déclaration en **nombre, ordre et type**.

```c
int main() {
    int x, y, z;
    printf("Donner deux bornes : ");
    scanf("%d %d", &x, &y);
    somme(x, y);          /* appel d'une procédure : instruction seule */
    z = somme(x, y);      /* appel d'une fonction : on récupère la valeur */
    printf("Résultat : %d", z);
    return 0;
}
```

## Les paramètres

| Mode | Notation | Rôle |
|---|---|---|
| Entrée | `E` | La valeur est fournie au sous-programme, qui ne la modifie pas. |
| Sortie | `S` | Le sous-programme calcule la valeur et la renvoie à l'appelant. |
| Entrée-sortie | `E/S` | La valeur est fournie, modifiée, et l'appelant récupère la nouvelle valeur. |

```text
Procédure somme (E a, b : entier ; S s : entier)
```

En C, un paramètre de sortie se passe par **adresse** avec un pointeur :

```c
void somme(int a, int b, int *s) {
    int i;
    *s = 0;
    for (i = a; i <= b; i++) {
        *s = *s + i;
    }
}
/* appel : somme(x, y, &z); */
```

## Variables locales et globales

- Une variable **locale** est déclarée dans un sous-programme. Elle n'existe que pendant son exécution et n'est pas visible ailleurs.
- Une variable **globale** est déclarée en dehors de tout sous-programme. Elle est visible partout.

> **Astuce** : préfère les paramètres aux variables globales. Un sous-programme qui ne dépend que de ses paramètres est plus facile à tester et à réutiliser.

## La récursivité

Une fonction est **récursive** si elle s'appelle elle-même. Il faut toujours un **cas d'arrêt**, sinon les appels ne s'arrêtent jamais.

Exemple : la factorielle, n! = n × (n − 1)!, avec 0! = 1.

```text
{ version itérative }                  { version récursive }
Fonction fact (E n : entier) : entier  Fonction fact (E n : entier) : entier
Déclarations                           Début
    i, f : entier                          Si n <= 1
Début                                          Alors Retourner 1
    f ← 1                                      Sinon Retourner n × fact(n - 1)
    Pour i allant de 1 à n Faire           FinSi
        f ← f × i                      Fin fact
    FinPour
    Retourner f
Fin fact
```

Pour fact(4), les appels s'empilent : fact(4) appelle fact(3), qui appelle fact(2), qui appelle fact(1). fact(1) renvoie 1 (cas d'arrêt), puis on remonte la pile : 2 × 1 = 2, 3 × 2 = 6, 4 × 6 = **24**.

## Exercice corrigé : la puissance

Calculer aᵇ par multiplications successives (b ≥ 0).

```c
#include <stdio.h>

int puissance(int a, int b) {
    int i, p = 1;
    for (i = 1; i <= b; i++) {
        p = p * a;
    }
    return p;
}

int main() {
    int nb, exposant;
    printf("Nombre et exposant : ");
    scanf("%d %d", &nb, &exposant);
    printf("%d puissance %d = %d", nb, exposant, puissance(nb, exposant));
    return 0;
}
```

## Exercices

1. Complète la fonction puissance pour accepter un exposant négatif : 2⁻² = 1/4. Le résultat devient un réel.
2. Écris une procédure qui reçoit un tableau de 20 entiers et une valeur, et renvoie en sortie un booléen (trouvé ou non) et l'indice de la valeur.
3. Écris la fonction récursive de Fibonacci : f(0) = 0, f(1) = 1 et f(n) = f(n − 1) + f(n − 2). La suite commence par 0, 1, 1, 2, 3, 5, 8, 13, 21, 34.
4. Réécris le programme des nombres parfaits avec une fonction `sommeDiviseurs(nb)` et une procédure `listerParfaits(b1, b2)`.

## QCM

```qcm
? Quelle est la différence principale entre une fonction et une procédure ?
+ Une fonction renvoie une valeur, une procédure non
- Une procédure a des paramètres, une fonction non
- Une fonction ne peut pas afficher de texte
- Il n'y en a aucune
> La fonction renvoie une valeur avec Retourner (return en C).

? Comment écrit-on une procédure en C ?
- procedure nom()
+ void nom()
- int nom()
- function nom()
> Une procédure est une fonction qui ne renvoie rien : son type est void.

? Que doivent respecter les paramètres effectifs par rapport aux paramètres formels ?
- Seulement le nombre
- Seulement les noms
+ Le nombre, l'ordre et le type
- Rien de particulier
> Le premier paramètre effectif est associé au premier paramètre formel, et ainsi de suite.

? Où une variable locale est-elle visible ?
- Dans tout le programme
+ Seulement dans le sous-programme où elle est déclarée
- Seulement dans le programme principal
- Dans tous les sous-programmes appelés ensuite
> Elle n'existe que pendant l'exécution de son sous-programme.

? Que manque-t-il à une fonction récursive qui ne s'arrête jamais ?
- Une variable locale
- Un paramètre de sortie
+ Un cas d'arrêt
- Une boucle Pour
> Le cas d'arrêt renvoie une valeur sans nouvel appel.

? Combien vaut fact(4) ?
- 4
- 10
- 16
+ 24
> 4 × 3 × 2 × 1 = 24.

? Comment un paramètre de sortie est-il passé en C ?
- Par valeur
+ Par adresse, avec un pointeur
- Avec le mot-clé out
- Avec une variable globale obligatoirement
> La fonction reçoit l'adresse de la variable (&z) et la modifie avec *s.
```
