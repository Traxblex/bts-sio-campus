---
title: Sécurité des applications web : le Top 10 OWASP
summary: Les vulnérabilités web les plus critiques (contrôle d'accès, injections, XSS, authentification, configuration…), comment les exploiter en théorie et surtout comment les corriger en PHP.
level: avance
---
## L'OWASP et son Top 10

L'**OWASP** (*Open Worldwide Application Security Project*) est une fondation qui publie des ressources libres sur la sécurité des applications. Son **Top 10** classe les risques les plus critiques des applications web. C'est la référence du bloc « cybersécurité » des deux options du BTS SIO.

| # | Catégorie (OWASP 2021) | En résumé |
|---|---|---|
| A01 | Contrôle d'accès défaillant | accéder à des données ou fonctions sans en avoir le droit |
| A02 | Défaillances cryptographiques | données sensibles mal protégées |
| A03 | Injections | SQL, commandes, XSS… |
| A04 | Conception non sécurisée | la sécurité n'a pas été pensée dès le départ |
| A05 | Mauvaise configuration | erreurs affichées, comptes par défaut, fichiers exposés |
| A06 | Composants vulnérables et obsolètes | bibliothèques non mises à jour |
| A07 | Identification et authentification défaillantes | sessions, mots de passe, force brute |
| A08 | Manque d'intégrité des données et du logiciel | mises à jour ou dépendances non vérifiées |
| A09 | Journalisation et surveillance insuffisantes | attaque invisible |
| A10 | Falsification de requête côté serveur (SSRF) | le serveur appelle une URL choisie par l'attaquant |

## A01 — Contrôle d'accès défaillant

```php
// VULNÉRABLE : n'importe quel utilisateur connecté peut voir la facture d'un autre
// en changeant seulement l'id dans l'URL : facture.php?id=1042
$stmt = $pdo->prepare('SELECT * FROM facture WHERE id = ?');
$stmt->execute([$_GET['id']]);
```

```php
// CORRIGÉ : on vérifie que la ressource appartient à l'utilisateur
$stmt = $pdo->prepare('SELECT * FROM facture WHERE id = ? AND id_client = ?');
$stmt->execute([$_GET['id'], $_SESSION['user_id']]);
$facture = $stmt->fetch() ?: exit(http_response_code(404));
```

> **À retenir** : chaque page et chaque action doit vérifier **côté serveur** que l'utilisateur est connecté **et** qu'il a le droit d'agir sur **cette** ressource. Masquer un bouton dans l'interface ne protège rien.

## A03 — Injections

**Injection SQL** : voir le cours PDO. La parade est la **requête préparée**.

```php
// VULNÉRABLE
$pdo->query("SELECT * FROM user WHERE login = '$login' AND mdp = '$mdp'");
// login = admin' --   → la vérification du mot de passe est mise en commentaire

// CORRIGÉ
$stmt = $pdo->prepare('SELECT id, mdp_hash FROM user WHERE login = ?');
$stmt->execute([$login]);
```

**XSS** (*Cross-Site Scripting*) : injecter du JavaScript qui s'exécutera chez les autres visiteurs (vol de session, faux formulaire).

```php
// VULNÉRABLE (XSS stockée : le commentaire est enregistré puis affiché à tous)
echo "<p>{$commentaire['texte']}</p>";

// CORRIGÉ
echo '<p>' . htmlspecialchars($commentaire['texte'], ENT_QUOTES, 'UTF-8') . '</p>';
```

Protection complémentaire : l'en-tête **Content-Security-Policy** limite les scripts que le navigateur accepte d'exécuter.

**Injection de commande** :

```php
// VULNÉRABLE : host = "8.8.8.8; cat /etc/passwd"
system("ping -c 1 " . $_GET['host']);

// CORRIGÉ : validation stricte + échappement
if (!filter_var($_GET['host'], FILTER_VALIDATE_IP)) exit('Adresse invalide');
system('ping -c 1 ' . escapeshellarg($_GET['host']));
```

## A07 — Authentification et sessions

- Hacher les mots de passe avec `password_hash()` ; vérifier avec `password_verify()`.
- Limiter les tentatives (blocage temporaire, CAPTCHA après plusieurs échecs).
- `session_regenerate_id(true)` à la connexion (contre la **fixation de session**).
- Cookies de session `HttpOnly`, `Secure`, `SameSite=Lax`.
- Messages d'erreur neutres (« identifiants incorrects », sans dire si c'est le login ou le mot de passe).
- Proposer la MFA pour les comptes sensibles.

