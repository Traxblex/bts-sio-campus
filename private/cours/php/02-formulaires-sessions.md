---
title: Formulaires, superglobales et sessions
summary: Récupérer des données avec $_GET et $_POST, les valider, se protéger des failles XSS et garder un utilisateur connecté avec les sessions.
level: debutant
---
## Les superglobales

PHP fournit des tableaux disponibles partout :

| Variable | Contenu |
|---|---|
| `$_GET` | paramètres de l'URL (`page.php?id=4`) |
| `$_POST` | données envoyées par un formulaire `method="post"` |
| `$_SESSION` | données conservées entre les pages pour un visiteur |
| `$_COOKIE` | cookies envoyés par le navigateur |
| `$_FILES` | fichiers envoyés (upload) |
| `$_SERVER` | infos sur la requête (`REQUEST_METHOD`, `HTTP_USER_AGENT`…) |

## GET ou POST ?

- **GET** : les données sont dans l'URL. Pour **lire** (recherche, pagination, filtre). Peut être mis en favori.
- **POST** : les données sont dans le corps de la requête. Pour **modifier** (inscription, ajout, suppression).

## Un formulaire complet

```php
<?php
$erreurs = [];
$nom = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($nom === '') {
        $erreurs[] = 'Le nom est obligatoire.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail est invalide.";
    }
    if (!$erreurs) {
        // enregistrement en base, envoi de mail…
        header('Location: merci.php');   // redirection après POST (pattern PRG)
        exit;
    }
}
?>
<form method="post">
  <input name="nom" value="<?= htmlspecialchars($nom) ?>">
  <input name="email" type="email">
  <button>Envoyer</button>
</form>
<?php foreach ($erreurs as $e): ?>
  <p class="erreur"><?= htmlspecialchars($e) ?></p>
<?php endforeach; ?>
```

> **À retenir** : **ne jamais faire confiance aux données reçues**. On valide côté serveur même s'il y a déjà une validation HTML/JS (elle se contourne en 2 secondes).

## La faille XSS

Si on affiche directement une donnée saisie par un utilisateur, il peut injecter du JavaScript :

```php
// DANGEREUX : si nom = <script>vol_de_cookie()</script>
echo "Bonjour " . $_GET['nom'];

// CORRECT : les caractères spéciaux sont transformés (< devient &lt;)
echo "Bonjour " . htmlspecialchars($_GET['nom'], ENT_QUOTES, 'UTF-8');
```

> **Attention** : on échappe **au moment de l'affichage**, pas au moment de l'enregistrement en base.

## Les sessions

HTTP est **sans état** : le serveur oublie tout entre deux pages. La session stocke des données côté serveur, identifiées par un cookie `PHPSESSID`.

```php
<?php
session_start();                 // toujours en premier, avant tout affichage

// Connexion réussie
session_regenerate_id(true);     // évite la fixation de session
$_SESSION['user_id'] = 42;

// Sur une page protégée
if (empty($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit;
}

// Déconnexion
$_SESSION = [];
session_destroy();
```

## Cookies

```php
setcookie('theme', 'sombre', [
    'expires' => time() + 3600 * 24 * 30,
    'httponly' => true,     // inaccessible au JavaScript
    'samesite' => 'Lax',
]);
echo $_COOKIE['theme'] ?? 'clair';
```

> **Piège** : un cookie est stocké chez le client et **modifiable** par lui. Ne jamais y mettre un rôle (`admin=1`) ou un mot de passe.

## Exercice

Crée un mini-site avec : un formulaire de connexion (identifiants en dur pour l'instant), une page `espace.php` accessible uniquement connecté qui affiche « Bonjour *pseudo* », et un bouton de déconnexion.

## QCM

```qcm
? Quelle superglobale contient les données d'un formulaire envoyé avec method="post" ?
- $_GET
+ $_POST
- $_SESSION
- $_SERVER
> $_GET contient les paramètres de l'URL, $_POST le corps de la requête.

? Quelle fonction protège l'affichage contre la faille XSS ?
- addslashes()
+ htmlspecialchars()
- strip_tags() uniquement à l'enregistrement
- md5()
> Elle transforme `<` en `&lt;` etc. : le navigateur affiche le code au lieu de l'exécuter.

? Que faut-il appeler avant d'utiliser $_SESSION ?
+ session_start()
- session_open()
- setcookie()
- header('Session: on')
> session_start() doit être appelée avant tout affichage.

? Pourquoi appeler session_regenerate_id(true) après une connexion réussie ?
- Pour déconnecter l'utilisateur
+ Pour se protéger de la fixation de session
- Pour accélérer le site
- Pour vider le panier
> L'identifiant de session change : un identifiant connu d'un attaquant avant la connexion devient inutile.

? Quelles informations ne doit-on jamais stocker dans un cookie ?
+ Un mot de passe
+ Le rôle « admin » de l'utilisateur
- La langue préférée de l'interface
- Le thème clair ou sombre
> Un cookie est stocké chez le client et modifiable par lui.
```
