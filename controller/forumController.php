<?php
include_once(__DIR__ . '/../model/ForumModel.php');
include_once(__DIR__ . '/../model/CoursModel.php');

class ForumController
{
    private $forum;
    private $cours;
    private $matieres;

    public function __construct($bdd)
    {
        $this->forum = new ForumModel($bdd);
        $this->cours = new CoursModel($bdd);
        $this->matieres = new MatiereModel($bdd);
    }

    // index.php?page=forum&matiere=php&filtre=sans-reponse
    public function liste()
    {
        $slug = $_GET['matiere'] ?? '';
        $filtre = $_GET['filtre'] ?? '';
        if (!in_array($filtre, ['', 'sans-reponse', 'resolus'], true)) {
            $filtre = '';
        }
        $matiere = null;
        $idMatiere = null;
        if ($slug === 'general') {
            $idMatiere = 0;
        } elseif ($slug !== '') {
            $matiere = $this->matieres->parSlug($slug);
            $idMatiere = $matiere ? (int) $matiere['id'] : null;
            if (!$matiere) {
                $slug = '';
            }
        }
        // Lien qui garde les filtres en cours et en change un
        $lien = fn($changements) => 'index.php?' . http_build_query(array_filter(array_merge(['page' => 'forum', 'matiere' => $slug, 'filtre' => $filtre], $changements)));

        return vue('forum/index', 'Forum', [
            'slug' => $slug,
            'filtre' => $filtre,
            'matiere' => $matiere,
            'matieres' => $this->matieres->toutes(),
            'sujets' => $this->forum->sujets($idMatiere, $filtre),
            'lien' => $lien,
        ]);
    }

    // index.php?page=sujet&id=3
    public function sujet()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $sujet = $this->forum->parId($id);
        if (!$sujet) {
            return introuvable();
        }
        $retour = "index.php?page=sujet&id=$id";

        if (is_post()) {
            check_csrf();
            $user = require_login();
            $action = $_POST['action'] ?? '';

            if ($action === 'reply') {
                $texte = trim($_POST['content'] ?? '');
                if (mb_strlen($texte) < 2 || mb_strlen($texte) > 20000) {
                    flash('error', 'Ta réponse est vide ou dépasse 20 000 caractères.');
                } else {
                    $this->forum->repondre($id, $user['id'], $texte);
                    redirect("$retour#fin");
                }
            } elseif ($action === 'toggle_resolved' && can_edit($sujet['user_id'])) {
                $this->forum->basculerResolu($id);
            } elseif ($action === 'delete_post') {
                $idMessage = (int) ($_POST['post_id'] ?? 0);
                $auteur = $this->forum->auteurMessage($idMessage, $id);
                if ($auteur !== false && can_edit($auteur)) {
                    $this->forum->supprimerMessage($idMessage);
                    flash('success', 'Le message a été supprimé.');
                }
            } elseif ($action === 'delete_thread' && can_edit($sujet['user_id'])) {
                $this->forum->supprimer($id);
                flash('success', 'Le sujet et ses réponses ont été supprimés.');
                redirect('index.php?page=forum');
            }
            redirect($retour);
        }

        $auteur = (new UtilisateurModel(bdd()))->parId($sujet['user_id']);
        return vue('forum/sujet', $sujet['title'], [
            'sujet' => $sujet,
            'roleAuteur' => $auteur['role'] ?? 'user',
            'messages' => $this->forum->messages($id),
        ]);
    }

    // index.php?page=nouveau_sujet&matiere=php&cours=12
    public function nouveau()
    {
        $user = require_login();
        $d = ['title' => '', 'content' => '', 'subject_id' => 0];
        $d['subject_id'] = (int) ($this->matieres->parSlug($_GET['matiere'] ?? '')['id'] ?? 0);
        if (!empty($_GET['cours'])) {
            $idCours = (int) $_GET['cours'];
            $titre = $this->cours->titre($idCours);
            if ($titre) {
                $d['title'] = 'Question sur « ' . mb_substr($titre, 0, 120) . ' »';
                $d['content'] = 'À propos du cours [' . $titre . '](index.php?page=lecon&id=' . $idCours . ") :\n\n";
            }
        }
        $erreurs = [];

        if (is_post()) {
            check_csrf();
            $d = [
                'title' => trim($_POST['title'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'subject_id' => (int) ($_POST['subject_id'] ?? 0),
            ];
            if (mb_strlen($d['title']) < 5 || mb_strlen($d['title']) > 160) $erreurs[] = 'Le titre doit faire entre 5 et 160 caractères.';
            if (mb_strlen($d['content']) < 10 || mb_strlen($d['content']) > 20000) $erreurs[] = 'Le message doit faire au moins 10 caractères.';
            if (!$erreurs) {
                $idMatiere = $this->matieres->parId($d['subject_id']) ? $d['subject_id'] : null;
                $idSujet = $this->forum->creer($idMatiere, $user['id'], $d['title'], $d['content']);
                flash('success', 'Ton sujet est publié sur le forum.');
                redirect("index.php?page=sujet&id=$idSujet");
            }
        }

        return vue('forum/nouveau', 'Nouveau sujet', [
            'd' => $d,
            'erreurs' => $erreurs,
            'matieres' => $this->matieres->toutes(),
        ]);
    }
}
