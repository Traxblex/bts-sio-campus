---
title: PDO, architecture MVC et injections SQL
summary: Se connecter à MySQL avec PDO, organiser une application en modèle, vue et contrôleur, comprendre une injection SQL sur un formulaire de connexion et s'en protéger avec des requêtes préparées et des mots de passe hachés.
level: avance
---
## Le TP : une page de connexion

On construit une page de connexion : l'utilisateur saisit son e-mail et son mot de passe, l'application cherche l'utilisateur dans la base et affiche un message de bienvenue.

```sql
CREATE DATABASE tp_auth;
USE tp_auth;
CREATE TABLE users (
    iduser INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    email VARCHAR(100) UNIQUE,
    mdp VARCHAR(255),
    role ENUM('ADMIN', 'USER'),
    PRIMARY KEY (iduser)
);
```

## L'architecture MVC

L'application est découpée en trois couches :

| Couche | Rôle | Fichier |
|---|---|---|
| **Modèle** | Exécute les requêtes SQL et renvoie les données. | `model/model.class.php` |
| **Vue** | Affiche le HTML (formulaires, résultats). | `view/view_connexion.php` |
| **Contrôleur** | Reçoit la demande, vérifie les données, appelle le modèle et choisit la vue. | `controler/controler.class.php` |

```text
TP_AUTH/
├── index.php
├── controler/controler.class.php
├── model/model.class.php
├── view/view_connexion.php
└── SQL/tp_auth.sql
```

Chaque couche a une seule responsabilité : on peut changer la présentation sans toucher au SQL, et inversement.

## Le modèle : la connexion PDO

**PDO** (PHP Data Objects) est la classe de PHP qui dialogue avec la base de données.

```php
<?php
class Model {
    private $unPDO;

    public function __construct() {
        $serveur = "localhost:8889";   // MAMP sur Mac ; 3306 avec XAMPP ou WAMP
        $bdd = "tp_auth";
        $user = "root";
        $mdp = "root";                 // mot de passe par défaut de MAMP ; vide avec XAMPP
        try {
            $this->unPDO = new PDO("mysql:host=$serveur;dbname=$bdd;charset=utf8mb4", $user, $mdp);
            $this->unPDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $exp) {
            exit("Erreur de connexion à la base : " . $exp->getMessage());
        }
    }
}
```

## La faille : une requête construite par concaténation

Une première version du modèle colle les saisies dans le texte de la requête :

```php
<?php
public function selectWhereUser($email, $mdp) {
    $requete = "SELECT * FROM users WHERE email = '" . $email . "' AND mdp = '" . $mdp . "';";
    $exec = $this->unPDO->prepare($requete);
    $exec->execute();
    return $exec->fetch();
}
```

Elle marche avec des saisies normales. Mais si un attaquant tape dans le champ e-mail :

```text
' OR 1=1 -- 
```

la requête envoyée à MySQL devient :

```sql
SELECT * FROM users WHERE email = '' OR 1=1 -- ' AND mdp = '...';
```

