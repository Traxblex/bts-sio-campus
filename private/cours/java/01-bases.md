---
title: Les bases de Java
summary: Structure d'un programme, types primitifs, conditions, boucles, tableaux, méthodes et saisie clavier avec Scanner.
level: debutant
---
## Comment fonctionne Java ?

Java est un langage **compilé puis interprété** :

1. On écrit `Main.java`.
2. Le compilateur `javac` le transforme en **bytecode** (`Main.class`).
3. La **JVM** (machine virtuelle Java) exécute ce bytecode sur n'importe quel système : *write once, run anywhere*.

Java est **fortement typé** : chaque variable a un type déclaré qui ne change pas.

## Premier programme

```java
public class Main {
    public static void main(String[] args) {
        System.out.println("Bonjour BTS SIO !");
    }
}
```

> **À retenir** : le fichier doit porter le même nom que la classe publique (`Main.java`). Le programme démarre dans la méthode `main`.

## Types et variables

| Type | Contenu | Exemple |
|---|---|---|
| `int` | entier | `int age = 19;` |
| `double` | décimal | `double moyenne = 13.75;` |
| `boolean` | vrai/faux | `boolean admis = true;` |
| `char` | un caractère | `char lettre = 'A';` |
| `String` | texte (objet) | `String nom = "Lou";` |

```java
int a = 7, b = 2;
System.out.println(a / b);          // 3  (division entière !)
System.out.println((double) a / b); // 3.5 (cast)
System.out.println(a % b);          // 1
final double TVA = 0.2;             // constante
var total = 100;                    // inférence de type (Java 10+)
```

> **Piège** : pour comparer deux `String`, utilise `.equals()` et pas `==` (qui compare les références) : `nom.equals("Lou")`.

## Conditions et boucles

```java
int note = 13;
if (note >= 10) {
    System.out.println("Admis");
} else {
    System.out.println("Ajourné");
}

String jour = "lundi";
switch (jour) {
    case "samedi", "dimanche" -> System.out.println("Week-end");
    default -> System.out.println("Semaine");
}

for (int i = 0; i < 5; i++) { System.out.print(i + " "); }

int n = 100;
while (n > 1) { n = n / 2; }

do {
    // exécuté au moins une fois
} while (false);
```

## Tableaux

```java
int[] notes = {12, 15, 8, 17};
System.out.println(notes.length);   // 4
notes[2] = 10;

int somme = 0;
for (int note : notes) {           // boucle "for-each"
    somme += note;
}
double moyenne = (double) somme / notes.length;

String[][] grille = new String[3][3];   // tableau à 2 dimensions
```

## Méthodes

```java
public class Outils {
    public static double moyenne(int[] valeurs) {
        if (valeurs.length == 0) return 0;
        int s = 0;
        for (int v : valeurs) s += v;
        return (double) s / valeurs.length;
    }

    public static boolean estPair(int n) {
        return n % 2 == 0;
    }

    public static void main(String[] args) {
        System.out.println(moyenne(new int[]{10, 14, 18}));  // 14.0
    }
}
```

## Lire au clavier

```java
import java.util.Scanner;

public class Saisie {
    public static void main(String[] args) {
        Scanner sc = new Scanner(System.in);
        System.out.print("Ton prénom : ");
        String prenom = sc.nextLine();
        System.out.print("Ton âge : ");
        int age = sc.nextInt();
        System.out.println(prenom + " aura " + (age + 1) + " ans l'an prochain.");
        sc.close();
    }
}
```

## Exercice

Écris un programme qui demande 5 notes, les stocke dans un tableau, puis affiche la moyenne, la note minimale, la note maximale et le nombre de notes au-dessus de la moyenne.

## QCM

```qcm
? Que produit le compilateur javac à partir d'un fichier .java ?
- Un fichier .exe
+ Du bytecode (.class) exécuté par la JVM
- Du code machine pour un seul processeur
- Un fichier .jar obligatoirement
> C'est la JVM qui exécute le bytecode, ce qui rend Java portable.

? Que vaut `7 / 2` en Java si les deux nombres sont des int ?
- 3.5
+ 3
- 4
- Une erreur
> La division de deux entiers est une division entière ; il faut un cast `(double) 7 / 2` pour obtenir 3.5.

? Comment comparer correctement le contenu de deux String ?
- s1 == s2
+ s1.equals(s2)
- s1 = s2
- s1.compare(s2) == true
> `==` compare les références (les adresses), pas le contenu.

? Quelle méthode est le point d'entrée d'un programme Java ?
+ public static void main(String[] args)
- public void start()
- static int run()
- public Main()
> La JVM cherche exactement cette signature.

? Quelle classe permet de lire une saisie au clavier ?
- System.in.read uniquement
+ Scanner
- Reader
- Keyboard
> `Scanner sc = new Scanner(System.in);` puis `sc.nextLine()`, `sc.nextInt()`…
```
