---
title: PDO, base de données et sécurité
summary: Se connecter à MySQL avec PDO, faire un CRUD avec des requêtes préparées, hacher les mots de passe et se protéger des injections SQL et du CSRF.
level: intermediaire
---
## Se connecter avec PDO

PDO (*PHP Data Objects*) est l'interface standard pour parler à une base de données.

```php
<?php
$dsn = 'mysql:host=localhost;port=8889;dbname=gsb;charset=utf8mb4';
try {
    $pdo = new PDO($dsn, 'root', 'root', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,       // les erreurs lèvent une exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,  // résultats en tableaux associatifs
    ]);
} catch (PDOException $e) {
    die('Connexion impossible');   // ne jamais afficher $e->getMessage() en production
}
```

> **Astuce** : sous MAMP le port MySQL est souvent `8889` et le mot de passe `root`. Sous XAMPP/WAMP : port `3306`, mot de passe vide.

## L'injection SQL

```php
// DANGEREUX
$sql = "SELECT * FROM users WHERE login = '" . $_POST['login'] . "'";
```

Si l'utilisateur tape `' OR '1'='1`, la requête devient `... WHERE login = '' OR '1'='1'` : elle renvoie **tous** les utilisateurs. Pire, il peut lire ou supprimer n'importe quelle table.

**Solution : les requêtes préparées.** Les données ne sont jamais mélangées au code SQL.

```php
$stmt = $pdo->prepare('SELECT * FROM users WHERE login = ?');
$stmt->execute([$_POST['login']]);
$user = $stmt->fetch();      // une ligne, ou false
```

## CRUD complet

```php
// CREATE
$stmt = $pdo->prepare('INSERT INTO visiteur (nom, prenom, ville) VALUES (:nom, :prenom, :ville)');
$stmt->execute(['nom' => $nom, 'prenom' => $prenom, 'ville' => $ville]);
$id = $pdo->lastInsertId();

// READ (plusieurs lignes)
$stmt = $pdo->prepare('SELECT * FROM visiteur WHERE ville = ? ORDER BY nom');
$stmt->execute([$ville]);
foreach ($stmt->fetchAll() as $v) {
    echo htmlspecialchars($v['nom']);
}

// UPDATE
$pdo->prepare('UPDATE visiteur SET ville = ? WHERE id = ?')->execute([$ville, $id]);

// DELETE
$pdo->prepare('DELETE FROM visiteur WHERE id = ?')->execute([$id]);
```

| Méthode | Retour |
|---|---|
| `fetch()` | la ligne suivante (ou `false`) |
| `fetchAll()` | toutes les lignes |
| `fetchColumn()` | la première colonne de la ligne suivante (pratique pour `COUNT(*)`) |
| `rowCount()` | nombre de lignes modifiées |

## Les mots de passe

On ne stocke **jamais** un mot de passe en clair, ni en MD5/SHA1 (trop rapides, cassables).

```php
// Inscription
$hash = password_hash($motDePasse, PASSWORD_DEFAULT);   // bcrypt + sel automatique

// Connexion
$stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
$stmt->execute([$email]);
$user = $stmt->fetch();
if ($user && password_verify($motDePasse, $user['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
}
```

## La faille CSRF

Un site malveillant peut faire soumettre un formulaire à ton site par un utilisateur connecté (ex. : supprimer son compte). Parade : un **jeton** aléatoire stocké en session et vérifié à chaque POST.

```php
// Génération
$_SESSION['csrf'] ??= bin2hex(random_bytes(32));
echo '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';

// Vérification
if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) {
    http_response_code(403);
    exit('Requête refusée');
}
```

## Récapitulatif sécurité (à connaître pour l'E5/E6)

| Menace | Parade |
|---|---|
| Injection SQL | requêtes préparées |
| XSS | `htmlspecialchars` à l'affichage |
| CSRF | jeton dans les formulaires |
| Vol de mots de passe | `password_hash` / `password_verify` |
| Fixation de session | `session_regenerate_id(true)` à la connexion |
| Accès non autorisé | vérifier les droits **côté serveur** sur chaque page |
| Upload malveillant | vérifier le type MIME, renommer le fichier, interdire l'exécution du dossier |

## QCM

```qcm
? Quelle est la protection contre l'injection SQL ?
- htmlspecialchars()
+ Les requêtes préparées
- Masquer les erreurs
- Le chiffrement HTTPS
> Avec prepare() et execute(), les données ne sont jamais interprétées comme du SQL.

? Quelle méthode PDO récupère une seule valeur, par exemple le résultat d'un COUNT(*) ?
- fetchAll()
- rowCount()
+ fetchColumn()
- lastInsertId()
> fetchColumn() renvoie la première colonne de la ligne suivante.

? Comment stocker un mot de passe en PHP ?
- md5($mdp)
- sha1($mdp)
+ password_hash($mdp, PASSWORD_DEFAULT)
- base64_encode($mdp)
> password_hash utilise bcrypt avec un sel aléatoire ; on vérifie avec password_verify().

? À quoi sert un jeton CSRF dans un formulaire ?
+ À vérifier que la requête vient bien d'un formulaire du site
- À chiffrer les données du formulaire
- À limiter la taille des champs
- À remplacer la session
> Un site tiers ne connaît pas le jeton aléatoire stocké en session.

? Quelle option PDO fait lever une exception en cas d'erreur SQL ?
- PDO::FETCH_ASSOC
+ PDO::ERRMODE_EXCEPTION (attribut ATTR_ERRMODE)
- PDO::ATTR_PERSISTENT
- PDO::PARAM_STR
> Sans elle, certaines erreurs passent silencieusement.
```