- l'apostrophe ferme la chaîne de l'e-mail ;
- `OR 1=1` rend la condition toujours vraie ;
- `-- ` (deux tirets suivis d'un espace) transforme la fin de la requête en commentaire : le test du mot de passe disparaît.

La requête renvoie le premier utilisateur de la table, souvent l'administrateur. C'est une **injection SQL** : un texte saisi dans un formulaire modifie la requête elle-même.

> **Attention** : appeler `prepare()` ne protège de rien si la requête a déjà été construite par concaténation. Ce qui protège, ce sont les **paramètres**.

## La protection : la requête paramétrée

On écrit la requête avec des marqueurs (`:email`, `:mdp`) et on envoie les valeurs **séparément**. MySQL les traite toujours comme des données, jamais comme du code SQL.

```php
<?php
public function selectWhereUser($email) {
    $requete = "SELECT * FROM users WHERE email = :email;";
    $donnees = array(":email" => $email);
    $exec = $this->unPDO->prepare($requete);
    $exec->execute($donnees);
    return $exec->fetch(PDO::FETCH_ASSOC);   // false si aucun utilisateur
}
```

Avec la même saisie `' OR 1=1 -- `, MySQL cherche un utilisateur dont l'e-mail est littéralement ce texte : il n'en trouve aucun.

## Ne pas stocker les mots de passe en clair

Dans le TP de départ, la colonne `mdp` contient les mots de passe en clair. Si la base fuite, tous les comptes sont exposés. On stocke une **empreinte** (un hachage) :

```php
<?php
// à l'inscription
$hash = password_hash($mdp, PASSWORD_DEFAULT);
// INSERT INTO users (..., mdp) VALUES (..., :hash)

// à la connexion
$unUser = $this->unModel->selectWhereUser($email);
if ($unUser && password_verify($mdp, $unUser['mdp'])) {
    // identifiants corrects
}
```

C'est pour cela que le modèle ci-dessus ne cherche plus que l'e-mail : on vérifie ensuite le mot de passe avec `password_verify`.

## Le contrôleur

```php
<?php
require_once("model/model.class.php");

class Controler {
    private $unModel;

    public function __construct() {
        $this->unModel = new Model();
    }

    public function connecter($email, $mdp) {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $mdp === "") {
            return null;
        }
        $unUser = $this->unModel->selectWhereUser($email);
        if ($unUser && password_verify($mdp, $unUser['mdp'])) {
            return $unUser;
        }
        return null;
    }
}
```

## La vue et la page principale

```php
<!-- view/view_connexion.php -->
<h2>Connexion</h2>
<form method="post">
    E-mail : <input type="email" name="email" required><br>
    Mot de passe : <input type="password" name="mdp" required><br>
    <input type="submit" name="valider" value="Se connecter">
</form>
```

```php
<?php
// index.php
session_start();
require_once("controler/controler.class.php");
$unControler = new Controler();

require_once("view/view_connexion.php");

if (isset($_POST['valider'])) {
    $unUser = $unControler->connecter($_POST['email'], $_POST['mdp']);
    if ($unUser === null) {
        echo "Identifiants incorrects.";
    } else {
        $_SESSION['iduser'] = $unUser['iduser'];
        $_SESSION['role'] = $unUser['role'];
        echo "Bienvenue " . htmlspecialchars($unUser['prenom'] . " " . $unUser['nom']);
    }
}
```

> **À retenir** : le message d'erreur reste le même (« identifiants incorrects ») que l'e-mail existe ou non. Un message différent indiquerait à un attaquant quels e-mails sont inscrits.

## Exercices

1. Ajoute une page d'inscription : formulaire, contrôle des champs dans le contrôleur, insertion avec une requête paramétrée et `password_hash`.
2. Ajoute une page réservée aux administrateurs : si `$_SESSION['role']` ne vaut pas `ADMIN`, redirige vers la connexion avec `header("Location: index.php")`.
3. Dans la première version (concaténation), essaie l'injection sur ta base locale, puis vérifie que la version paramétrée la bloque.
4. Bloque le compte pendant 5 minutes après 5 échecs de connexion : ajoute une colonne `nb_echecs` et une colonne `bloque_jusqua`.

## QCM

```qcm
? Quel est le rôle du modèle dans l'architecture MVC ?
+ Exécuter les requêtes SQL et renvoyer les données
- Afficher le HTML
- Recevoir les clics de l'utilisateur
- Mettre en forme la page avec du CSS
> La vue affiche, le contrôleur coordonne, le modèle accède aux données.

? Que permet la saisie ' OR 1=1 --  dans une requête construite par concaténation ?
- Rien, MySQL refuse la requête
+ De rendre la condition toujours vraie et d'ignorer le test du mot de passe
- De supprimer la table users
- D'afficher le mot de passe de l'administrateur en clair
> L'apostrophe ferme la chaîne, OR 1=1 est toujours vrai et -- commente la suite.

? Qu'est-ce qui protège réellement contre l'injection SQL ?
- L'appel à prepare() seul
- Un champ input de type email
+ Les paramètres (:email) dont les valeurs sont envoyées séparément de la requête
- Le chiffrement HTTPS
> Les valeurs sont traitées comme des données, jamais comme du code SQL.

? Comment stocker un mot de passe en base ?
- En clair
- Encodé en base64
+ Haché avec password_hash()
- Chiffré avec la clé dans le code
> On vérifie ensuite avec password_verify().

? Quel port MySQL utilise MAMP par défaut sur Mac ?
- 3306
+ 8889
- 8080
- 80
> XAMPP et WAMP utilisent en général 3306.

? Pourquoi afficher le même message d'erreur que l'e-mail existe ou non ?
- Pour simplifier le code
+ Pour ne pas révéler à un attaquant quels e-mails sont inscrits
- Parce que PDO ne sait pas faire la différence
- Pour accélérer la connexion
> Un message différent permettrait de deviner les comptes existants.
```
