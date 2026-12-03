---
title: POO en Java : classes, héritage et polymorphisme
summary: Créer des classes, encapsuler, hériter, redéfinir des méthodes, utiliser des interfaces et le polymorphisme.
level: intermediaire
---
## Une classe Java

```java
public class CompteBancaire {
    private final String titulaire;
    private double solde;

    public CompteBancaire(String titulaire, double soldeInitial) {
        this.titulaire = titulaire;
        this.solde = soldeInitial;
    }

    public void deposer(double montant) {
        if (montant <= 0) throw new IllegalArgumentException("Montant invalide");
        solde += montant;
    }

    public boolean retirer(double montant) {
        if (montant > solde) return false;
        solde -= montant;
        return true;
    }

    public double getSolde() { return solde; }
    public String getTitulaire() { return titulaire; }

    @Override
    public String toString() {
        return titulaire + " : " + solde + " €";
    }
}
```

```java
CompteBancaire c = new CompteBancaire("Nora", 100);
c.deposer(50);
c.retirer(500);            // false, refusé
System.out.println(c);     // Nora : 150.0 €  (appelle toString())
```

> **À retenir** : `this` désigne l'objet courant. Les attributs sont `private` ; on n'y accède que via les méthodes publiques : c'est l'**encapsulation**.

## Héritage

```java
public class CompteEpargne extends CompteBancaire {
    private double taux;

    public CompteEpargne(String titulaire, double solde, double taux) {
        super(titulaire, solde);        // appel du constructeur parent
        this.taux = taux;
    }

    public void appliquerInterets() {
        deposer(getSolde() * taux);
    }

    @Override
    public boolean retirer(double montant) {
        // règle métier : pas plus de 1000 € par retrait
        return montant <= 1000 && super.retirer(montant);
    }
}
```

## Classe abstraite et polymorphisme

```java
public abstract class Forme {
    public abstract double aire();
}

public class Cercle extends Forme {
    private double r;
    public Cercle(double r) { this.r = r; }
    public double aire() { return Math.PI * r * r; }
}

public class Rectangle extends Forme {
    private double l, h;
    public Rectangle(double l, double h) { this.l = l; this.h = h; }
    public double aire() { return l * h; }
}
```

```java
Forme[] formes = { new Cercle(1), new Rectangle(2, 3) };
for (Forme f : formes) {
    System.out.println(f.aire());   // la bonne méthode est appelée selon l'objet réel
}
```

Le **polymorphisme**, c'est cette capacité à manipuler des objets différents via un type commun (`Forme`) : chacun réagit avec sa propre version de la méthode.

## Interfaces

```java
public interface Payable {
    double montantAPayer();
}

public class Facture implements Payable {
    private double ht;
    public Facture(double ht) { this.ht = ht; }
    public double montantAPayer() { return ht * 1.2; }
}
```

| | Classe abstraite | Interface |
|---|---|---|
| Héritage | une seule (`extends`) | plusieurs (`implements A, B`) |
| Attributs | oui | constantes uniquement |
| Constructeur | oui | non |
| Usage | « est un » | « sait faire » |

## Collections

```java
import java.util.*;

List<String> eleves = new ArrayList<>();
eleves.add("Adam");
eleves.add("Zoé");
eleves.remove("Adam");
Collections.sort(eleves);

Map<String, Integer> notes = new HashMap<>();
notes.put("Zoé", 15);
notes.getOrDefault("Max", 0);   // 0
for (Map.Entry<String, Integer> e : notes.entrySet()) {
    System.out.println(e.getKey() + " → " + e.getValue());
}
```

## Exceptions

```java
try {
    int x = Integer.parseInt("abc");
} catch (NumberFormatException e) {
    System.out.println("Ce n'est pas un nombre : " + e.getMessage());
} finally {
    System.out.println("Toujours exécuté");
}
```

## Exercice

Modélise un **parc informatique** : une classe abstraite `Materiel` (numéro de série, date d'achat), des classes `Ordinateur`, `Imprimante`, `Switch` avec une méthode `dureeGarantie()` différente pour chacune, et une classe `Parc` qui contient une `ArrayList<Materiel>` et affiche les matériels dont la garantie est expirée.

## QCM

```qcm
? Quel mot-clé appelle le constructeur de la classe parente ?
- this()
+ super()
- parent()
- extends()
> super(…) doit être la première instruction du constructeur de la classe fille.

? Qu'est-ce que le polymorphisme ?
- Avoir plusieurs constructeurs
+ Manipuler des objets différents via un type commun, chacun réagissant avec sa propre version de la méthode
- Hériter de plusieurs classes
- Rendre les attributs privés
> Une `Forme f` peut être un Cercle ou un Rectangle : `f.aire()` appelle la bonne méthode.

? Une classe Java peut hériter de combien de classes ?
+ Une seule
- Deux
- Autant qu'elle veut
- Aucune
> L'héritage multiple de classes n'existe pas en Java, mais on peut implémenter plusieurs interfaces.

? Quelle collection associe des clés à des valeurs ?
- ArrayList
+ HashMap
- LinkedList
- Array
> Map<String, Integer> notes = new HashMap<>();

? À quoi sert l'annotation @Override ?
+ À indiquer qu'une méthode redéfinit celle de la classe mère (le compilateur le vérifie)
- À rendre une méthode privée
- À accélérer l'exécution
- À créer une interface
> En cas de faute de frappe dans le nom, le compilateur signale l'erreur.
```