## La faille CSRF

L'attaquant fait exécuter une action à un utilisateur connecté, depuis un autre site (formulaire caché qui envoie `supprimer_compte.php`). Parade : **jeton anti-CSRF** dans chaque formulaire, vérifié côté serveur, et cookies `SameSite`.

## A05 — Mauvaise configuration

- `display_errors = Off` en production (les erreurs donnent des informations à l'attaquant) ; journaliser à la place.
- Pas de fichiers sensibles accessibles : `.env`, `.git/`, sauvegardes `.sql`, `phpinfo.php`.
- Changer les identifiants par défaut (phpMyAdmin, CMS, bases de données).
- En-têtes de sécurité : `Strict-Transport-Security`, `X-Content-Type-Options`, `Content-Security-Policy`.

## A06 — Composants vulnérables

Une application moderne contient des dizaines de dépendances. Il faut :

- les **inventorier** (`composer.json`, `package.json`) ;
- les **auditer** : `composer audit`, `npm audit` ;
- les **mettre à jour** régulièrement et supprimer celles qui ne servent plus.

## Les fichiers envoyés (upload)

- vérifier le **type réel** (`mime_content_type`) et la taille, pas seulement l'extension ;
- **renommer** le fichier (nom aléatoire) ;
- le stocker **hors** de la racine web, ou dans un dossier où l'exécution de scripts est interdite ;
- le servir via un script qui contrôle les droits.

## A09 — Journalisation

Journaliser les **événements de sécurité** : connexions réussies et échouées, changements de mot de passe, actions d'administration, erreurs d'accès. Sans journaux, une intrusion passe inaperçue et l'enquête est impossible. Attention à ne **jamais** journaliser de mot de passe ni de donnée sensible.

## La démarche de développement sécurisé

- **Penser la sécurité dès la conception** (*security by design*) : quelles données, quels rôles, quelles menaces ?
- Ne jamais faire confiance aux entrées : **valider** (liste blanche), **échapper** à la sortie.
- Revue de code, tests de sécurité, outils d'analyse (SonarQube, PHPStan).
- Tests d'intrusion avant la mise en production (avec autorisation !).

## QCM

```qcm
? En changeant `id=12` en `id=13` dans l'URL, un client voit la commande d'un autre client. Quelle catégorie OWASP est concernée ?
+ A01 – Contrôle d'accès défaillant
- A03 – Injection
- A06 – Composants vulnérables
- A10 – SSRF
> L'application ne vérifie pas que la ressource appartient à l'utilisateur connecté. On parle aussi d'IDOR (référence directe non sécurisée à un objet).

? Quelle est la protection efficace contre l'injection SQL en PHP ?
- Masquer les erreurs SQL
- Vérifier la longueur des champs
+ Utiliser des requêtes préparées
- Utiliser HTTPS
> Les données sont envoyées séparément de la requête et ne peuvent jamais être interprétées comme du SQL.

? Quelles mesures protègent contre la faille XSS ?
+ Échapper les données à l'affichage avec htmlspecialchars
+ Définir un en-tête Content-Security-Policy
- Utiliser des requêtes préparées
- Hacher les mots de passe
> Les requêtes préparées protègent contre l'injection SQL, pas contre le XSS, qui se produit à l'affichage.

? Pourquoi désactiver `display_errors` en production ?
- Pour accélérer le site
+ Parce que les messages d'erreur révèlent des informations utiles à un attaquant
- Parce que PHP plante sinon
- Pour respecter le RGPD
> Chemins de fichiers, requêtes SQL, versions : autant d'indices pour préparer une attaque. On journalise les erreurs à la place.

? À quoi sert un jeton anti-CSRF ?
- À chiffrer le mot de passe
+ À vérifier qu'un formulaire envoyé provient bien du site lui-même
- À limiter le nombre de connexions
- À empêcher le XSS
> Un site malveillant ne peut pas connaître ce jeton aléatoire stocké dans la session de l'utilisateur.

? Quelles règles appliquer à l'envoi de fichiers par les utilisateurs ?
+ Vérifier le type réel du fichier et sa taille
+ Renommer le fichier avec un nom aléatoire
+ Interdire l'exécution de scripts dans le dossier de stockage
- Garder le nom d'origine pour faciliter le classement
> Sinon, un attaquant pourrait envoyer un fichier .php et l'exécuter sur le serveur.
```
