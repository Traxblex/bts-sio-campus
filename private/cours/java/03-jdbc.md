---
title: Accéder à une base de données avec JDBC
summary: Connecter une application Java à MySQL avec JDBC, exécuter des requêtes préparées, mapper les résultats en objets et organiser le code avec le pattern DAO.
level: intermediaire
---
## JDBC, c'est quoi ?

**JDBC** (*Java Database Connectivity*) est l'API standard de Java pour dialoguer avec une base de données relationnelle. C'est l'équivalent de PDO en PHP.

Il faut ajouter le **pilote** (driver) MySQL au projet :

```xml
<!-- pom.xml (Maven) -->
<dependency>
  <groupId>com.mysql</groupId>
  <artifactId>mysql-connector-j</artifactId>
  <version>9.1.0</version>
</dependency>
```

Sans Maven, on télécharge le fichier `.jar` du connecteur et on l'ajoute au *classpath* du projet (dans l'IDE : *Add Library / Add JAR*).

## Se connecter

```java
import java.sql.*;

public class Connexion {
    private static final String URL = "jdbc:mysql://localhost:8889/gsb?serverTimezone=Europe/Paris";
    private static final String USER = "root";
    private static final String PASSWORD = "root";

    public static Connection get() throws SQLException {
        return DriverManager.getConnection(URL, USER, PASSWORD);
    }
}
```

## Lire des données

```java
String sql = "SELECT id, nom, prenom FROM visiteur WHERE ville = ? ORDER BY nom";

try (Connection cnx = Connexion.get();
     PreparedStatement ps = cnx.prepareStatement(sql)) {

    ps.setString(1, "Lyon");                 // le 1er "?" (les indices commencent à 1)

    try (ResultSet rs = ps.executeQuery()) {
        while (rs.next()) {                  // avance d'une ligne, false à la fin
            int id = rs.getInt("id");
            String nom = rs.getString("nom");
            System.out.println(id + " - " + nom);
        }
    }
} catch (SQLException e) {
    System.err.println("Erreur SQL : " + e.getMessage());
}
```

> **À retenir** : le bloc **try-with-resources** (`try (…)`) ferme automatiquement la connexion, la requête et le résultat, même en cas d'exception.

> **Attention** : n'utilise jamais `Statement` en concaténant des valeurs saisies (`"... WHERE nom = '" + nom + "'"`) : c'est une **injection SQL**. Utilise toujours `PreparedStatement`.

## Modifier des données

```java
String sql = "INSERT INTO visiteur (nom, prenom, ville) VALUES (?, ?, ?)";
try (Connection cnx = Connexion.get();
     PreparedStatement ps = cnx.prepareStatement(sql, Statement.RETURN_GENERATED_KEYS)) {
    ps.setString(1, "Durand");
    ps.setString(2, "Sami");
    ps.setString(3, "Lille");
    int lignes = ps.executeUpdate();           // nombre de lignes insérées

    try (ResultSet cles = ps.getGeneratedKeys()) {
        if (cles.next()) {
            System.out.println("Nouvel id : " + cles.getInt(1));
        }
    }
}
```

| Méthode | Usage | Retour |
|---|---|---|
| `executeQuery()` | `SELECT` | `ResultSet` |
| `executeUpdate()` | `INSERT`, `UPDATE`, `DELETE` | nombre de lignes |
| `execute()` | tout (ex. `CALL`) | `boolean` |

## Le pattern DAO

Le **DAO** (*Data Access Object*) regroupe tout le SQL d'une entité dans une classe. Le reste de l'application manipule des **objets**, jamais du SQL.

```java
public class Visiteur {
    private int id;
    private String nom, prenom, ville;

    public Visiteur(int id, String nom, String prenom, String ville) {
        this.id = id; this.nom = nom; this.prenom = prenom; this.ville = ville;
    }
    // getters / setters…
    @Override public String toString() { return prenom + " " + nom + " (" + ville + ")"; }
}
```

