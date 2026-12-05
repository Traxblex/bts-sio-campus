---
title: Tableaux, fonctions et menus en C
summary: Déclarer des tableaux, écrire des fonctions avec leurs prototypes, organiser un programme autour d'un menu avec switch et do-while, et réaliser une application complète de gestion de tableau.
level: intermediaire
---
## Les tableaux en C

```c
int notes[10];                  /* 10 entiers, indices 0 à 9 */
float prix[5] = {1.5, 2, 3.2, 4, 10};
int grille[8][8];               /* matrice 8 lignes, 8 colonnes */
```

- La taille est fixée à la déclaration.
- Les indices vont de 0 à taille − 1.
- Le C ne vérifie pas les indices : écrire dans `notes[10]` déborde du tableau et corrompt la mémoire sans message d'erreur.

> **Astuce** : on déclare la taille maximale avec une constante, et on garde dans une variable le nombre d'éléments réellement utilisés.

```c
#define MAX 100
float tab[MAX];
int nbElements = 0;
```

## Fonctions et prototypes

Une fonction doit être connue avant d'être appelée. On écrit donc son **prototype** (sa signature) en haut du fichier, et son code plus bas.

```c
#include <stdio.h>

int somme(int a, int b);         /* prototype */

int main() {
    printf("%d", somme(2, 3));
    return 0;
}

int somme(int a, int b) {        /* définition */
    return a + b;
}
```

## Passer un tableau à une fonction

Un tableau est toujours passé **par adresse** : la fonction travaille directement sur le tableau de l'appelant. On passe aussi sa taille.

```c
float moyenne(float t[], int n) {
    float s = 0;
    int i;
    for (i = 0; i < n; i++) {
        s = s + t[i];
    }
    return s / n;
}
```

## Le menu

Un programme interactif s'organise autour d'un menu affiché tant que l'utilisateur ne choisit pas de quitter : une boucle `do … while` qui contient un `switch`.

```c
void menu() {
    int choix;
    do {
        printf("\n----- MENU -----");
        printf("\n1 - Remplir le tableau");
        printf("\n2 - Afficher le tableau");
        printf("\n0 - Quitter");
        printf("\nVotre choix : ");
        scanf("%d", &choix);
        switch (choix) {
            case 1: remplir(); break;
            case 2: afficher(); break;
            case 0: printf("Au revoir\n"); break;
            default: printf("Choix inconnu\n"); break;
        }
    } while (choix != 0);
}
```

## Application corrigée : gestion d'un tableau de réels

Le tableau est ici en variable globale pour rester proche de la version vue en cours. Chaque fonctionnalité est une fonction.

