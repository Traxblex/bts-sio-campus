---
title: Héritage, polymorphisme et composition
summary: Une classe mère Etudiant et ses classes filles Initial et Alternant, l'appel de super et parent, la redéfinition de méthodes, les attributs statiques, instanceof et le transtypage, puis la composition avec une promotion qui contient des étudiants.
level: avance
---
## Le contexte

Une école accueille deux sortes d'étudiants :

- tous ont un nom, un prénom et un numéro de carte ;
- un étudiant **en initial** a un garant et paie un montant de scolarité ;
- un étudiant **alternant** travaille dans une entreprise et touche un salaire.

Écrire deux classes complètes répéterait les attributs communs. L'**héritage** permet de les écrire une seule fois.

```text
              Etudiant
        nom, prenom, numCarte
        saisir(), afficher()
           ▲            ▲
           │            │
       Initial        Alternant
   garant, montant   entreprise, salaire
```

## L'héritage

La classe fille **hérite** des attributs et des méthodes de la classe mère, et ajoute les siens. On dit qu'un `Initial` **est un** `Etudiant`.

Les attributs communs sont déclarés `protected` : ils restent invisibles de l'extérieur mais les classes filles peuvent les utiliser.

### En Java

```java
public class Etudiant {
    protected String nom, prenom;
    protected int numCarte;
    protected static String diplome = "BTS SIO";

    public Etudiant(String nom, String prenom, int numCarte) {
        this.nom = nom;
        this.prenom = prenom;
        this.numCarte = numCarte;
    }

    public void afficher() {
        System.out.println(this.nom + " " + this.prenom + " (" + this.numCarte + ") - " + diplome);
    }

    public int getNumCarte() { return this.numCarte; }
}

public class Initial extends Etudiant {
    private String garant;
    private float montant;

    public Initial(String nom, String prenom, int numCarte, String garant, float montant) {
        super(nom, prenom, numCarte);     // appel du constructeur de la mère
        this.garant = garant;
        this.montant = montant;
    }

    @Override
    public void afficher() {
        super.afficher();                 // partie commune
        System.out.println("  Garant : " + this.garant + ", montant : " + this.montant);
    }

    public float getMontant() { return this.montant; }
}
```

La classe `Alternant` s'écrit de la même façon avec `entreprise` et `salaire`.

### En PHP

```php
<?php
class Etudiant {
    protected $nom, $prenom, $numCarte;

    public function __construct($nom, $prenom, $numCarte) {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->numCarte = $numCarte;
    }

    public function afficher() {
        return "$this->nom $this->prenom ($this->numCarte)";
    }
}

class Alternant extends Etudiant {
    private $entreprise, $salaire;

    public function __construct($nom, $prenom, $numCarte, $entreprise, $salaire) {
        parent::__construct($nom, $prenom, $numCarte);
        $this->entreprise = $entreprise;
        $this->salaire = $salaire;
    }

    public function afficher() {
        return parent::afficher() . " alternant chez $this->entreprise";
    }
}
```

| | Java | PHP |
|---|---|---|
| Hériter | `class Initial extends Etudiant` | `class Initial extends Etudiant` |
| Constructeur de la mère | `super(nom, prenom, numCarte);` | `parent::__construct($nom, $prenom, $numCarte);` |
| Méthode de la mère | `super.afficher();` | `parent::afficher();` |

> **À retenir** : en Java, l'appel `super(…)` doit être la **première instruction** du constructeur de la classe fille.

## La redéfinition et le polymorphisme

Les classes filles **redéfinissent** la méthode `afficher()` : même nom, même paramètres, autre comportement. En Java, l'annotation `@Override` demande au compilateur de vérifier qu'on redéfinit bien une méthode existante.

Le **polymorphisme** : une variable de type `Etudiant` peut contenir un `Initial` ou un `Alternant`. Quand on appelle `afficher()`, c'est la version de la classe réelle de l'objet qui s'exécute.

```java
Etudiant e = new Alternant("Martin", "Léa", 12, "SNCF", 1200);
e.afficher();     // exécute Alternant.afficher()
```

## Les attributs statiques

Un attribut `static` appartient à la **classe** et non à chaque objet : il est partagé par toutes les instances. Ici, tous les étudiants préparent le même diplôme.

```java
Etudiant.diplome = "BTS SIO";            // accès par le nom de la classe
```

