---
title: Collections et application de gestion d'un CFA en Java
summary: Utiliser ArrayList, parcourir et filtrer une collection, retirer un élément sans erreur, et construire une application console qui gère une promotion d'étudiants en initial et en alternance.
level: intermediaire
---
## Pourquoi une collection

Un tableau Java (`int[]`) a une taille fixe. Une **ArrayList** grandit et rétrécit selon les besoins. Elle contient des objets d'un même type, indiqué entre chevrons.

```java
import java.util.ArrayList;

ArrayList<String> villes = new ArrayList<String>();
villes.add("Paris");          // ajout à la fin
villes.add("Lyon");
villes.size();                // 2
villes.get(0);                // "Paris"
villes.contains("Lyon");      // true
villes.remove("Paris");       // retire l'élément
villes.indexOf("Lyon");       // 0, ou -1 si absent
```

Les types simples s'écrivent avec leur classe enveloppe : `ArrayList<Integer>`, `ArrayList<Float>`.

## L'application : une promotion d'étudiants

On reprend les classes `Etudiant`, `Initial` et `Alternant` du cours de POO (héritage). La classe `Promotion` gère la liste des étudiants à travers un menu.

```text
Gestion (main)  ──>  Promotion  ──contient──>  Etudiant
                                                ▲      ▲
                                           Initial  Alternant
```

### Ajouter des étudiants de deux sortes

```java
public void ajouterEtudiant(Scanner sc) {
    int choix;
    do {
        System.out.println("1 Étudiant en initial  2 Alternant  0 Retour");
        choix = sc.nextInt();
        switch (choix) {
            case 1: {
                Initial unInitial = new Initial();
                unInitial.saisir(sc);
                this.lesEtudiants.add(unInitial);
            } break;
            case 2: {
                Alternant unAlternant = new Alternant();
                unAlternant.saisir(sc);
                this.lesEtudiants.add(unAlternant);
            } break;
        }
    } while (choix != 0);
}
```

La liste est déclarée `ArrayList<Etudiant>` : elle accepte des `Initial` et des `Alternant`, puisque ce sont des étudiants.

### Lister

```java
public void listerEtudiants() {
    for (Etudiant unEtudiant : this.lesEtudiants) {
        unEtudiant.afficher();       // la bonne version selon la classe réelle
    }
}
```

### Filtrer : la liste des entreprises, sans doublon

```java
public ArrayList<String> listeEntreprises() {
    ArrayList<String> lesEntreprises = new ArrayList<String>();
    for (Etudiant unEtudiant : this.lesEtudiants) {
        if (unEtudiant instanceof Alternant) {
            String entreprise = ((Alternant) unEtudiant).getEntreprise();
            if (!lesEntreprises.contains(entreprise)) {
                lesEntreprises.add(entreprise);
            }
        }
    }
    return lesEntreprises;
}
```

### Changer le statut d'un étudiant

Un étudiant en initial signe un contrat d'alternance : on crée un `Alternant` avec les mêmes informations, on l'ajoute, et on retire l'ancien objet.

```java
public void changerStatut(int numCarte, String entreprise, float salaire) {
    Etudiant ancien = null;
    for (Etudiant unEtudiant : this.lesEtudiants) {
        if (unEtudiant.getNumCarte() == numCarte && unEtudiant instanceof Initial) {
            ancien = unEtudiant;
            break;
        }
    }
    if (ancien == null) {
        System.out.println("Étudiant en initial introuvable.");
        return;
    }
    this.lesEtudiants.remove(ancien);
    this.lesEtudiants.add(new Alternant(ancien.getNom(), ancien.getPrenom(),
                                        ancien.getNumCarte(), entreprise, salaire));
    System.out.println("Transfert effectué.");
}
```

> **Piège** : modifier la liste (add ou remove) pendant une boucle for-each sur cette même liste lève une `ConcurrentModificationException`. Ici, on cherche d'abord l'étudiant, on sort de la boucle, puis on modifie la liste.

### Supprimer selon un critère

Pour retirer plusieurs éléments, Java propose `removeIf` :

```java
// retirer tous les alternants d'une entreprise
this.lesEtudiants.removeIf(e -> e instanceof Alternant
        && ((Alternant) e).getEntreprise().equals("SNCF"));
```

## La saisie dans une classe dédiée

Dans le cours, une classe `Console` regroupe les saisies (`saisirInt()`, `saisirString()`, `saisirFloat()`) pour ne pas recréer un `Scanner` partout. On obtient le même résultat en créant un seul `Scanner` dans `main` et en le passant aux méthodes, comme ci-dessus.

## Exercices

1. Ajoute à `Promotion` la méthode `moyenneMontants()` qui calcule le montant moyen de scolarité des étudiants en initial. Que faut-il prévoir si aucun étudiant n'est en initial ?
2. Ajoute la recherche d'un étudiant par numéro de carte et la suppression d'un étudiant.
3. Écris une application `Boutique` : des techniciens réalisent des interventions (description, date, prix). Affiche le chiffre d'affaires par technicien.
4. Trie la liste des étudiants par nom avec `this.lesEtudiants.sort((a, b) -> a.getNom().compareTo(b.getNom()));`.

## QCM

```qcm
? Quelle est la principale différence entre un tableau Java et une ArrayList ?
+ L'ArrayList change de taille selon les ajouts et les suppressions
- L'ArrayList ne contient que des chaînes
- Le tableau est plus lent
- Il n'y en a aucune
> La taille d'un tableau est fixée à sa création.

? Quelle méthode renvoie le nombre d'éléments d'une ArrayList ?
- length
- count()
+ size()
- length()
> length est réservé aux tableaux.

? Pourquoi une ArrayList<Etudiant> peut-elle contenir des objets Initial ?
- Grâce à un cast automatique en String
+ Parce qu'un Initial est un Etudiant (héritage)
- Parce que les ArrayList acceptent tout
- Elle ne peut pas
> Une classe fille peut être utilisée partout où la classe mère est attendue.

? Que provoque un remove sur une liste pendant une boucle for-each sur cette même liste ?
- Rien de particulier
+ Une ConcurrentModificationException
- Une erreur de compilation
- La boucle recommence
> On sort de la boucle avant de modifier la liste, ou on utilise removeIf.

? Comment écrit-on une liste d'entiers ?
- ArrayList<int>
+ ArrayList<Integer>
- ArrayList(int)
- int ArrayList
> Les collections contiennent des objets : on utilise la classe enveloppe Integer.

? Que renvoie contains("Lyon") si la liste contient "Lyon" ?
+ true
- 1
- L'indice de "Lyon"
- "Lyon"
> contains renvoie un booléen ; indexOf renvoie la position.
```
