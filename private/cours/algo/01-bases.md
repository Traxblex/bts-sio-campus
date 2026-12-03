---
title: Les bases de l'algorithmique
summary: Variables, affectation, entrées/sorties, conditions et boucles en pseudo-code, avec la méthode pour construire et tester un algorithme.
level: debutant
---
## Qu'est-ce qu'un algorithme ?

Un algorithme est une **suite finie d'instructions non ambiguës** permettant de résoudre un problème. C'est une recette indépendante du langage : on l'écrit en **pseudo-code**, puis on le traduit en PHP, Java, Python…

Structure classique :

```text
ALGORITHME NomDeLAlgo
VARIABLES
    a, b : entier
    resultat : réel
DÉBUT
    // instructions
FIN
```

## Variables et affectation

Une variable est une case mémoire nommée et typée. L'**affectation** se note `←`.

```text
x ← 5
y ← x + 2      // y vaut 7
x ← x * 2      // x vaut 10 (on lit à droite, on écrit à gauche)
```

> **Exemple** : échanger deux variables nécessite une variable temporaire.

```text
tmp ← a
a ← b
b ← tmp
```

## Entrées / sorties

```text
ÉCRIRE "Entrez votre âge :"
LIRE age
ÉCRIRE "Vous avez ", age, " ans"
```

## Conditions

```text
SI moyenne >= 10 ALORS
    ÉCRIRE "Admis"
SINON SI moyenne >= 8 ALORS
    ÉCRIRE "Oral de rattrapage"
SINON
    ÉCRIRE "Ajourné"
FIN SI
```

Opérateurs logiques : `ET`, `OU`, `NON`.

| A | B | A ET B | A OU B |
|---|---|---|---|
| V | V | V | V |
| V | F | F | V |
| F | V | F | V |
| F | F | F | F |

## Boucles

**POUR** : quand on connaît le nombre de tours.

```text
somme ← 0
POUR i DE 1 À 10 FAIRE
    somme ← somme + i
FIN POUR
ÉCRIRE somme     // 55
```

**TANT QUE** : quand on ne connaît pas le nombre de tours à l'avance.

```text
LIRE note
TANT QUE note < 0 OU note > 20 FAIRE
    ÉCRIRE "Note invalide, recommencez"
    LIRE note
FIN TANT QUE
```

> **Piège** : dans une boucle TANT QUE, vérifie que la condition finira par devenir fausse, sinon c'est une **boucle infinie**.

## Tableaux

```text
VARIABLES
    notes : tableau[1..5] de réels
    max : réel
DÉBUT
    max ← notes[1]
    POUR i DE 2 À 5 FAIRE
        SI notes[i] > max ALORS
            max ← notes[i]
        FIN SI
    FIN POUR
    ÉCRIRE "Meilleure note : ", max
FIN
```

## Fonctions et procédures

- Une **fonction** renvoie une valeur : `FONCTION carre(n : entier) : entier`.
- Une **procédure** effectue une action sans renvoyer de valeur : `PROCÉDURE afficherMenu()`.

```text
FONCTION estBissextile(annee : entier) : booléen
DÉBUT
    RETOURNER (annee MOD 4 = 0 ET annee MOD 100 <> 0) OU (annee MOD 400 = 0)
FIN
```

## Méthode : tracer un algorithme

Pour vérifier un algorithme, on fait un **tableau de trace** : une colonne par variable, une ligne par étape.

| Étape | i | somme |
|---|---|---|
| init | – | 0 |
| 1 | 1 | 1 |
| 2 | 2 | 3 |
| 3 | 3 | 6 |

## Exercices

1. Écris un algorithme qui lit un nombre et affiche s'il est pair ou impair.
2. Écris un algorithme qui affiche la table de multiplication d'un nombre saisi.
3. Écris une fonction `factorielle(n)` (rappel : 5! = 5 × 4 × 3 × 2 × 1 = 120).
4. Écris un algorithme qui compte le nombre de voyelles dans un mot.

## QCM

```qcm
? Que vaut x après : x ← 5 ; x ← x × 2 ; x ← x + 1 ?
- 5
- 10
+ 11
- 12
> On lit à droite, on écrit à gauche : 5, puis 10, puis 11.

? Quelle boucle utiliser quand on ne connaît pas à l'avance le nombre de répétitions ?
- POUR
+ TANT QUE
- SI
- SELON
> La boucle POUR convient quand le nombre de tours est connu.

? Que vaut 17 MOD 5 ?
- 3
+ 2
- 3,4
- 5
> 17 = 5 × 3 + 2 : le reste est 2.

? Combien faut-il de variables (au minimum) pour échanger les valeurs de a et b uniquement avec des affectations ?
- 2
+ 3 (avec une variable temporaire)
- 4
- 1
> tmp ← a ; a ← b ; b ← tmp.

? Quelle est la différence entre une fonction et une procédure ?
+ Une fonction renvoie une valeur, une procédure non
- Une procédure est plus rapide
- Une fonction ne peut pas avoir de paramètres
- Il n'y a aucune différence
> On utilise une fonction dans une expression (`y ← carre(3)`), une procédure comme une instruction.
```
