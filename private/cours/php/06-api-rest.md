---
title: Créer une API REST en PHP
summary: Concevoir une API REST qui renvoie du JSON : routes, verbes HTTP, codes de statut, validation, authentification par jeton et test avec un client HTTP.
level: avance
---
## Qu'est-ce qu'une API REST ?

Une **API** permet à des programmes de communiquer. Une API **REST** utilise le protocole HTTP : des **ressources** identifiées par des URL, manipulées avec les **verbes HTTP**, et des données échangées en **JSON**.

Une même API peut servir un site JavaScript, une application mobile ou une autre application métier.

| Verbe | URL | Action | Code de succès |
|---|---|---|---|
| `GET` | `/api/produits` | lister | 200 |
| `GET` | `/api/produits/4` | lire un produit | 200 (404 si absent) |
| `POST` | `/api/produits` | créer | 201 |
| `PUT` | `/api/produits/4` | remplacer | 200 |
| `PATCH` | `/api/produits/4` | modifier partiellement | 200 |
| `DELETE` | `/api/produits/4` | supprimer | 204 |

## Les codes de statut HTTP

| Code | Signification |
|---|---|
| 200 OK | succès |
| 201 Created | ressource créée |
| 204 No Content | succès sans contenu |
| 400 Bad Request | données invalides |
| 401 Unauthorized | non authentifié |
| 403 Forbidden | authentifié mais pas autorisé |
| 404 Not Found | ressource inexistante |
| 405 Method Not Allowed | verbe non géré |
| 500 Internal Server Error | erreur côté serveur |

## Le point d'entrée

Avec Apache, un fichier `.htaccess` redirige toutes les URL vers `api.php` :

```text
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteRule ^api/(.*)$ api.php?chemin=$1 [QSA,L]
```

```php
<?php
// api.php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

require 'config.php';   // crée $pdo

function repondre(int $code, mixed $donnees = null): never
{
    http_response_code($code);
    if ($donnees !== null) {
        echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    }
    exit;
}

$methode = $_SERVER['REQUEST_METHOD'];
$segments = explode('/', trim($_GET['chemin'] ?? '', '/'));
$ressource = $segments[0] ?? '';
$id = isset($segments[1]) ? (int) $segments[1] : null;

if ($ressource !== 'produits') {
    repondre(404, ['erreur' => 'Ressource inconnue']);
}
```

## Les actions

```php
// Lecture du corps JSON envoyé par le client
$corps = json_decode(file_get_contents('php://input'), true) ?? [];

switch ($methode) {
    case 'GET':
        if ($id === null) {
            $produits = $pdo->query('SELECT id, libelle, prix, stock FROM produit')->fetchAll();
            repondre(200, $produits);
        }
        $stmt = $pdo->prepare('SELECT id, libelle, prix, stock FROM produit WHERE id = ?');
        $stmt->execute([$id]);
        $produit = $stmt->fetch();
        $produit ? repondre(200, $produit) : repondre(404, ['erreur' => 'Produit introuvable']);

    case 'POST':
        $erreurs = valider($corps);
        if ($erreurs) {
            repondre(400, ['erreurs' => $erreurs]);
        }
        $stmt = $pdo->prepare('INSERT INTO produit (libelle, prix, stock) VALUES (?, ?, ?)');
        $stmt->execute([$corps['libelle'], $corps['prix'], $corps['stock'] ?? 0]);
        repondre(201, ['id' => (int) $pdo->lastInsertId()] + $corps);

    case 'DELETE':
        $stmt = $pdo->prepare('DELETE FROM produit WHERE id = ?');
        $stmt->execute([$id]);
        $stmt->rowCount() ? repondre(204) : repondre(404, ['erreur' => 'Produit introuvable']);

    default:
        header('Allow: GET, POST, DELETE');
        repondre(405, ['erreur' => 'Méthode non autorisée']);
}

function valider(array $d): array
{
    $erreurs = [];
    if (empty($d['libelle']) || !is_string($d['libelle'])) {
        $erreurs['libelle'] = 'Libellé obligatoire';
    }
    if (!isset($d['prix']) || !is_numeric($d['prix']) || $d['prix'] < 0) {
        $erreurs['prix'] = 'Prix invalide';
    }
    return $erreurs;
}
```

## Authentification par jeton

Une API n'utilise généralement pas de session : le client envoie un **jeton** à chaque requête dans l'en-tête `Authorization`.

```php
$entete = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (!preg_match('/^Bearer\s+(\S+)$/', $entete, $m)) {
    repondre(401, ['erreur' => 'Jeton manquant']);
}
$stmt = $pdo->prepare('SELECT id_utilisateur FROM api_token WHERE token_hash = ? AND expire_le > NOW()');
$stmt->execute([hash('sha256', $m[1])]);
$idUtilisateur = $stmt->fetchColumn() ?: repondre(401, ['erreur' => 'Jeton invalide']);
```

> **Attention** : on stocke en base le **hash** du jeton, comme pour un mot de passe. Les jetons voyagent uniquement en **HTTPS**. Les standards du marché sont OAuth 2 et les jetons JWT.

## Consommer l'API

En JavaScript :

```javascript
const rep = await fetch("/api/produits", {
  method: "POST",
  headers: { "Content-Type": "application/json", Authorization: "Bearer " + jeton },
  body: JSON.stringify({ libelle: "Clé USB 64 Go", prix: 12.9, stock: 40 }),
});
console.log(rep.status, await rep.json());
```

En ligne de commande avec curl :

```bash
curl -X GET http://localhost:8888/boutique/api/produits
curl -X DELETE http://localhost:8888/boutique/api/produits/4 -H "Authorization: Bearer abc123"
```

> **Astuce** : des outils comme **Postman**, **Insomnia** ou l'extension **Thunder Client** de VS Code permettent de tester une API sans écrire de code.

## CORS

Si l'API et le site sont sur des domaines différents, le navigateur bloque les appels sauf si l'API l'autorise :

```php
header('Access-Control-Allow-Origin: https://mon-front.fr');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    repondre(204);
}
```

## Exercice

1. Ajoute la gestion de `PUT /api/produits/{id}` avec validation.
2. Ajoute un filtre `GET /api/produits?categorie=Écrans&tri=prix`.
3. Documente ton API dans un tableau (URL, verbe, paramètres, exemple de réponse) : c'est une excellente pièce pour ton portfolio E5.

## QCM

```qcm
? Quel verbe HTTP utilise-t-on pour créer une ressource dans une API REST ?
- GET
+ POST
- DELETE
- HEAD
> GET lit, POST crée, PUT/PATCH modifient, DELETE supprime.

? Quel code HTTP renvoyer après la création réussie d'une ressource ?
- 200
+ 201
- 204
- 302
> 201 Created ; 204 No Content convient après une suppression.

? Quel code renvoyer quand les données envoyées sont invalides ?
- 200
+ 400
- 404
- 500
> 400 Bad Request : c'est le client qui doit corriger sa requête.

? Comment un client envoie-t-il généralement son jeton d'authentification à une API ?
- Dans l'URL (?token=…)
+ Dans l'en-tête Authorization: Bearer …
- Dans un champ caché HTML
- Dans le nom de domaine
> Un jeton dans l'URL finit dans les journaux et l'historique du navigateur.

? Comment lire le corps JSON d'une requête en PHP ?
- $_POST['json']
+ json_decode(file_get_contents('php://input'), true)
- $_GET['body']
- $_SERVER['JSON']
> $_POST n'est rempli que pour les formulaires classiques, pas pour un corps JSON.
```
