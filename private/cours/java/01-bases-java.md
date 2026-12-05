---
title: Les bases de Java et une première classe
summary: Structure d'un programme Java, types et chaînes, saisie avec Scanner, conditions et boucles, puis une première classe complète, le compte courant, pilotée par un menu.
level: debutant
---
## Un langage objet compilé

En Java, **tout est dans une classe**. Le code source (`.java`) est compilé en **bytecode** (`.class`), exécuté par la machine virtuelle Java (JVM). Le même bytecode tourne sous Windows, macOS et Linux.

```java
public class Bonjour {
    public static void main(String[] args) {
        System.out.println("Bonjour");
    }
}
```

- Le fichier s'appelle comme la classe publique : `Bonjour.java`.
- `main` est le point d'entrée du programme.
- `System.out.println` affiche et passe à la ligne ; `System.out.print` affiche sans passer à la ligne.

Dans Eclipse ou IntelliJ, on crée un projet avec un dossier `src` qui contient les sources, et le bouton Run compile et lance.

## Types et variables

| Type | Contenu | Exemple |
|---|---|---|
| `int` | entier | `int age = 19;` |
| `float` | réel simple précision | `float solde = 80.5f;` |
| `double` | réel double précision | `double taux = 0.2;` |
| `boolean` | `true` ou `false` | `boolean trouve = false;` |
| `char` | un caractère | `char lettre = 'A';` |
| `String` | une chaîne (c'est une classe) | `String nom = "Martin";` |

> **Piège** : on compare deux `String` avec `nom.equals("Martin")`, pas avec `==`. L'opérateur `==` compare les références (les adresses des objets), pas le texte.

## Saisir au clavier avec Scanner

```java
import java.util.Scanner;

public class Saisie {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        System.out.print("Ton nom : ");
        String nom = sc.next();          // un mot
        System.out.print("Ton âge : ");
        int age = sc.nextInt();
        System.out.print("Ta taille : ");
        float taille = sc.nextFloat();
        System.out.println(nom + " a " + age + " ans et mesure " + taille + " m");
    }
}
```

`next()` lit un mot, `nextLine()` lit une ligne entière, `nextInt()`, `nextFloat()` et `nextDouble()` lisent des nombres. Un seul `Scanner` sur `System.in` suffit pour tout le programme : on le crée une fois.

## Conditions et boucles

La syntaxe est celle du C : `if / else`, `switch`, `while`, `do … while`, `for`. Java ajoute la boucle **for-each** pour parcourir une collection :

```java
int[] notes = {12, 15, 9};
for (int note : notes) {
    System.out.println(note);
}
```

## Exercice corrigé : le compte courant

On modélise un compte bancaire avec ses attributs et ses opérations, puis on le pilote avec un menu.

```java
import java.util.Scanner;

public class Courant {
    private int numero;
    private String nom, prenom;
    private float solde;
    private Scanner sc;

    public Courant(Scanner sc) {
        this.numero = 0;
        this.nom = "";
        this.prenom = "";
        this.solde = 80;        // dépôt minimum à l'ouverture
        this.sc = sc;
    }

    public void ouvrir() {
        System.out.print("Numéro : ");
        this.numero = sc.nextInt();
        System.out.print("Nom : ");
        this.nom = sc.next();
        System.out.print("Prénom : ");
        this.prenom = sc.next();
    }

    public void consulter() {
        System.out.println("Compte " + this.numero + " de " + this.prenom + " " + this.nom
                           + " : solde " + this.solde + " euros");
    }

    public void deposer() {
        System.out.print("Somme à déposer : ");
        float somme = sc.nextFloat();
        if (somme > 0) {
            this.solde = this.solde + somme;
        }
        System.out.println("Nouveau solde : " + this.solde);
    }

    public void retirer() {
        System.out.print("Somme à retirer : ");
        float somme = sc.nextFloat();
        if (somme > 0 && somme <= this.solde) {
            this.solde = this.solde - somme;
            System.out.println("Nouveau solde : " + this.solde);
        } else {
            System.out.println("Solde insuffisant.");
        }
    }

    public void gerer() {
        int choix;
        do {
            System.out.println("\n1 Ouvrir  2 Consulter  3 Déposer  4 Retirer  0 Quitter");
            choix = sc.nextInt();
            switch (choix) {
                case 1: this.ouvrir(); break;
                case 2: this.consulter(); break;
                case 3: this.deposer(); break;
                case 4: this.retirer(); break;
            }
        } while (choix != 0);
    }
}
```

```java
import java.util.Scanner;

public class Gestion {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        Courant unCourant = new Courant(sc);
        unCourant.gerer();
        sc.close();
    }
}
```

> **À retenir** : `Courant` décrit **un** compte, `Gestion` contient le programme principal qui crée l'objet. On sépare ainsi le modèle de données et le lancement de l'application.

## Exercices

1. Ajoute une classe `Bourse` (compte d'investissement) avec un solde et des achats d'actions, puis un menu général dans `Gestion` : 1 pour le compte courant, 2 pour le compte bourse.
2. Écris une classe `Convertisseur` qui convertit des euros en dollars, en livres et en yens avec des taux passés au constructeur.
3. Écris une classe `Phrase` qui reçoit une phrase et propose : nombre de mots, nombre de voyelles, phrase inversée, test de palindrome.
4. Écris une classe `Tableau` qui gère un tableau d'entiers (remplir, afficher, min, max, moyenne, tri) avec un menu.

## QCM

```qcm
? Comment doit s'appeler le fichier qui contient public class Gestion ?
- gestion.class
+ Gestion.java
- Main.java
- Gestion.jav
> Le nom du fichier est celui de la classe publique, avec la même casse.

? Comment compare-t-on correctement deux chaînes a et b en Java ?
- a == b
+ a.equals(b)
- a = b
- strcmp(a, b)
> == compare les références des objets, pas leur contenu.

? Quelle méthode de Scanner lit un nombre entier ?
- next()
- readInt()
+ nextInt()
- getInt()
> nextFloat(), nextDouble() et nextLine() existent aussi.

? Qu'exécute la JVM ?
- Le code source .java
+ Le bytecode .class
- Du code machine propre à Windows
- Du PHP
> Le compilateur javac produit le bytecode, que la JVM exécute sur tout système.

? Pourquoi les attributs de Courant sont-ils private ?
+ Pour que le solde ne change qu'à travers deposer() et retirer()
- Pour accélérer le programme
- Parce que Java l'impose
- Pour pouvoir les afficher
> C'est l'encapsulation : les méthodes contrôlent les modifications.

? Quelle boucle parcourt directement tous les éléments d'un tableau ?
- while (tab)
+ for (int n : tab)
- foreach (tab as n)
- loop tab
> C'est la boucle for-each de Java.
```
