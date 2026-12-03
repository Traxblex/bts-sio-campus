<?php
// Fonctions communes à tout le site : session, sécurité, utilisateur connecté, affichage.

require_once __DIR__ . '/bdd.php';
require_once __DIR__ . '/markdown.php';
require_once __DIR__ . '/../model/UtilisateurModel.php';
require_once __DIR__ . '/../model/MatiereModel.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

/* ---------- Généraux ---------- */

function e($texte)
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}

function redirect($url): never
{
    header('Location: ' . $url);
    exit;
}

function flash($type, $message)
{
    $_SESSION['flash'][] = [$type, $message];
}

function lire_flashs()
{
    $flashs = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashs;
}

function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/* ---------- Jeton CSRF (tous les formulaires POST) ---------- */

function csrf_token()
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field()
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function check_csrf()
{
    if (!hash_equals(csrf_token(), $_POST['csrf'] ?? '')) {
        http_response_code(400);
        exit('Le jeton de sécurité est invalide. Recharge la page et réessaie.');
    }
}

/* ---------- Utilisateur connecté ---------- */

function current_user()
{
    static $utilisateur = false;
    if ($utilisateur === false) {
        $utilisateur = null;
        if (!empty($_SESSION['uid'])) {
            $model = new UtilisateurModel(bdd());
            $utilisateur = $model->parId((int) $_SESSION['uid']);
        }
    }
    return $utilisateur;
}

function require_login()
{
    $u = current_user();
    if (!$u) {
        flash('info', 'Connecte-toi pour accéder à cette page.');
        redirect('index.php?page=connexion&next=' . urlencode($_SERVER['REQUEST_URI']));
    }
    return $u;
}

function can_edit($idProprietaire)
{
    $u = current_user();
    return $u && ($u['id'] === (int) $idProprietaire || $u['role'] === 'admin');
}

// Après connexion, on ne revient que sur une page du site (index.php?page=...)
function safe_next($next)
{
    if (!$next || preg_match('#^\s*([a-z]+:|//|\\\\)#i', $next)) {
        return 'index.php';
    }
    $fichier = basename(parse_url($next, PHP_URL_PATH) ?? '');
    $requete = parse_url($next, PHP_URL_QUERY);
    if ($fichier !== 'index.php') {
        return 'index.php';
    }
    return 'index.php' . ($requete ? '?' . $requete : '');
}

/* ---------- Affichage ---------- */

function level_label($niveau)
{
    return ['debutant' => 'débutant', 'intermediaire' => 'intermédiaire', 'avance' => 'avancé'][$niveau] ?? $niveau;
}

function time_ago($date)
{
    $ecart = time() - strtotime($date);
    return match (true) {
        $ecart < 60 => 'à l’instant',
        $ecart < 3600 => 'il y a ' . floor($ecart / 60) . ' min',
        $ecart < 86400 => 'il y a ' . floor($ecart / 3600) . ' h',
        $ecart < 86400 * 30 => 'il y a ' . floor($ecart / 86400) . ' j',
        default => 'le ' . date('d/m/Y', strtotime($date)),
    };
}

function reading_time($texte)
{
    return max(1, (int) round(str_word_count(strip_tags($texte)) / 200));
}

function pluriel($nombre, $mot, $motPluriel = null)
{
    return $nombre . ' ' . ($nombre > 1 ? ($motPluriel ?? $mot . 's') : $mot);
}
