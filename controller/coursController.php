<?php
include_once(__DIR__ . '/../model/CoursModel.php');
include_once(__DIR__ . '/../model/ForumModel.php');
include_once(__DIR__ . '/../model/QcmModel.php');

class CoursController
{
    private $cours;
    private $forum;
    private $qcm;
    private $matieres;
    private $dossierPdf;

    public function __construct($bdd)
    {
        $this->cours = new CoursModel($bdd);
        $this->forum = new ForumModel($bdd);
        $this->qcm = new QcmModel($bdd);
        $this->matieres = new MatiereModel($bdd);
        $this->dossierPdf = __DIR__ . '/../public/upload/';
    }

    // index.php?page=cours : matières et derniers cours publiés
    public function liste()
    {
        $source = $_GET['source'] ?? 'tous';
        if (!in_array($source, ['tous', 'officiels', 'communaute'], true)) {
            $source = 'tous';
        }
        return vue('cours/index', 'Tous les cours', [
            'matieres' => $this->matieres,
            'source' => $source,
            'liste' => $this->cours->derniers($source, 60),
        ]);
    }

    // index.php?page=matiere&slug=php
    public function matiere()
    {
        $matiere = $this->matieres->parSlug($_GET['slug'] ?? '');
        if (!$matiere) {
            return introuvable();
        }
        $tous = $this->cours->parMatiere($matiere['id']);
        return vue('cours/matiere', $matiere['name'], [
            'matiere' => $matiere,
            'officiels' => array_filter($tous, fn($c) => $c['is_official']),
            'communaute' => array_filter($tous, fn($c) => !$c['is_official']),
            'sujets' => $this->forum->sujets((int) $matiere['id'], '', 5),
        ]);
    }

    // index.php?page=lecon&id=12 : affichage d'un cours, mention utile, commentaires, suppression
    public function lecon()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $cours = $this->cours->parId($id);
        if (!$cours) {
            return introuvable();
        }
        $retour = "index.php?page=lecon&id=$id";

        if (is_post()) {
            check_csrf();
            $user = require_login();
            $action = $_POST['action'] ?? '';

            if ($action === 'like') {
                $this->cours->basculerLike($user['id'], $id);
                redirect("$retour#actions");
            }
            if ($action === 'comment') {
                $texte = trim($_POST['content'] ?? '');
                if (mb_strlen($texte) < 2 || mb_strlen($texte) > 5000) {
                    flash('error', 'Le commentaire doit faire entre 2 et 5000 caractères.');
                } else {
                    $this->cours->commenter($id, $user['id'], $texte);
                    flash('success', 'Ton commentaire est publié sous le cours.');
                }
                redirect("$retour#commentaires");
            }
            if ($action === 'delete_comment') {
                $idCommentaire = (int) ($_POST['comment_id'] ?? 0);
                $auteur = $this->cours->auteurCommentaire($idCommentaire, $id);
                if ($auteur !== false && can_edit($auteur)) {
                    $this->cours->supprimerCommentaire($idCommentaire);
                    flash('success', 'Le commentaire a été supprimé.');
                }
                redirect("$retour#commentaires");
            }
            if ($action === 'delete_course' && can_edit($cours['user_id'])) {
                if ($cours['attachment']) {
                    @unlink($this->dossierPdf . basename($cours['attachment']));
                }
                $this->cours->supprimer($id);
                flash('success', 'Le cours a été supprimé.');
                redirect('index.php?page=matiere&slug=' . $cours['subject_slug']);
            }
            redirect($retour);
        }

        // Une vue comptée par session
        if (!isset($_SESSION['seen'][$id])) {
            $_SESSION['seen'][$id] = true;
            $this->cours->ajouterVue($id);
            $cours['views']++;
        }

        $me = current_user();
        [$precedent, $suivant] = $this->cours->voisins($cours);
        [$html, $sommaire] = markdown($cours['content'], true);