## La composition : une promotion contient des étudiants

Une promotion **a des** étudiants : c'est une relation de **composition**. La classe `Promotion` contient une collection d'objets `Etudiant`.

```java
import java.util.ArrayList;

public class Promotion {
    private ArrayList<Etudiant> lesEtudiants = new ArrayList<Etudiant>();

    public void ajouter(Etudiant unEtudiant) {
        this.lesEtudiants.add(unEtudiant);
    }

    public void lister() {
        for (Etudiant unEtudiant : this.lesEtudiants) {
            unEtudiant.afficher();        // polymorphisme
        }
    }

    public float moyenneMontants() {
        float total = 0;
        int nb = 0;
        for (Etudiant unEtudiant : this.lesEtudiants) {
            if (unEtudiant instanceof Initial) {
                total = total + ((Initial) unEtudiant).getMontant();
                nb++;
            }
        }
        return nb == 0 ? 0 : total / nb;
    }
}
```

- `instanceof` teste la classe réelle de l'objet.
- `(Initial) unEtudiant` est un **transtypage** (cast) : il donne accès aux méthodes propres à `Initial`, comme `getMontant()`.
- On teste `nb == 0` pour éviter une division par zéro quand la promotion n'a pas d'étudiant en initial.

La même composition en PHP, avec un tableau :

```php
<?php
class CFA {
    private $lesEtudiants = array();

    public function ajouterEtudiant($unEtudiant) {
        $this->lesEtudiants[] = $unEtudiant;
    }

    public function totalScolarite() {
        $total = 0;
        foreach ($this->lesEtudiants as $unEtudiant) {
            $total += $unEtudiant->getMontant();
        }
        return $total;
    }
}
```

> **Piège** : on ne supprime pas un élément d'une `ArrayList` pendant qu'on la parcourt avec une boucle `for (… : …)` sans sortir aussitôt de la boucle. Sinon, Java lève une `ConcurrentModificationException`. Après un `remove`, on fait `break`, ou on utilise un `Iterator`.

## Exercices

1. Écris la classe `Alternant` en Java avec son constructeur, sa méthode `afficher()` redéfinie et ses getters.
2. Ajoute à `Promotion` une méthode qui renvoie la liste des entreprises des alternants, sans doublon (utilise `contains`).
3. Écris une méthode `changerStatut(numCarte, entreprise, salaire)` qui remplace un étudiant en initial par un alternant portant les mêmes nom, prénom et numéro de carte.
4. En PHP, écris une classe `RATP` qui contient des objets `Bus` dans un tableau associatif indexé par matricule, avec les méthodes `ajouterBus`, `rechercherBus($matricule)` et `capaciteMoyenne()`.

## QCM

```qcm
? Quel mot-clé indique l'héritage en Java et en PHP ?
- implements
+ extends
- inherits
- super
> class Initial extends Etudiant.

? Comment appelle-t-on le constructeur de la classe mère en PHP ?
- super()
+ parent::__construct()
- $this->__construct()
- Etudiant()
> En Java, on écrit super(...) en première instruction.

? Quelle visibilité permet aux classes filles d'utiliser un attribut sans le rendre public ?
- private
+ protected
- static
- final
> protected : visible dans la classe et ses héritières.

? Qu'est-ce que le polymorphisme ?
+ Un même appel de méthode exécute la version de la classe réelle de l'objet
- Une classe qui a plusieurs constructeurs
- Une classe qui hérite de deux classes
- Un attribut partagé par toutes les instances
> Etudiant e = new Alternant(...); e.afficher() exécute la méthode d'Alternant.

? À quoi sert instanceof ?
- À créer une instance
+ À tester la classe réelle d'un objet
- À copier un objet
- À déclarer une classe fille
> Exemple : if (unEtudiant instanceof Initial).

? Quelle relation lie une Promotion et ses Etudiants ?
- Un héritage
+ Une composition : la promotion contient des étudiants
- Un polymorphisme
- Une redéfinition
> On dit qu'une promotion « a des » étudiants, alors qu'un Initial « est un » étudiant.

? Que signifie un attribut static ?
- Il ne peut pas changer de valeur
+ Il appartient à la classe et est partagé par tous les objets
- Il est privé
- Il est hérité seulement par la première classe fille
> On y accède par le nom de la classe : Etudiant.diplome.
```
