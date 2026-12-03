<?php
// Point d'entrée unique du site : index.php?page=...
// 1. le contrôleur de la page traite le formulaire éventuel et prépare les données ;
// 2. la vue les affiche entre view/layout/header.php et view/layout/footer.php.

require __DIR__ . '/private/fonctions.php';
date_default_timezone_set('Europe/Paris');
ob_start();

// page => [contrôleur (controller/<nom>Controller.php), méthode]
$routes = [
    'accueil'       => ['accueil', 'index'],
    'cours'         => ['cours', 'liste'],
    'matiere'       => ['cours', 'matiere'],
    'lecon'         => ['cours', 'lecon'],
    'publier'       => ['cours', 'publier'],
    'telecharger'   => ['cours', 'telecharger'],
    'apercu'        => ['cours', 'apercu'],
    'forum'         => ['forum', 'liste'],
    'sujet'         => ['forum', 'sujet'],
    'nouveau_sujet' => ['forum', 'nouveau'],
    'connexion'     => ['utilisateur', 'connexion'],
    'inscription'   => ['utilisateur', 'inscription'],
    'deconnexion'   => ['utilisateur', 'deconnexion'],
    'profil'        => ['utilisateur', 'profil'],
    'recherche'     => ['recherche', 'index'],
    'qcm_score'     => ['qcm', 'score'],
    'aide_qcm'      => ['qcm', 'aide'],
];

$page = $_GET['page'] ?? 'accueil';

if (isset($routes[$page])) {
    [$nom, $methode] = $routes[$page];
    require_once __DIR__ . '/controller/' . $nom . 'Controller.php';
    $classe = ucfirst($nom) . 'Controller';
    $controleur = new $classe($bdd);
    $affichage = $controleur->$methode();
} else {
    $affichage = introuvable();
}

afficher($affichage, $page);

// Résultat d'un contrôleur : la vue à inclure, le titre de l'onglet et les variables de la vue
function vue($fichier, $titre, $donnees = [])
{
    return ['vue' => $fichier, 'titre' => $titre, 'donnees' => $donnees];
}

function introuvable()
{
    http_response_code(404);
    return vue('erreur/404', 'Page introuvable');
}

function afficher($affichage, $page)
{
    extract($affichage['donnees']);
    $pageTitle = $affichage['titre'];
    require __DIR__ . '/view/layout/composants.php';
    include __DIR__ . '/view/layout/header.php';
    include __DIR__ . '/view/' . $affichage['vue'] . '.php';
    include __DIR__ . '/view/layout/footer.php';
}