        return vue('cours/lecon', $cours['title'], [
            'cours' => $cours,
            'me' => $me,
            'html' => $html,
            'sommaire' => $sommaire,
            'likes' => $this->cours->nombreLikes($id),
            'aLike' => $me ? $this->cours->aLike($me['id'], $id) : false,
            'commentaires' => $this->cours->commentaires($id),
            'precedent' => $precedent,
            'suivant' => $suivant,
            'scoresQcm' => $me ? $this->qcm->scores($me['id'], $id) : [],
        ]);
    }

    // index.php?page=publier (nouveau cours) ou index.php?page=publier&id=12 (modification)
    public function publier()
    {
        $user = require_login();
        $idModif = (int) ($_GET['id'] ?? 0);
        $cours = null;
        if ($idModif) {
            $cours = $this->cours->brut($idModif);
            if (!$cours) {
                return introuvable();
            }
            if (!can_edit($cours['user_id'])) {
                http_response_code(403);
                exit('Tu ne peux modifier que tes propres cours.');
            }
        }

        $d = [
            'title' => $cours['title'] ?? '',
            'summary' => $cours['summary'] ?? '',
            'content' => $cours['content'] ?? '',
            'level' => $cours['level'] ?? 'debutant',
            'subject_id' => (int) ($cours['subject_id'] ?? 0),
        ];
        if (!$d['subject_id'] && !empty($_GET['matiere'])) {
            $d['subject_id'] = (int) ($this->matieres->parSlug($_GET['matiere'])['id'] ?? 0);
        }
        $erreurs = [];

        if (is_post()) {
            check_csrf();
            $d = [
                'title' => trim($_POST['title'] ?? ''),
                'summary' => trim($_POST['summary'] ?? ''),
                'content' => trim($_POST['content'] ?? ''),
                'level' => $_POST['level'] ?? 'debutant',
                'subject_id' => (int) ($_POST['subject_id'] ?? 0),
            ];
            if (mb_strlen($d['title']) < 4 || mb_strlen($d['title']) > 160) $erreurs[] = 'Le titre doit faire entre 4 et 160 caractères.';
            if (mb_strlen($d['summary']) < 10 || mb_strlen($d['summary']) > 300) $erreurs[] = 'Le résumé doit faire entre 10 et 300 caractères.';
            if (mb_strlen($d['content']) < 50) $erreurs[] = 'Le contenu du cours doit faire au moins 50 caractères.';
            if (!$this->matieres->parId($d['subject_id'])) $erreurs[] = 'Choisis la matière du cours.';
            if (!in_array($d['level'], ['debutant', 'intermediaire', 'avance'], true)) $d['level'] = 'debutant';

            // Pièce jointe PDF facultative
            $d['attachment'] = $cours['attachment'] ?? null;
            $d['attachment_name'] = $cours['attachment_name'] ?? null;
            $fichier = $_FILES['attachment'] ?? null;
            $nouveau = null;
            if ($fichier && $fichier['error'] !== UPLOAD_ERR_NO_FILE) {
                if ($fichier['error'] !== UPLOAD_ERR_OK) {
                    $erreurs[] = 'L’envoi du fichier a échoué.';
                } elseif ($fichier['size'] > UPLOAD_MAX_BYTES) {
                    $erreurs[] = 'Le PDF ne doit pas dépasser ' . (UPLOAD_MAX_BYTES / 1024 / 1024) . ' Mo.';
                } elseif (mime_content_type($fichier['tmp_name']) !== 'application/pdf') {
                    $erreurs[] = 'Seuls les fichiers PDF sont acceptés.';
                } else {
                    $nouveau = $fichier;
                }
            }

            if (!$erreurs) {
                if (!empty($_POST['remove_attachment']) && $d['attachment']) {
                    @unlink($this->dossierPdf . basename($d['attachment']));
                    $d['attachment'] = $d['attachment_name'] = null;
                }
                if ($nouveau) {
                    if ($d['attachment']) {
                        @unlink($this->dossierPdf . basename($d['attachment']));
                    }
                    $d['attachment'] = bin2hex(random_bytes(16)) . '.pdf';
                    $d['attachment_name'] = mb_substr(preg_replace('/[^\p{L}\p{N} ._()-]/u', '_', basename($nouveau['name'])), 0, 180);
                    move_uploaded_file($nouveau['tmp_name'], $this->dossierPdf . $d['attachment']);
                }
                if ($cours) {
                    $this->cours->modifier($idModif, $d);
                    flash('success', 'Les modifications du cours sont enregistrées.');
                    redirect("index.php?page=lecon&id=$idModif");
                }
                $idNouveau = $this->cours->ajouter($d, $user['id']);
                flash('success', 'Ton cours est en ligne. Merci pour le partage.');
                redirect("index.php?page=lecon&id=$idNouveau");
            }
        }

        $modele = "## Introduction\n\nDe quoi parle ce cours ?\n\n## Notion 1\n\nExplication…\n\n```php\n<?php\necho \"Exemple\";\n```\n\n> **À retenir** : la phrase clé.\n\n## Exercice\n\n1. Question…\n\n## QCM\n\n```qcm\n? Ta première question ?\n+ La bonne réponse\n- Une mauvaise réponse\n- Une autre mauvaise réponse\n> Explication affichée après la correction.\n```\n";

        return vue('cours/publier', $cours ? 'Modifier le cours' : 'Publier un cours', [
            'cours' => $cours,
            'idModif' => $idModif,
            'd' => $d,
            'erreurs' => $erreurs,
            'modele' => $modele,
            'matieres' => $this->matieres,
        ]);
    }

    // index.php?page=telecharger&id=12 : sert le PDF joint (le dossier public/upload est fermé au web)
    public function telecharger()
    {
        $cours = $this->cours->brut((int) ($_GET['id'] ?? 0));
        $chemin = $cours && $cours['attachment'] ? $this->dossierPdf . basename($cours['attachment']) : null;
        if (!$chemin || !is_file($chemin)) {
            return introuvable();
        }
        ob_end_clean();
        header('Content-Type: application/pdf');
        header('Content-Length: ' . filesize($chemin));
        header('X-Content-Type-Options: nosniff');
        header("Content-Disposition: inline; filename*=UTF-8''" . rawurlencode($cours['attachment_name']));
        readfile($chemin);
        exit;
    }

    // index.php?page=apercu (POST, appel fetch de l'éditeur) : rendu Markdown sans la mise en page
    public function apercu()
    {
        ob_end_clean();
        if (!is_post() || !current_user()) {
            http_response_code(403);
            exit;
        }
        check_csrf();
        header('Content-Type: text/html; charset=utf-8');
        echo markdown(mb_substr($_POST['content'] ?? '', 0, 200000));
        exit;
    }
}
