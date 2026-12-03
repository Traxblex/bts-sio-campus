---
title: Structures de données : piles, files, listes et dictionnaires
summary: Comprendre et implémenter les structures de données classiques (pile, file, liste chaînée, dictionnaire, arbre) et savoir laquelle choisir.
level: intermediaire
---
## Pourquoi des structures de données ?

Une structure de données est une façon d'**organiser** des données en mémoire pour les manipuler efficacement. Choisir la bonne structure peut rendre un programme des milliers de fois plus rapide.

## La pile (LIFO)

**L**ast **I**n, **F**irst **O**ut : le dernier élément ajouté est le premier retiré, comme une pile d'assiettes.

Opérations : `empiler` (push), `depiler` (pop), `sommet` (peek), `estVide`.

Utilisations : bouton « Annuler » (Ctrl+Z), historique du navigateur, pile d'appels des fonctions, vérification des parenthèses.

```php
$pile = [];
array_push($pile, 'a');      // ['a']
array_push($pile, 'b');      // ['a', 'b']
echo array_pop($pile);       // b
echo end($pile);             // a (sommet sans retirer)
```

Algorithme : vérifier qu'une expression est bien parenthésée.

```text
FONCTION bienParenthesee(expr : chaîne) : booléen
    pile ← pile vide
    POUR CHAQUE caractère c DE expr FAIRE
        SI c = '(' ALORS empiler(pile, c)
        SINON SI c = ')' ALORS
            SI estVide(pile) ALORS RETOURNER FAUX
            depiler(pile)
        FIN SI
    FIN POUR
    RETOURNER estVide(pile)
FIN
```

## La file (FIFO)

**F**irst **I**n, **F**irst **O**ut : le premier arrivé est le premier servi, comme une file d'attente.

Opérations : `enfiler`, `defiler`, `tete`, `estVide`.

Utilisations : file d'impression, traitement des requêtes d'un serveur, messages (RabbitMQ), parcours en largeur d'un graphe.

```java
import java.util.*;

Queue<String> file = new LinkedList<>();
file.add("doc1.pdf");
file.add("doc2.pdf");
System.out.println(file.poll());   // doc1.pdf (retiré)
System.out.println(file.peek());   // doc2.pdf (consulté)

Deque<Integer> pile = new ArrayDeque<>();
pile.push(1); pile.push(2);
System.out.println(pile.pop());    // 2
```

## Tableau ou liste chaînée ?

Une **liste chaînée** est une suite de **maillons** ; chaque maillon contient une valeur et l'adresse (référence) du suivant.

```java
class Maillon {
    int valeur;
    Maillon suivant;
    Maillon(int v) { valeur = v; }
}

Maillon tete = new Maillon(3);
tete.suivant = new Maillon(7);
tete.suivant.suivant = new Maillon(9);   // 3 → 7 → 9 → null

for (Maillon m = tete; m != null; m = m.suivant) {
    System.out.print(m.valeur + " ");
}
```

| Opération | Tableau | Liste chaînée |
|---|---|---|
| Accès au i-ème élément | O(1) | O(n) |
| Insertion en tête | O(n) (décalage) | O(1) |
| Insertion à la fin | O(1) en moyenne | O(n), ou O(1) avec un pointeur de fin |
| Recherche d'une valeur | O(n) | O(n) |

## Le dictionnaire (table de hachage)

Un **dictionnaire** associe des **clés** à des **valeurs**. Grâce à une fonction de **hachage**, la recherche par clé se fait en **O(1)** en moyenne.

```php
$stock = ['clavier' => 15, 'souris' => 3];
$stock['ecran'] = 8;
if (isset($stock['souris'])) { echo $stock['souris']; }
```

```javascript
const stock = new Map();
stock.set("clavier", 15);
stock.get("clavier");     // 15
stock.has("souris");      // false
```

```java
Map<String, Integer> stock = new HashMap<>();
stock.put("clavier", 15);
stock.merge("clavier", 5, Integer::sum);   // 20
```

> **Exemple** : compter les mots d'un texte : une boucle sur les mots, et `compteur[mot] ← compteur[mot] + 1`. En O(n), alors qu'une recherche dans une liste ferait du O(n²).

## Les ensembles

Un **ensemble** (`Set`) stocke des éléments **sans doublon** avec un test d'appartenance rapide.

```javascript
const vus = new Set(["a", "b", "a"]);   // {"a", "b"}
const sansDoublons = [...new Set([3, 1, 3, 2])];   // [3, 1, 2]
```

## Les arbres

Un **arbre** est une structure hiérarchique : une **racine**, des **nœuds**, des **feuilles**. Exemples : l'arborescence des fichiers, le DOM HTML, l'annuaire LDAP / Active Directory.

Un **arbre binaire de recherche** (ABR) range à gauche les valeurs plus petites et à droite les plus grandes : la recherche est en O(log n) s'il est équilibré. Les **index** des bases de données sont des arbres B, une généralisation de ce principe.

```text
        8
      /   \
     3     10
    / \      \
   1   6      14
```

Parcours **infixe** (gauche, racine, droite) : 1, 3, 6, 8, 10, 14 → les valeurs sortent **triées**.

## Quelle structure choisir ?

| Besoin | Structure |
|---|---|
| Annuler la dernière action | pile |
| Traiter dans l'ordre d'arrivée | file |
| Accès rapide par position | tableau |
| Accès rapide par clé | dictionnaire |
| Éliminer les doublons | ensemble |
| Données hiérarchiques / triées | arbre |

## Exercices

1. Utilise une pile pour inverser une chaîne de caractères.
2. Simule une file d'attente de 5 clients servis un par un, avec un affichage à chaque étape.
3. À partir d'une liste de ventes `(produit, quantité)`, calcule le total vendu par produit avec un dictionnaire.
4. Insère 50, 30, 70, 20, 40, 60, 80 dans un ABR vide et dessine l'arbre obtenu.

## QCM

```qcm
? Quelle structure suit le principe « dernier entré, premier sorti » (LIFO) ?
+ La pile
- La file
- Le dictionnaire
- L'arbre
> Comme une pile d'assiettes : utilisée pour le Ctrl+Z ou la pile d'appels.

? Quelle structure utiliser pour une file d'impression ?
- Une pile
+ Une file (FIFO)
- Un ensemble
- Un arbre binaire
> Les documents sont imprimés dans l'ordre d'arrivée.

? Quelle est la complexité moyenne d'une recherche par clé dans un dictionnaire (table de hachage) ?
+ O(1)
- O(n)
- O(n²)
- O(log n) obligatoirement
> La fonction de hachage calcule directement l'emplacement de la clé.

? Dans un arbre binaire de recherche, quel parcours donne les valeurs triées ?
- Préfixe
+ Infixe (gauche, racine, droite)
- Suffixe
- En largeur
> Les valeurs plus petites sont à gauche, les plus grandes à droite.

? Quelle structure élimine automatiquement les doublons ?
- La liste
- La pile
+ L'ensemble (Set)
- Le tableau
> `[...new Set([3, 1, 3])]` donne [3, 1].
```
