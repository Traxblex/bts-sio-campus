---
title: Client lourd Java, JDBC et MVC
summary: Construire une application de bureau Java connectée à MySQL, organisée en paquetages modèle, vue et contrôleur, avec la connexion JDBC, une requête préparée et une fenêtre de connexion Swing.
level: avance
---
## Le projet

Une entreprise de réparation de téléphones veut une application de bureau (un **client lourd**) pour ses techniciens. On commence par l'écran de connexion : le technicien saisit son e-mail et son mot de passe, l'application les vérifie dans la base MySQL.

```sql
CREATE TABLE technicien (
    idtechnicien INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(50) UNIQUE,
    specialite VARCHAR(50),
    mdp VARCHAR(255),
    PRIMARY KEY (idtechnicien)
);
```

La base contient aussi les tables `client`, `telephone` (avec la clé étrangère `idclient`) et `intervention` (avec `idtelephone` et `idtechnicien`).

## L'architecture en paquetages

```text
src/
├── controleur/   OrangeEvent.java (main), Controleur.java, Technicien.java
├── modele/       BDD.java, Modele.java
└── vue/          VueConnexion.java, VueGenerale.java
```

| Paquetage | Rôle |
|---|---|
| `modele` | La connexion à la base et les requêtes SQL |
| `vue` | Les fenêtres Swing |
| `controleur` | Le lien entre les deux, les contrôles, et les classes métier comme `Technicien` |

Chaque fichier commence par sa déclaration de paquetage (`package modele;`) et importe les classes des autres paquetages (`import controleur.Technicien;`).

## Le pilote JDBC

**JDBC** est l'interface standard de Java pour dialoguer avec une base de données. Pour MySQL, il faut ajouter au projet le connecteur `mysql-connector-j` (un fichier .jar) dans le classpath ou les dépendances.

## La classe BDD : la connexion

```java
package modele;

import java.sql.Connection;
import java.sql.DriverManager;
import java.sql.SQLException;

public class BDD {
    private String serveur, bdd, user, mdp;
    private Connection maConnexion;

    public BDD(String serveur, String bdd, String user, String mdp) {
        this.serveur = serveur;
        this.bdd = bdd;
        this.user = user;
        this.mdp = mdp;
    }

    public void seConnecter() {
        String url = "jdbc:mysql://" + this.serveur + "/" + this.bdd;
        try {
            this.maConnexion = DriverManager.getConnection(url, this.user, this.mdp);
        } catch (SQLException exp) {
            System.out.println("Erreur de connexion à " + url + " : " + exp.getMessage());
        }
    }

    public void seDeconnecter() {
        try {
            if (this.maConnexion != null) {
                this.maConnexion.close();
            }
        } catch (SQLException exp) {
            System.out.println("Erreur de fermeture de la connexion.");
        }
    }

    public Connection getMaConnexion() {
        return this.maConnexion;
    }
}
```

Avec les pilotes récents, `DriverManager` trouve le pilote tout seul. L'ancien appel `Class.forName("com.mysql.cj.jdbc.Driver")` reste utile pour afficher un message clair si le .jar est absent.

## La classe Modele : une requête préparée

```java
package modele;

import java.sql.PreparedStatement;
import java.sql.ResultSet;
import java.sql.SQLException;
import controleur.Technicien;

public class Modele {
    private static BDD uneBdd = new BDD("localhost:8889", "orangeevent", "root", "root");

    public static Technicien selectTechnicien(String email) {
        Technicien unTechnicien = null;
        String requete = "SELECT * FROM technicien WHERE email = ?;";
        uneBdd.seConnecter();
        try (PreparedStatement unStat = uneBdd.getMaConnexion().prepareStatement(requete)) {
            unStat.setString(1, email);                  // 1er point d'interrogation
            ResultSet unRes = unStat.executeQuery();
            if (unRes.next()) {
                unTechnicien = new Technicien(
                    unRes.getInt("idtechnicien"), unRes.getString("nom"),
                    unRes.getString("prenom"), unRes.getString("email"),
                    unRes.getString("mdp"), unRes.getString("specialite"));
            }
        } catch (SQLException exp) {
            System.out.println("Erreur d'exécution de la requête : " + requete);
        }
        uneBdd.seDeconnecter();
        return unTechnicien;
    }
}
```

- Les `?` sont des paramètres : `setString(1, email)` remplit le premier. Comme en PHP avec PDO, c'est ce qui protège contre l'**injection SQL**.
- `executeQuery()` sert aux `SELECT` et renvoie un `ResultSet` ; `executeUpdate()` sert aux `INSERT`, `UPDATE` et `DELETE`.
- `unRes.next()` passe à la ligne suivante du résultat et renvoie `false` quand il n'y en a plus.
- Le `try (…)` ferme automatiquement le `PreparedStatement` à la fin du bloc.

> **Attention** : le port 8889 et le mot de passe root sont ceux de MAMP. Avec XAMPP ou WAMP, c'est en général `localhost:3306` avec un mot de passe vide.

## Le contrôleur

