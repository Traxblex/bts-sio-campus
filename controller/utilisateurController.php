<?php
include_once(__DIR__ . '/../model/CoursModel.php');
include_once(__DIR__ . '/../model/ForumModel.php');
include_once(__DIR__ . '/../model/QcmModel.php');

class UtilisateurController
{
    private $utilisateurs;
    private $cours;
    private $forum;
    private $qcm;

    public function __construct($bdd)
    {
        $this->utilisateurs = new UtilisateurModel($bdd);
        $this->cours = new CoursModel($bdd);
        $this->forum = new ForumModel($bdd);
        $this->qcm = new QcmModel($bdd);
    }

    // index.php?page=connexion
    public function connexion()
    {
        $next = safe_next($_GET['next'] ?? $_POST['next'] ?? null);
        if (current_user()) {
            redirect($next);
        }
        $erreur = '';
        $identifiant = '';

        if (is_post()) {
            check_csrf();
            $identifiant = trim($_POST['login'] ?? '');
            $id = $this->utilisateurs->verifier($identifiant, $_POST['password'] ?? '');
            if ($id) {
                session_regenerate_id(true);
                $_SESSION['uid'] = $id;
                flash('success', 'Tu es connecté à ton compte.');
                redirect($next);
            }
            $erreur = 'L’e-mail, le pseudo ou le mot de passe est incorrect.';
        }

        return vue('login/connexion', 'Connexion', [
            'next' => $next,
            'erreur' => $erreur,
            'identifiant' => $identifiant,
        ]);
    }

    // index.php?page=inscription
    public function inscription()
    {
        if (current_user()) {
            redirect('index.php');
        }
        $erreurs = [];
        $d = ['pseudo' => '', 'email' => '', 'option_sio' => ''];

        if (is_post()) {
            check_csrf();
            $d = [
                'pseudo' => trim($_POST['pseudo'] ?? ''),
                'email' => mb_strtolower(trim($_POST['email'] ?? '')),
                'option_sio' => in_array($_POST['option_sio'] ?? '', ['SLAM', 'SISR'], true) ? $_POST['option_sio'] : '',
            ];
            $mdp = $_POST['password'] ?? '';

            if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $d['pseudo'])) $erreurs[] = 'Le pseudo doit faire 3 à 30 caractères (lettres, chiffres, _ . -).';
            if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $erreurs[] = 'L’adresse e-mail n’est pas valide.';
            if (mb_strlen($mdp) < 8) $erreurs[] = 'Le mot de passe doit faire au moins 8 caractères.';
            if ($mdp !== ($_POST['password2'] ?? '')) $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
            if (!$erreurs) {
                $erreurs = $this->utilisateurs->doublons($d['pseudo'], $d['email']);
            }
            if (!$erreurs) {
                $id = $this->utilisateurs->creer($d['pseudo'], $d['email'], $mdp, $d['option_sio']);
                session_regenerate_id(true);
                $_SESSION['uid'] = $id;
                flash('success', 'Ton compte est créé, bienvenue sur ' . SITE_NAME . ', ' . $d['pseudo'] . '.');
                redirect('index.php');
            }
        }

        return vue('login/inscription', 'Inscription', ['erreurs' => $erreurs, 'd' => $d]);
    }

    // index.php?page=deconnexion (POST uniquement)
    public function deconnexion()
    {
        if (is_post()) {
            check_csrf();
            $_SESSION = [];
            session_regenerate_id(true);
            flash('success', 'Tu es déconnecté de ton compte.');
        }
        redirect('index.php');
    }

    // index.php?page=profil&id=3 (sans id : son propre profil)
    public function profil()
    {
        $id = (int) ($_GET['id'] ?? (current_user()['id'] ?? 0));
        $profil = $this->utilisateurs->parId($id);
        if (!$profil) {
            return introuvable();
        }
        $me = current_user();
        $estMoi = $me && $me['id'] === (int) $profil['id'];

        if (is_post() && $estMoi) {
            check_csrf();
            $action = $_POST['action'] ?? '';
            if ($action === 'profile') {
                $bio = mb_substr(trim($_POST['bio'] ?? ''), 0, 500);
                $option = in_array($_POST['option_sio'] ?? '', ['SLAM', 'SISR'], true) ? $_POST['option_sio'] : '';
                $this->utilisateurs->modifierProfil($id, $bio, $option);
                flash('success', 'Ton profil est mis à jour.');
            } elseif ($action === 'password') {
                $nouveau = $_POST['new_password'] ?? '';
                if (!$this->utilisateurs->verifierMdp($id, $_POST['current_password'] ?? '')) {
                    flash('error', 'Le mot de passe actuel est incorrect.');
                } elseif (mb_strlen($nouveau) < 8) {
                    flash('error', 'Le nouveau mot de passe doit faire au moins 8 caractères.');
                } else {
                    $this->utilisateurs->changerMdp($id, $nouveau);
                    flash('success', 'Ton mot de passe a été modifié.');
                }
            }
            redirect("index.php?page=profil&id=$id");
        }

        return vue('profil/index', $profil['pseudo'], [
            'profil' => $profil,
            'estMoi' => $estMoi,
            'liste' => $this->cours->parAuteur($id),
            'sujets' => $this->forum->parAuteur($id),
            'nbMessages' => $this->forum->nombreMessages($id),
            'likes' => $this->cours->likesRecus($id),
            'qcm' => $this->qcm->bilan($id),
        ]);
    }
}
