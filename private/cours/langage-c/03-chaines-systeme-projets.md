---
title: Chaînes de caractères, commandes système et projets en C
summary: Manipuler des chaînes avec string.h, construire et lancer des commandes système pour un utilitaire d'administration réseau, puis les sujets de projets de jeux en C (serpent, bataille navale, échecs).
level: avance
---
## Les chaînes de caractères

En C, une chaîne est un **tableau de char** terminé par le caractère nul `'\0'`. Une chaîne déclarée `char nom[20]` peut contenir 19 caractères utiles.

```c
char ville[20] = "Paris";   /* 'P','a','r','i','s','\0' */
```

On ne peut pas copier ou comparer des chaînes avec `=` ou `==`. On utilise les fonctions de `<string.h>` :

| Fonction | Rôle | Exemple |
|---|---|---|
| `strlen(s)` | Longueur, sans le `'\0'` | `strlen("Paris")` vaut 5 |
| `strcpy(dest, src)` | Copie src dans dest | `strcpy(cmde, "ping ");` |
| `strcat(dest, src)` | Ajoute src à la fin de dest | `strcat(cmde, ip);` |
| `strcmp(a, b)` | Compare : 0 si égales | `if (strcmp(action, "add") == 0)` |

> **Attention** : `strcpy` et `strcat` ne vérifient pas la taille du tableau de destination. Si la chaîne obtenue est trop longue, elle déborde. On prévoit des tableaux assez grands, ou on utilise `snprintf`, qui limite la taille.

```c
char cmde[200];
snprintf(cmde, sizeof cmde, "ping -n %d %s", nbPaquets, ip);
```

## Lancer une commande système

La fonction `system()` de `<stdlib.h>` exécute une commande comme si on la tapait dans le terminal. Elle permet d'écrire de petits outils d'administration.

## Exercice corrigé : un utilitaire d'administration Windows

Le programme propose un menu, demande les informations nécessaires, construit la commande puis l'exécute. Les commandes sont celles de Windows (`ping -n`, `shutdown`, `net user`, `net localgroup`) et la plupart demandent des droits d'administrateur.

```c
#include <stdio.h>
#include <string.h>
#include <stdlib.h>

void lancerPing(void) {
    char ip[16], cmde[100];
    int nb;
    printf("Adresse IP de la machine cible : ");
    scanf("%15s", ip);
    printf("Nombre de paquets : ");
    scanf("%d", &nb);
    snprintf(cmde, sizeof cmde, "ping -n %d %s", nb, ip);
    system(cmde);
}

void arretMachine(void) {
    char ip[16], cmde[150];
    int delai;
    printf("Adresse IP de la machine à arrêter : ");
    scanf("%15s", ip);
    printf("Délai en secondes : ");
    scanf("%d", &delai);
    snprintf(cmde, sizeof cmde, "shutdown /s /m \\\\%s /t %d", ip, delai);
    system(cmde);
}

void gererUtilisateur(void) {
    char nom[30], action[4], cmde[100];
    printf("Nom de l'utilisateur : ");
    scanf("%29s", nom);
    printf("Action (add ou del) : ");
    scanf("%3s", action);
    if (strcmp(action, "add") == 0) {
        /* l'étoile fait demander le mot de passe par Windows */
        snprintf(cmde, sizeof cmde, "net user %s * /add", nom);
    } else if (strcmp(action, "del") == 0) {
        snprintf(cmde, sizeof cmde, "net user %s /del", nom);
    } else {
        printf("Action inconnue\n");
        return;
    }
    system(cmde);
}

void ajouterAuGroupe(void) {
    char user[30], groupe[30], cmde[100];
    printf("Utilisateur puis groupe : ");
    scanf("%29s %29s", user, groupe);
    snprintf(cmde, sizeof cmde, "net localgroup %s %s /add", groupe, user);
    system(cmde);
}

int main() {
    int choix;
    do {
        printf("\n--- MENU ADMIN ---\n1 Ping\n2 Arrêt d'une machine\n");
        printf("3 Créer ou supprimer un utilisateur\n4 Ajouter un utilisateur à un groupe\n0 Quitter\nChoix : ");
        scanf("%d", &choix);
        switch (choix) {
            case 1: lancerPing(); break;
            case 2: arretMachine(); break;
            case 3: gererUtilisateur(); break;
            case 4: ajouterAuGroupe(); break;
        }
    } while (choix != 0);
    return 0;
}
```