```java
import java.sql.*;
import java.util.*;

public class VisiteurDAO {

    private Visiteur map(ResultSet rs) throws SQLException {
        return new Visiteur(rs.getInt("id"), rs.getString("nom"),
                            rs.getString("prenom"), rs.getString("ville"));
    }

    public List<Visiteur> findAll() throws SQLException {
        List<Visiteur> liste = new ArrayList<>();
        try (Connection cnx = Connexion.get();
             PreparedStatement ps = cnx.prepareStatement("SELECT * FROM visiteur ORDER BY nom");
             ResultSet rs = ps.executeQuery()) {
            while (rs.next()) liste.add(map(rs));
        }
        return liste;
    }

    public Optional<Visiteur> findById(int id) throws SQLException {
        try (Connection cnx = Connexion.get();
             PreparedStatement ps = cnx.prepareStatement("SELECT * FROM visiteur WHERE id = ?")) {
            ps.setInt(1, id);
            try (ResultSet rs = ps.executeQuery()) {
                return rs.next() ? Optional.of(map(rs)) : Optional.empty();
            }
        }
    }

    public boolean delete(int id) throws SQLException {
        try (Connection cnx = Connexion.get();
             PreparedStatement ps = cnx.prepareStatement("DELETE FROM visiteur WHERE id = ?")) {
            ps.setInt(1, id);
            return ps.executeUpdate() == 1;
        }
    }
}
```

```java
VisiteurDAO dao = new VisiteurDAO();
dao.findAll().forEach(System.out::println);
dao.findById(3).ifPresent(v -> System.out.println("Trouvé : " + v));
```

## Transactions

```java
try (Connection cnx = Connexion.get()) {
    cnx.setAutoCommit(false);
    try (PreparedStatement debit = cnx.prepareStatement("UPDATE compte SET solde = solde - ? WHERE id = ?");
         PreparedStatement credit = cnx.prepareStatement("UPDATE compte SET solde = solde + ? WHERE id = ?")) {
        debit.setDouble(1, 100); debit.setInt(2, 1); debit.executeUpdate();
        credit.setDouble(1, 100); credit.setInt(2, 2); credit.executeUpdate();
        cnx.commit();
    } catch (SQLException e) {
        cnx.rollback();
        throw e;
    }
}
```

## Appeler une procédure stockée

```java
try (Connection cnx = Connexion.get();
     CallableStatement cs = cnx.prepareCall("{CALL p_nb_commandes(?, ?)}")) {
    cs.setInt(1, 5);
    cs.registerOutParameter(2, Types.INTEGER);
    cs.execute();
    System.out.println("Commandes : " + cs.getInt(2));
}
```

## Exercice

Crée une petite application console de gestion de **matériel informatique** : classe `Materiel`, `MaterielDAO` (findAll, findById, insert, update, delete) et un menu texte (`Scanner`) qui permet de lister, ajouter et supprimer du matériel.

## QCM

```qcm
? Quel objet JDBC faut-il utiliser pour exécuter une requête avec des paramètres en toute sécurité ?
- Statement
+ PreparedStatement
- ResultSet
- DriverManager
> Comme les requêtes préparées de PDO, il protège contre l'injection SQL.

? À quel indice commence le premier paramètre « ? » d'un PreparedStatement ?
- 0
+ 1
- -1
- Cela dépend du pilote
> `ps.setString(1, "Lyon")` remplit le premier point d'interrogation.

? Quelle méthode exécute un SELECT et renvoie un ResultSet ?
+ executeQuery()
- executeUpdate()
- commit()
- fetch()
> executeUpdate() sert aux INSERT, UPDATE et DELETE et renvoie le nombre de lignes modifiées.

? Quel est l'intérêt du try-with-resources ?
- Il accélère les requêtes
+ Il ferme automatiquement la connexion, la requête et le résultat
- Il évite d'écrire du SQL
- Il gère les transactions
> Les ressources déclarées dans `try (…)` sont fermées même en cas d'exception.

? Quel est le rôle d'une classe DAO ?
+ Regrouper l'accès aux données d'une entité pour que le reste de l'application manipule des objets
- Afficher l'interface graphique
- Remplacer la base de données
- Gérer les exceptions de toute l'application
> Le DAO (Data Access Object) isole tout le SQL d'une entité dans une seule classe.
```
