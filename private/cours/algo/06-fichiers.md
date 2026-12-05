---
title: Chapitre 6 : les fichiers
summary: Fichiers texte et binaires, accès séquentiel et direct, ouverture, lecture, écriture, test de fin de fichier et fermeture, en algorithme puis en C et en PHP.
level: intermediaire
---
## Définition

Les variables et les tableaux sont en mémoire centrale : ils disparaissent à la fin du programme. Un **fichier** stocke des données de façon **permanente** sur un support externe (disque dur, clé USB, cloud).

### Deux types de fichiers

| Type | Comment les données sont stockées | Exemples |
|---|---|---|
| Texte | Sous forme de caractères. Le nombre 12.5 est écrit avec les caractères '1', '2', '.', '5'. | .txt, .csv, .c, .php |
| Binaire | Comme en mémoire. Le réel 12.5 occupe 4 octets. | exécutables, images, sons |

Un fichier texte s'ouvre et se modifie avec un éditeur de texte, pas un fichier binaire.

### Deux types d'accès

- **séquentiel** : on lit les données dans l'ordre, les unes après les autres ;
- **direct** : on se déplace directement à une position du fichier.

## Déclaration

```text
f : fichier
```

```c
FILE *f;   /* un pointeur de fichier */
```

## Les opérations

| Opération | Algorithme | C et PHP |
|---|---|---|
| Ouvrir | `f ← ouvrir (nomFichier, mode)` | `f = fopen(nomFichier, mode);` |
| Lire | `lire (f, variable)` | `fgetc`, `fgets`, `fscanf`, `fread` |
| Écrire | `écrire (f, variable)` | `fputc`, `fputs`, `fprintf`, `fwrite` |
| Fin de fichier ? | `fin_fichier (f)` | `feof(f)` (end of file) |
| Fermer | `fermer (f)` | `fclose(f);` |

Les modes d'ouverture :

| Algorithme | C et PHP | Effet |
|---|---|---|
| lecture | `"r"` (read) | Lit un fichier qui doit exister. |
| écriture | `"w"` (write) | Crée le fichier, ou l'**écrase** s'il existe. |
| ajout | `"a"` (append) | Écrit à la fin du fichier sans effacer son contenu. |

> **Attention** : tout fichier ouvert doit être fermé après usage. Et une ouverture peut échouer (fichier absent, droits insuffisants) : on teste toujours le résultat de `fopen`.

## Exercice corrigé : afficher un fichier et compter ses caractères

```text
Algo : lire_fichier
Déclarations
    f : fichier
    car : caractère
    nomFichier : chaîne
    nb : entier
Début
    Afficher ("Nom du fichier : ")
    Saisir (nomFichier)
    f ← ouvrir (nomFichier, lecture)
    nb ← 0
    Tant que fin_fichier(f) = faux Faire
        lire (f, car)
        Afficher (car)
        nb ← nb + 1
    FinTantque
    fermer (f)
    Afficher ("Nombre de caractères : ", nb)
Fin lire_fichier
```

En C, on lit caractère par caractère avec `fgetc`, qui renvoie la constante `EOF` à la fin du fichier :

```c
#include <stdio.h>

int main() {
    FILE *f;
    int car;              /* int et non char, pour pouvoir recevoir EOF */
    char nomFichier[50];
    int nb = 0;

    printf("Nom du fichier : ");
    scanf("%49s", nomFichier);
    f = fopen(nomFichier, "r");
    if (f == NULL) {
        printf("Impossible d'ouvrir %s\n", nomFichier);
        return 1;
    }
    while ((car = fgetc(f)) != EOF) {
        putchar(car);
        nb++;
    }
    fclose(f);
    printf("\nNombre de caractères : %d\n", nb);
    return 0;
}
```

> **Piège** : la boucle `while (!feof(f)) { car = fgetc(f); … }` compte un caractère de trop. `feof` ne devient vrai qu'**après** une lecture qui a échoué : le dernier tour lit `EOF` et l'affiche comme un caractère. On teste donc directement la valeur renvoyée par `fgetc`.

## Le même exercice en PHP

```php
<?php
$f = fopen("notes.txt", "r");
if ($f === false) {
    exit("Impossible d'ouvrir le fichier.");
}
$nb = 0;
while (($car = fgetc($f)) !== false) {
    echo htmlspecialchars($car);
    $nb++;
}
fclose($f);
echo "<br>Nombre de caractères : $nb";
```

## Écrire dans un fichier

```c
FILE *f = fopen("journal.txt", "a");   /* ajout à la fin */
if (f != NULL) {
    fprintf(f, "Connexion de %s\n", nom);
    fclose(f);
}
```

## Exercices

1. Simule un copier-coller : ouvre un premier fichier en lecture, un second en écriture, et recopie le premier caractère par caractère dans le second.
2. Lis un fichier contenant un programme C et affiche le nombre d'accolades ouvrantes et fermantes. Affiche un message si elles ne sont pas en nombre égal.
3. Enregistre dans un fichier les dix entiers d'un tableau (un par ligne), puis écris le programme qui les relit et affiche leur moyenne.

## QCM

```qcm
? Quel est l'intérêt principal d'un fichier par rapport à un tableau ?
- Il est plus rapide
+ Les données sont conservées après la fin du programme
- Il peut contenir des types différents
- Il n'a pas besoin d'être déclaré
> Le tableau est en mémoire centrale, le fichier est sur un support permanent.

? Quel mode d'ouverture efface le contenu d'un fichier existant ?
- "r"
+ "w"
- "a"
- Aucun
> Le mode écriture crée un nouveau fichier vide, même s'il existait.

? Quel mode utiliser pour ajouter des lignes à la fin d'un journal sans l'effacer ?
- "r"
- "w"
+ "a"
- "x"
> a pour append : l'écriture se fait à la fin.

? Que renvoie fopen en C si l'ouverture échoue ?
- 0 caractère
- EOF
+ NULL
- -1
> Il faut tester f == NULL avant d'utiliser le fichier.

? Comment le nombre 12.5 est-il stocké dans un fichier texte ?
+ Sous forme des caractères '1', '2', '.', '5'
- Sur 4 octets comme en mémoire
- Sous forme binaire 1100
- Il ne peut pas l'être
> Dans un fichier texte, tout est écrit sous forme de caractères.

? Pourquoi la variable qui reçoit fgetc doit-elle être de type int ?
- Parce que fgetc lit des nombres
+ Pour pouvoir recevoir la valeur EOF, qui n'est pas un caractère
- Pour aller plus vite
- Ce n'est pas nécessaire
> EOF vaut en général −1 : un char ne permet pas toujours de le distinguer d'un vrai caractère.

? Que faut-il faire après avoir fini d'utiliser un fichier ?
- Le supprimer
- Le relire
+ Le fermer avec fclose
- Rien
> La fermeture enregistre les dernières écritures et libère la ressource.
```