```c
#include <stdio.h>
#define MAX 100

float tab[MAX];
int nbElements = 0;

void remplirTab(void);
void afficherTab(void);
void minMaxTab(void);
float moyenneTab(void);
int compterOccurrences(float valeur);
void rotationTab(int nbRotations, int sens);
void menu(void);

int main() {
    menu();
    return 0;
}

void remplirTab(void) {
    int i;
    do {
        printf("Nombre d'éléments (1 à %d) : ", MAX);
        scanf("%d", &nbElements);
    } while (nbElements < 1 || nbElements > MAX);
    for (i = 0; i < nbElements; i++) {
        printf("Élément %d : ", i + 1);
        scanf("%f", &tab[i]);
    }
}

void afficherTab(void) {
    int i;
    for (i = 0; i < nbElements; i++) {
        printf("tab[%d] = %.2f\n", i, tab[i]);
    }
}

void minMaxTab(void) {
    int i;
    float min = tab[0], max = tab[0];
    for (i = 1; i < nbElements; i++) {
        if (tab[i] < min) min = tab[i];
        if (tab[i] > max) max = tab[i];
    }
    printf("Min : %.2f   Max : %.2f\n", min, max);
}

float moyenneTab(void) {
    int i;
    float s = 0;
    for (i = 0; i < nbElements; i++) s += tab[i];
    return s / nbElements;
}

int compterOccurrences(float valeur) {
    int i, occ = 0;
    for (i = 0; i < nbElements; i++) {
        if (tab[i] == valeur) occ++;
    }
    return occ;
}

void rotationTab(int nbRotations, int sens) {   /* sens : 1 = gauche, 2 = droite */
    int nb, i;
    float temp;
    for (nb = 1; nb <= nbRotations; nb++) {
        if (sens == 1) {
            temp = tab[0];
            for (i = 0; i < nbElements - 1; i++) tab[i] = tab[i + 1];
            tab[nbElements - 1] = temp;
        } else {
            temp = tab[nbElements - 1];
            for (i = nbElements - 1; i >= 1; i--) tab[i] = tab[i - 1];
            tab[0] = temp;
        }
    }
    afficherTab();
}

void menu(void) {
    int choix;
    do {
        printf("\n1 Remplir  2 Afficher  3 Min/Max  4 Moyenne");
        printf("\n5 Rechercher  6 Rotation  0 Quitter\nChoix : ");
        scanf("%d", &choix);
        if (choix >= 2 && choix <= 6 && nbElements == 0) {
            printf("Remplis d'abord le tableau.\n");
            continue;
        }
        switch (choix) {
            case 1: remplirTab(); break;
            case 2: afficherTab(); break;
            case 3: minMaxTab(); break;
            case 4: printf("Moyenne : %.2f\n", moyenneTab()); break;
            case 5: {
                float v;
                printf("Valeur : ");
                scanf("%f", &v);
                printf("%d occurrence(s)\n", compterOccurrences(v));
            } break;
            case 6: {
                int n, sens;
                printf("Nombre de rotations et sens (1 = G, 2 = D) : ");
                scanf("%d %d", &n, &sens);
                rotationTab(n, sens);
            } break;
        }
    } while (choix != 0);
}
```

> **Piège** : un réel s'affiche avec `%f`. Afficher un `float` avec `%d` donne une valeur absurde, sans erreur de compilation.

> **À retenir** : `continue` passe directement au tour de boucle suivant. Ici, il évite de calculer une moyenne sur un tableau vide (division par zéro).

## Exercices

1. Ajoute au menu un tri du tableau (tri à bulle) et une recherche dichotomique sur le tableau trié.
2. Réécris l'application sans variable globale : `main` déclare le tableau et le passe aux fonctions avec sa taille.
3. Écris une fonction qui reçoit une matrice 3 × 3 et renvoie la somme de sa diagonale.

## QCM

```qcm
? À quoi sert le prototype d'une fonction en C ?
+ À déclarer la fonction avant son appel pour que le compilateur la connaisse
- À exécuter la fonction plus vite
- À remplacer le code de la fonction
- À rendre la fonction globale
> Le compilateur lit le fichier de haut en bas : il doit connaître la signature avant l'appel.

? Comment un tableau est-il passé à une fonction en C ?
- Par copie de tous ses éléments
+ Par adresse : la fonction modifie le tableau de l'appelant
- Il ne peut pas être passé
- Par valeur, sans pouvoir le modifier
> Le nom du tableau est l'adresse de sa première case.

? Que se passe-t-il si on écrit dans tab[10] pour un tableau int tab[10] ?
- Une erreur de compilation
- Le tableau s'agrandit
+ On écrit en dehors du tableau, sans message d'erreur
- Rien du tout
> Le C ne contrôle pas les indices : c'est un débordement de mémoire.

? Quelle structure utilise-t-on pour afficher un menu jusqu'au choix « Quitter » ?
- Un for de 1 à 10
+ Un do … while contenant un switch
- Un seul if
- Un tableau de chaînes
> Le menu s'affiche au moins une fois, puis tant que choix != 0.

? Quel est le type d'une fonction qui ne renvoie rien ?
- int
- null
+ void
- empty
> void signifie « aucune valeur ».

? Que fait l'instruction continue dans une boucle ?
- Elle sort de la boucle
+ Elle passe directement au tour suivant
- Elle relance le programme
- Elle ne fait rien
> Les instructions restantes du tour sont sautées.
```