> **Attention** : ne jamais passer à `system()` un texte saisi sans le contrôler. Si l'utilisateur tape `8.8.8.8 & del *.*` comme adresse IP, la deuxième commande est exécutée aussi : c'est une **injection de commande**. Ici, `%15s` s'arrête au premier espace, ce qui limite le risque, mais une vraie application vérifie le format de l'adresse.

## Projets : jeux en C

Ces sujets se font en binôme ou en trinôme, sur environ 15 jours. Ils mobilisent tout le cours : tableaux à deux dimensions, fonctions, boucles de jeu et fichiers pour la sauvegarde.

### Jeu du serpent

- Des pommes apparaissent par trois. Quand le serpent les a toutes mangées, il s'allonge.
- La partie s'arrête si le serpent touche un mur ou sa propre queue.
- Deux vitesses de jeu, et un mode contre l'ordinateur.
- Sauvegarde de la partie dans un fichier et reprise.
- Affichage en console (conio.h sous Windows) ou avec la bibliothèque SDL.

### Bataille navale

- Grille de 8 × 8 stockée dans une matrice.
- Trois bateaux de 2, 3 et 4 cases. Un bateau touché coule.
- Partie à deux joueurs ou contre l'ordinateur.
- Sauvegarde de la partie dans un fichier et reprise.

### Échecs simplifiés

- Plateau de 8 × 8 avec quatre types de pièces : tour, reine, fou et cavalier.
- Contrôle des déplacements autorisés pour chaque pièce.
- Partie à deux joueurs ou contre l'ordinateur.
- Sauvegarde de la partie dans un fichier et reprise.

### Livrables

- Un rapport avec la partie conceptuelle, la gestion de projet (tableau Trello, diagramme de Gantt) et un bilan des compétences acquises.
- Le code versionné avec Git et publié sur GitHub.
- Une présentation PowerPoint, et l'ajout du projet au portfolio.

> **Méthode** : commence par la structure de données (la matrice de la grille et ce que contient chaque case), puis écris une fonction par action : afficher la grille, lire un coup, vérifier un coup, jouer un coup, tester la fin de partie, sauvegarder, charger.

## Exercices

1. Écris une fonction qui compte le nombre de voyelles d'une chaîne.
2. Écris une fonction qui inverse une chaîne sur place (« bonjour » devient « ruojnob »).
3. Ajoute à l'utilitaire un choix qui affiche la configuration réseau (`ipconfig /all`) et l'enregistre dans un fichier texte avec une redirection `>`.

## QCM

```qcm
? Par quel caractère se termine une chaîne en C ?
- '\n'
+ '\0'
- '.'
- EOF
> Le caractère nul marque la fin de la chaîne.

? Comment comparer deux chaînes a et b en C ?
- a == b
+ strcmp(a, b) == 0
- strcpy(a, b)
- a.equals(b)
> == compare les adresses des tableaux, pas leur contenu.

? Que fait strcat(cmde, ip) ?
- Elle copie ip à la place de cmde
+ Elle ajoute ip à la fin de cmde
- Elle compare cmde et ip
- Elle renvoie la longueur de ip
> cat comme concaténation.

? Combien de caractères utiles peut contenir char nom[20] ?
- 20
+ 19
- 21
- Autant qu'on veut
> Une case est réservée au caractère de fin '\0'.

? Quel est le risque d'appeler system() avec un texte saisi sans contrôle ?
- Le programme est plus lent
+ L'utilisateur peut faire exécuter d'autres commandes (injection de commande)
- La commande ne s'exécute pas
- Aucun risque
> Des caractères comme & ou ; permettent d'enchaîner une deuxième commande.

? Quelle structure de données convient pour la grille d'une bataille navale 8 × 8 ?
- Une chaîne de 64 caractères
+ Un tableau à deux dimensions int grille[8][8]
- Un fichier texte uniquement
- 64 variables séparées
> La matrice permet d'accéder à une case avec sa ligne et sa colonne.
```