```java
package controleur;

import modele.Modele;

public class Controleur {
    public static Technicien connecter(String email, String mdp) {
        if (email.isEmpty() || mdp.isEmpty()) {
            return null;
        }
        Technicien unTechnicien = Modele.selectTechnicien(email);
        if (unTechnicien != null && unTechnicien.getMdp().equals(mdp)) {
            return unTechnicien;
        }
        return null;
    }
}
```

Le contrôleur est l'endroit où l'on vérifie les données avant d'appeler le modèle : format de l'e-mail, complexité du mot de passe selon les recommandations de la CNIL. Dans une application réelle, le mot de passe est stocké haché (par exemple avec BCrypt) et on compare les empreintes.

## La vue : une fenêtre Swing

```java
package vue;

import java.awt.GridLayout;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;
import javax.swing.*;
import controleur.Controleur;
import controleur.Technicien;

public class VueConnexion extends JFrame implements ActionListener {
    private JTextField txtEmail = new JTextField();
    private JPasswordField txtMdp = new JPasswordField();
    private JButton btAnnuler = new JButton("Annuler");
    private JButton btValider = new JButton("Valider");

    public VueConnexion() {
        this.setTitle("Connexion technicien");
        this.setSize(320, 180);
        this.setDefaultCloseOperation(JFrame.EXIT_ON_CLOSE);
        this.setLayout(new GridLayout(3, 2, 8, 8));

        this.add(new JLabel("E-mail :"));
        this.add(this.txtEmail);
        this.add(new JLabel("Mot de passe :"));
        this.add(this.txtMdp);
        this.add(this.btAnnuler);
        this.add(this.btValider);

        this.btAnnuler.addActionListener(this);   // la fenêtre écoute ses boutons
        this.btValider.addActionListener(this);
        this.setVisible(true);
    }

    @Override
    public void actionPerformed(ActionEvent e) {
        if (e.getSource() == this.btAnnuler) {
            this.txtEmail.setText("");
            this.txtMdp.setText("");
        } else if (e.getSource() == this.btValider) {
            String email = this.txtEmail.getText();
            String mdp = new String(this.txtMdp.getPassword());
            Technicien unTech = Controleur.connecter(email, mdp);
            if (unTech == null) {
                JOptionPane.showMessageDialog(this, "Veuillez vérifier vos identifiants.");
            } else {
                JOptionPane.showMessageDialog(this, "Bienvenue " + unTech.getPrenom());
                this.dispose();
                // new VueGenerale(unTech);
            }
        }
    }
}
```

- `JFrame` est la fenêtre, `JTextField` un champ de texte, `JPasswordField` un champ masqué, `JButton` un bouton.
- `GridLayout(3, 2)` range les composants sur une grille de 3 lignes et 2 colonnes.
- La fenêtre **implémente** `ActionListener` : à chaque clic sur un bouton écouté, Java appelle `actionPerformed`. `e.getSource()` indique quel bouton a été cliqué.

## Le programme principal

```java
package controleur;

import vue.VueConnexion;

public class OrangeEvent {
    public static void main(String[] args) {
        new VueConnexion();
    }
}
```

## Exercices

1. Écris la `VueGenerale` qui s'ouvre après la connexion, avec des boutons pour gérer les clients, les téléphones et les interventions.
2. Ajoute au modèle `insertClient(Client c)` avec un `PreparedStatement` et `executeUpdate()`.
3. Affiche la liste des clients dans un `JTable` alimenté par un `SELECT`.
4. Stocke les mots de passe des techniciens hachés avec SHA-256 (`MessageDigest`) ou BCrypt, et adapte le contrôleur.

## QCM

```qcm
? Qu'est-ce qu'un client lourd ?
+ Une application installée sur le poste, avec sa propre interface
- Un site web lourd à charger
- Un serveur de base de données
- Un navigateur
> Il s'oppose au client léger, qui s'utilise dans un navigateur.

? Quel est le rôle de JDBC ?
- Dessiner les fenêtres
+ Permettre à Java de dialoguer avec une base de données
- Compiler le code Java
- Héberger l'application
> Il faut ajouter le pilote MySQL (connector J) au projet.

? Que remplace le ? dans "SELECT * FROM technicien WHERE email = ?" ?
- Une colonne
+ Un paramètre rempli avec setString
- Un caractère joker
- Une erreur de syntaxe
> Les paramètres empêchent l'injection SQL.

? Quelle méthode exécute un INSERT avec un PreparedStatement ?
- executeQuery()
+ executeUpdate()
- execute(SELECT)
- run()
> executeQuery() est réservée aux SELECT et renvoie un ResultSet.

? Que renvoie unRes.next() quand il n'y a plus de ligne ?
- null
+ false
- -1
- Une exception
> next() avance d'une ligne et renvoie true tant qu'il en reste.

? Comment une fenêtre Swing réagit-elle au clic d'un bouton ?
- Avec onclick
+ Elle implémente ActionListener et Java appelle actionPerformed
- Avec une boucle qui surveille le bouton
- Avec un formulaire POST
> addActionListener(this) inscrit la fenêtre comme écouteur du bouton.

? Dans l'architecture MVC, où place-t-on la vérification du format de l'e-mail ?
- Dans la base de données
- Dans la classe BDD
+ Dans le contrôleur
- Dans le pilote JDBC
> Le contrôleur vérifie les données avant d'appeler le modèle.
```
