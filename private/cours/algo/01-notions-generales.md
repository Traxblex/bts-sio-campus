---
title: Chapitre 1 : notions générales
summary: Les phases d'élaboration d'un programme, les méthodes d'analyse ascendante et descendante, le modèle conceptuel d'analyse, la syntaxe d'un algorithme, les variables, les entrées-sorties et les opérateurs.
level: debutant
---
## Les phases d'élaboration d'un programme

Avant d'être mis en production, un programme passe par quatre phases.

| Phase | Ce qu'on fait | Ce qu'on obtient |
|---|---|---|
| Analyse | On étudie le cahier des charges et l'expression des besoins du client. | Un modèle conceptuel d'analyse (MCA) |
| Spécification | On décrit précisément la solution avec des données et des actions. | Un algorithme |
| Traduction | On écrit l'algorithme dans un langage (C, PHP, Java…). | Un programme |
| Exécution | On lance le programme et on corrige les erreurs. | Des résultats |

L'algorithme est écrit dans un langage indépendant de tout langage de programmation. Deux développeurs qui ne connaissent pas le même langage peuvent donc travailler à partir du même algorithme.

## Les méthodes d'analyse

### La méthode descendante

On découpe le problème posé en sous-problèmes. Si un sous-problème n'a pas de solution connue, on le découpe à nouveau, et ainsi de suite jusqu'à arriver à des actions élémentaires.

On obtient un arbre : les **nœuds** sont les étapes (modules, procédures) et les **feuilles** sont les actions (instructions). On va du général vers le particulier. C'est la méthode la plus utilisée.

```text
                 Problème posé
          ┌───────────┼───────────┐
         SP1         SP2         SP3        <- nœuds
          │        ┌──┴──┐        │
        action   SP21  SP22     action      <- feuilles
```

### La méthode ascendante

On part d'une boîte à outils d'algorithmes élémentaires déjà connus et maîtrisés, et on les assemble pour résoudre un problème plus complexe. Elle demande de l'expérience : il faut connaître beaucoup d'algorithmes pour bien les combiner.

## Le modèle conceptuel d'analyse (MCA)

Le MCA décrit la solution sous forme d'étapes, comme une recette. Pour un problème de calcul, on retrouve presque toujours trois branches : **saisie**, **opérations**, **affichage**.

> **Exemple** : MCA du calcul de la moyenne de trois notes.

```text
                    Calcul de la moyenne
          ┌─────────────────┼─────────────────┐
   Saisie des notes     Opérations       Afficher le résultat
     │    │    │       S = N1 + N2 + N3          M
    N1   N2   N3       M = S / 3
```

> **Exemple** : MCA du calcul du périmètre et de la surface d'un rectangle.

```text
             Périmètre et surface d'un rectangle
          ┌─────────────────┼─────────────────┐
       Saisie            Opérations         Résultats
       │     │       P = 2 × (L + l)        P     S
       L     l       S = L × l
```

## La syntaxe d'un algorithme

Un algorithme a un nom, une partie **déclarations** (les objets utilisés) et un **corps** (les actions).

```text
Algo : nom_algo
Déclarations
    { déclaration des constantes et des variables }
Début
    { liste des actions }
Fin nom_algo
```

Les **commentaires** s'écrivent entre accolades : `{ ceci est un commentaire }`. Ils expliquent le rôle des variables et des étapes.

## Les objets de données

Chaque objet (variable ou constante) est défini par :

- **son nom** : une suite de lettres, de chiffres et du caractère `_`, qui commence par une lettre. Il doit être parlant : `prix`, `age`, `nbEtudiants` ;
- **son utilisation** : entrée (donnée saisie), sortie (résultat) ou interne (calcul intermédiaire) ;
- **son type** : les valeurs qu'il peut prendre ;
- **sa nature** : une **constante** garde la même valeur du début à la fin, une **variable** peut changer de valeur.

| Type | Valeurs | Exemple de déclaration |
|---|---|---|
| entier | nombres entiers positifs ou négatifs | `compteur : entier` |
| réel | nombres à virgule | `prix : réel` |
| caractère | une lettre, un chiffre ou un symbole | `lettre : caractère` |
| chaîne | une suite de caractères | `ville : chaîne` |
| booléen | vrai ou faux | `trouve : booléen` |

Déclaration d'une constante : `Constantes TVA = 0.2`.

## Les actions

| Action | Syntaxe | Rôle |
|---|---|---|
| Saisie | `Saisir (prix)` ou `Lire (prix)` | Range dans la variable la valeur tapée par l'utilisateur. |
| Affichage | `Afficher ("Le prix est : ", prix)` | Affiche un texte et/ou le contenu de variables. |
| Affectation | `prixTTC ← prixHT × (1 + TVA)` | Range la valeur de droite dans la variable de gauche. |

