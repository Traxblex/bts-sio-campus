---
title: Exceptions personnalisées et tests unitaires avec JUnit
summary: Lever et créer ses propres exceptions, comprendre checked/unchecked, puis écrire des tests unitaires JUnit 5 pour valider son code.
level: intermediaire
---
## Rappel : la hiérarchie des exceptions

```text
Throwable
├── Error                    (problème grave de la JVM : OutOfMemoryError…)
└── Exception
    ├── IOException, SQLException…        → "checked" : à traiter obligatoirement
    └── RuntimeException
        ├── NullPointerException
        ├── IllegalArgumentException      → "unchecked" : erreurs de programmation
        └── ArithmeticException…
```

- Une exception **checked** doit être soit attrapée (`try/catch`), soit déclarée (`throws`) : le compilateur l'impose.
- Une exception **unchecked** (`RuntimeException`) n'est pas obligatoirement traitée.

## Lever une exception

```java
public void retirer(double montant) {
    if (montant <= 0) {
        throw new IllegalArgumentException("Le montant doit être positif");
    }
    if (montant > solde) {
        throw new SoldeInsuffisantException(solde, montant);
    }
    solde -= montant;
}
```

## Créer sa propre exception

```java
public class SoldeInsuffisantException extends RuntimeException {
    private final double solde;
    private final double demande;

    public SoldeInsuffisantException(double solde, double demande) {
        super("Solde insuffisant : " + solde + " € disponibles, " + demande + " € demandés");
        this.solde = solde;
        this.demande = demande;
    }

    public double getManque() { return demande - solde; }
}
```

```java
try {
    compte.retirer(500);
} catch (SoldeInsuffisantException e) {
    System.out.println(e.getMessage());
    System.out.println("Il manque " + e.getManque() + " €");
} catch (IllegalArgumentException e) {
    System.out.println("Saisie invalide : " + e.getMessage());
}
```

> **Astuce** : attrape les exceptions de la plus **précise** à la plus **générale**. Un `catch (Exception e)` placé en premier masquerait les autres.

## Propager avec throws

```java
public List<Visiteur> charger() throws SQLException {   // l'appelant devra gérer
    // …
}
```

> **Piège** : un `catch` vide (`catch (Exception e) {}`) cache les erreurs et rend le débogage impossible. Au minimum, journalise l'erreur.

## Pourquoi tester ?

Un **test unitaire** vérifie automatiquement qu'une petite unité de code (une méthode) donne le résultat attendu. Avantages :

- détecter les **régressions** quand on modifie le code ;
- documenter le comportement attendu ;
- oser **refactoriser**.

## JUnit 5

```xml
<dependency>
  <groupId>org.junit.jupiter</groupId>
  <artifactId>junit-jupiter</artifactId>
  <version>5.11.0</version>
  <scope>test</scope>
</dependency>
```

Les tests se placent dans `src/test/java`, avec la même arborescence de packages que le code.

```java
import org.junit.jupiter.api.*;
import static org.junit.jupiter.api.Assertions.*;

class CompteBancaireTest {

    private CompteBancaire compte;

    @BeforeEach
    void setUp() {
        compte = new CompteBancaire("Nora", 100);   // compte neuf avant chaque test
    }

    @Test
    void deposerAugmenteLeSolde() {
        compte.deposer(50);
        assertEquals(150, compte.getSolde(), 0.001);
    }

    @Test
    void retirerPlusQueLeSoldeLeveUneException() {
        SoldeInsuffisantException e = assertThrows(
            SoldeInsuffisantException.class,
            () -> compte.retirer(500)
        );
        assertEquals(400, e.getManque(), 0.001);
        assertEquals(100, compte.getSolde(), 0.001);   // le solde n'a pas bougé
    }

    @Test
    @DisplayName("Un dépôt négatif est refusé")
    void depotNegatif() {
        assertThrows(IllegalArgumentException.class, () -> compte.deposer(-10));
    }
}
```

| Assertion | Vérifie que… |
|---|---|
| `assertEquals(attendu, reel)` | les valeurs sont égales (avec un delta pour les `double`) |
| `assertTrue(cond)` / `assertFalse(cond)` | la condition est vraie / fausse |
| `assertNull(x)` / `assertNotNull(x)` | x est null / non null |
| `assertThrows(Classe.class, () -> …)` | le code lève l'exception |
| `assertAll(…)` | plusieurs assertions, toutes évaluées |

## Tests paramétrés

```java
@ParameterizedTest
@CsvSource({ "2024, true", "2023, false", "1900, false", "2000, true" })
void anneesBissextiles(int annee, boolean attendu) {
    assertEquals(attendu, Calendrier.estBissextile(annee));
}
```

## Que tester ?

- le **cas nominal** (ça marche normalement) ;
- les **cas limites** (0, valeur maximale, liste vide, chaîne vide) ;
- les **cas d'erreur** (exception attendue).

> **À retenir** : un test = **Arrange** (préparer), **Act** (agir), **Assert** (vérifier). Un test doit être indépendant des autres et rapide.

## Exercice

Écris une classe `Panier` (ajouter un article avec quantité, retirer, total, appliquer un code promo de 10 % au-delà de 100 €) puis une classe `PanierTest` avec au moins 6 tests, dont 2 sur des exceptions.

## QCM

```qcm
? Quelle exception est « checked » (traitement obligatoire) ?
- NullPointerException
- IllegalArgumentException
+ SQLException
- ArithmeticException
> Les RuntimeException et leurs sous-classes sont unchecked ; SQLException et IOException sont checked.

? Comment créer sa propre exception non vérifiée ?
+ En héritant de RuntimeException
- En implémentant l'interface Error
- Avec le mot-clé throws
- En héritant de String
> `class SoldeInsuffisantException extends RuntimeException { … }`

? Quelle assertion JUnit vérifie qu'un code lève une exception ?
- assertEquals
- assertTrue
+ assertThrows
- assertNull
> `assertThrows(MonException.class, () -> compte.retirer(500));`

? Que fait une méthode annotée @BeforeEach ?
- Elle s'exécute une seule fois au début
+ Elle s'exécute avant chaque test
- Elle désactive les tests
- Elle s'exécute après chaque test
> Elle prépare un état neuf (par exemple un nouvel objet) pour chaque test.

? Quels cas faut-il tester dans un test unitaire ?
+ Le cas nominal
+ Les cas limites
+ Les cas d'erreur
- Uniquement le cas qui fonctionne
> Les bugs se cachent souvent aux limites (0, liste vide, valeur maximale).
```
