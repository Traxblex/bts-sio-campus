---
title: Bootstrap : créer une interface responsive rapidement
summary: Utiliser le framework CSS Bootstrap 5 : grille, composants (navbar, cartes, formulaires, modales), utilitaires et personnalisation.
level: debutant
---
## Qu'est-ce que Bootstrap ?

**Bootstrap** est un framework CSS (et JS) qui fournit une **grille responsive** et des **composants** prêts à l'emploi : barre de navigation, boutons, formulaires, cartes, fenêtres modales… Idéal pour une application de gestion (back-office, projet GSB) quand le design n'est pas la priorité.

## Installation

La méthode la plus rapide est le CDN, dans le `<head>` et avant `</body>`.

```html
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GSB – Frais</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <!-- contenu -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
```

## La grille

La page est découpée en **12 colonnes**. On place les colonnes dans une `row`, elle-même dans un `container`.

```html
<div class="container">
  <div class="row">
    <div class="col-12 col-md-8">Contenu principal</div>
    <div class="col-12 col-md-4">Barre latérale</div>
  </div>
</div>
```

| Préfixe | À partir de | Appareil |
|---|---|---|
| `col-` | 0 px | téléphone |
| `col-sm-` | 576 px | grand téléphone |
| `col-md-` | 768 px | tablette |
| `col-lg-` | 992 px | ordinateur |
| `col-xl-` | 1200 px | grand écran |

Ici : sur mobile, les deux blocs prennent toute la largeur (12/12) ; à partir de la tablette, 8/12 et 4/12.

## Les composants essentiels

**Barre de navigation responsive** :

```html
<nav class="navbar navbar-expand-lg bg-primary" data-bs-theme="dark">
  <div class="container">
    <a class="navbar-brand" href="#">GSB</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="#">Mes fiches</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Déconnexion</a></li>
      </ul>
    </div>
  </div>
</nav>
```

**Cartes** :

```html
<div class="card shadow-sm">
  <div class="card-body">
    <h5 class="card-title">Fiche de mars</h5>
    <p class="card-text">Montant : 342,50 €</p>
    <span class="badge text-bg-success">Validée</span>
    <a href="#" class="btn btn-outline-primary btn-sm">Voir</a>
  </div>
</div>
```

**Formulaire** :

```html
<form class="row g-3">
  <div class="col-md-6">
    <label for="email" class="form-label">E-mail</label>
    <input type="email" class="form-control" id="email" required>
  </div>
  <div class="col-md-6">
    <label for="type" class="form-label">Type de frais</label>
    <select class="form-select" id="type">
      <option>Repas</option><option>Nuitée</option>
    </select>
  </div>
  <div class="col-12">
    <button class="btn btn-primary">Enregistrer</button>
  </div>
</form>
```

**Tableau** : `<table class="table table-striped table-hover">`.

**Alertes** : `<div class="alert alert-danger">Identifiants incorrects</div>`.

**Fenêtre modale** (confirmation de suppression) :

```html
<button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirm">Supprimer</button>

<div class="modal fade" id="confirm" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Confirmer</h5></div>
      <div class="modal-body">Supprimer cette fiche ?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
        <button class="btn btn-danger">Supprimer</button>
      </div>
    </div>
  </div>
</div>
```

## Les classes utilitaires

| Classe | Effet |
|---|---|
| `mt-3`, `mb-0`, `p-4`, `px-2` | marges (m) et espacements (p) : t, b, s (start), e (end), x, y ; de 0 à 5 |
| `d-flex`, `justify-content-between`, `align-items-center`, `gap-2` | Flexbox |
| `d-none d-md-block` | caché sur mobile, visible dès la tablette |
| `text-center`, `text-muted`, `fw-bold` | texte |
| `bg-light`, `text-bg-warning` | couleurs |
| `rounded`, `shadow`, `border` | décoration |
| `w-100` | largeur 100 % |

## Personnaliser

Ajoute ta propre feuille **après** celle de Bootstrap et surcharge les variables CSS :

```css
:root {
  --bs-primary: #0d6e6e;
  --bs-primary-rgb: 13, 110, 110;
  --bs-border-radius: .75rem;
}
```

> **Attention** : un site « 100 % Bootstrap par défaut » se reconnaît immédiatement. Pour ton portfolio, personnalise au moins les couleurs, la typographie et les espacements.

## Exercice

Reproduis avec Bootstrap la page « Mes fiches de frais » : barre de navigation, filtre par mois (formulaire en ligne), tableau des fiches avec un badge coloré selon l'état, et un bouton qui ouvre une modale de confirmation de suppression.

## QCM

```qcm
? Sur combien de colonnes repose la grille de Bootstrap ?
- 10
+ 12
- 16
- 24
> 12 est divisible par 2, 3, 4 et 6 : pratique pour toutes les répartitions.

? Que signifie la classe col-12 col-md-6 ?
+ Pleine largeur sur mobile, moitié de largeur à partir de la tablette
- 12 colonnes sur tablette, 6 sur mobile
- Une marge de 12 pixels
- Une colonne de 6 pixels
> Le préfixe md s'applique à partir de 768 px.

? Où doit-on placer sa feuille CSS personnalisée par rapport à celle de Bootstrap ?
- Avant
+ Après
- Dans le même fichier obligatoirement
- Ce n'est pas possible
> À spécificité égale, la dernière règle déclarée l'emporte.

? Quelle classe ajoute une marge en haut ?
+ mt-3
- p-3
- mb-3
- px-3
> m = margin, t = top ; p = padding ; b = bottom ; x = gauche et droite.

? Quel fichier JavaScript faut-il charger pour faire fonctionner les modales et le menu repliable ?
- jquery.js obligatoirement
+ bootstrap.bundle.min.js
- bootstrap.min.css
- popper.css
> Depuis Bootstrap 5, jQuery n'est plus nécessaire ; le bundle inclut Popper.
```