> **Attention** : la flèche ← est une **affectation**, le signe = est un **test d'égalité**. `a ← 5` range 5 dans a, alors que `a = 5` vaut vrai ou faux. En C et en PHP, l'affectation s'écrit `=` et le test d'égalité `==`.

## Les opérateurs

| Arithmétiques | Logiques | De test |
|---|---|---|
| `+` addition | `NON` négation | `=` égal |
| `-` soustraction | `ET` et logique | `≠` différent |
| `×` multiplication | `OU` ou inclusif | `<` et `>` |
| `/` division | `OUX` ou exclusif | `≤` et `≥` |
| `%` ou `MOD` reste de la division entière | | |

Tables de vérité des opérateurs logiques (0 = faux, 1 = vrai) :

| X | Y | X ET Y | X OU Y | X OUX Y |
|---|---|---|---|---|
| 0 | 0 | 0 | 0 | 0 |
| 0 | 1 | 0 | 1 | 1 |
| 1 | 0 | 0 | 1 | 1 |
| 1 | 1 | 1 | 1 | 0 |

**Ordre de priorité**, du plus fort au plus faible : les parenthèses, puis `NON` et le signe moins, puis `×`, `/`, `%` et `ET`, puis `+`, `-` et `OU`. Dans le doute, on met des parenthèses.

## Exercices corrigés

### Surface et périmètre d'un rectangle

```text
Algo : rectangle
Déclarations
    lg, lr, s, p : réel
Début
    Afficher ("Donner la longueur : ")
    Saisir (lg)
    Afficher ("Donner la largeur : ")
    Saisir (lr)
    s ← lg × lr
    p ← 2 × (lg + lr)
    Afficher ("La surface est : ", s)
    Afficher ("Le périmètre est : ", p)
Fin rectangle
```

### Convertir un temps en secondes

```text
Algo : temps
Déclarations
    h, m, s, total : entier
Début
    Afficher ("Heures, minutes et secondes : ")
    Saisir (h, m, s)
    total ← h × 3600 + m × 60 + s
    Afficher ("Total en secondes : ", total)
Fin temps
```

### Prix TTC d'un produit

```text
Algo : prix_ttc
Déclarations
    prixHT, taux, montantTVA, prixTTC : réel
    quantite : entier
Début
    Afficher ("Prix HT, quantité et taux de TVA (en %) : ")
    Saisir (prixHT, quantite, taux)
    montantTVA ← prixHT × quantite × taux / 100
    prixTTC ← prixHT × quantite + montantTVA
    Afficher ("TVA : ", montantTVA, "   Prix TTC : ", prixTTC)
Fin prix_ttc
```

## Exercices

1. Élabore le MCA puis l'algorithme qui calcule le salaire mensuel d'un employé : nombre de jours travaillés, nombre d'heures par jour, tarif horaire, plus un pourcentage du bénéfice mensuel de l'entreprise.
2. Écris l'algorithme qui saisit deux durées (heures, minutes, secondes) et affiche leur somme au même format. Exemple : 2:30:50 + 3:40:25 = 6:11:15. Utilise la division entière et le modulo.
3. Élabore le MCA qui calcule dans combien d'années l'âge d'un père sera le double de celui de son fils.

## QCM

```qcm
? Dans quelle phase produit-on l'algorithme ?
- L'analyse
+ La spécification
- La traduction
- L'exécution
> L'analyse produit le MCA, la spécification produit l'algorithme, la traduction produit le programme.

? Que fait la méthode descendante ?
+ Elle découpe le problème en sous-problèmes jusqu'à obtenir des actions élémentaires
- Elle assemble des algorithmes déjà connus pour résoudre un problème plus grand
- Elle exécute le programme ligne par ligne
- Elle traduit l'algorithme en langage C
> On va du général vers le particulier, ce qui donne un arbre.

? Quelle est la différence entre une constante et une variable ?
- Une constante est toujours un entier
+ Une constante garde la même valeur pendant tout l'algorithme
- Une variable ne peut pas être affichée
- Il n'y en a aucune
> La valeur d'une variable peut changer, pas celle d'une constante.

? Que signifie l'instruction x ← x + 1 ?
- On teste si x est égal à x + 1
+ On ajoute 1 à la valeur de x
- On affiche x + 1
- Elle est fausse car x ne peut pas être égal à x + 1
> C'est une affectation : on calcule x + 1 puis on range le résultat dans x.

? Que vaut 17 % 5 ?
- 3,4
- 3
+ 2
- 5
> 17 = 3 × 5 + 2, le reste de la division entière est 2.

? Que vaut 1 OUX 1 ?
+ 0
- 1
- 2
- vrai
> Le OU exclusif vaut 1 seulement si une seule des deux valeurs vaut 1.

? Quel nom de variable est incorrect ?
- prix_ht
- nbEtudiants
+ 2emeNote
- an2001
> Un nom de variable doit commencer par une lettre.
```
