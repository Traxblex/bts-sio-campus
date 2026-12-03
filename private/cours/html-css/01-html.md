---
title: HTML5 : structure et balises sémantiques
summary: Squelette d'une page, balises essentielles, sémantique, liens, images, tableaux, formulaires et accessibilité.
level: debutant
---
## Le squelette d'une page

```html
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon portfolio BTS SIO</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>Bonjour !</h1>
</body>
</html>
```

- `<head>` : informations sur la page (titre de l'onglet, encodage, CSS…), non affichées.
- `<body>` : le contenu visible.
- La balise `meta viewport` est **indispensable** pour que le site s'affiche bien sur mobile.

## Balises de texte

| Balise | Rôle |
|---|---|
| `<h1>` à `<h6>` | titres (un seul `h1` par page) |
| `<p>` | paragraphe |
| `<strong>` / `<em>` | importance / emphase |
| `<ul>`, `<ol>`, `<li>` | listes à puces / numérotées |
| `<a href="...">` | lien |
| `<img src="..." alt="...">` | image (le `alt` est obligatoire) |
| `<br>` | saut de ligne (à éviter pour la mise en page) |

## La sémantique

On choisit une balise pour **ce que le contenu est**, pas pour son apparence (ça, c'est le rôle du CSS).

```html
<header>
  <nav>
    <a href="index.html">Accueil</a>
    <a href="projets.html">Projets</a>
  </nav>
</header>
<main>
  <article>
    <h2>Projet GSB : application de frais</h2>
    <p>Réalisé en PHP / MySQL…</p>
  </article>
  <aside>Compétences mobilisées</aside>
</main>
<footer>© 2026 — Mon nom</footer>
```

> **À retenir** : une bonne sémantique aide le référencement (SEO), les lecteurs d'écran (accessibilité) et la lisibilité du code.

## Liens et images

```html
<a href="https://www.php.net" target="_blank" rel="noopener">Documentation PHP</a>
<a href="#contact">Aller à la section contact</a>
<a href="mailto:contact@exemple.fr">M'écrire</a>

<img src="img/logo.png" alt="Logo de l'entreprise GSB" width="200">
```

## Tableaux

```html
<table>
  <caption>Notes du semestre</caption>
  <thead>
    <tr><th>Matière</th><th>Note</th></tr>
  </thead>
  <tbody>
    <tr><td>Maths</td><td>14</td></tr>
    <tr><td>Anglais</td><td>16</td></tr>
  </tbody>
</table>
```

Les tableaux servent à présenter des **données tabulaires**, jamais à faire la mise en page.

## Formulaires

```html
<form action="inscription.php" method="post">
  <label for="email">E-mail</label>
  <input type="email" id="email" name="email" required>

  <label for="mdp">Mot de passe</label>
  <input type="password" id="mdp" name="mdp" minlength="8" required>

  <label for="option">Option</label>
  <select id="option" name="option">
    <option value="SLAM">SLAM</option>
    <option value="SISR">SISR</option>
  </select>

  <label><input type="checkbox" name="cgu" required> J'accepte les CGU</label>

  <button type="submit">S'inscrire</button>
</form>
```

- `name` : nom de la donnée envoyée au serveur (`$_POST['email']`).
- `id` + `<label for>` : relie le libellé au champ (clic sur le libellé = focus du champ).
- Types utiles : `text`, `email`, `password`, `number`, `date`, `tel`, `url`, `file`, `radio`, `checkbox`.

> **Attention** : `required`, `minlength`… ne protègent rien côté serveur, ils améliorent seulement le confort de l'utilisateur.

## Accessibilité (rappels)

- Texte alternatif `alt` sur toutes les images informatives.
- Un `label` pour chaque champ.
- Une hiérarchie de titres logique (h1 → h2 → h3).
- Contraste suffisant entre texte et fond.
- Le site doit être utilisable **au clavier** (touche Tab).

## Exercice

Réalise la page d'accueil de ton **portfolio E5** : en-tête avec navigation, une section présentation, une section « Mes projets » (3 articles), un formulaire de contact et un pied de page. Valide ton code sur validator.w3.org.

## QCM

```qcm
? Quelle balise meta est indispensable pour un affichage correct sur mobile ?
- <meta charset="utf-8">
+ <meta name="viewport" content="width=device-width, initial-scale=1">
- <meta name="description">
- <meta http-equiv="refresh">
> Sans elle, le téléphone affiche la page comme sur un écran d'ordinateur, en tout petit.

? Combien de balises h1 recommande-t-on par page ?
+ Une seule
- Deux
- Autant que de sections
- Aucune
> Le h1 donne le sujet principal de la page, puis on descend en h2, h3…

? Quelles balises sont sémantiques ?
+ <nav>
+ <article>
+ <footer>
- <div>
> div n'a pas de signification : c'est seulement un conteneur.

? À quoi sert l'attribut alt d'une image ?
- À changer sa taille
+ À fournir un texte alternatif (lecteurs d'écran, image non chargée)
- À ajouter un lien
- À afficher une infobulle obligatoire
> Il est indispensable pour l'accessibilité et utile au référencement.

? Quel attribut d'un champ de formulaire donne le nom de la donnée reçue en PHP ?
- id
+ name
- value
- for
> Le champ `name="email"` est lu avec `$_POST['email']`.
```
