<?php
include_once(__DIR__ . '/../model/QcmModel.php');
include_once(__DIR__ . '/../model/CoursModel.php');

class QcmController
{
    private $qcm;
    private $cours;

    public function __construct($bdd)
    {
        $this->qcm = new QcmModel($bdd);
        $this->cours = new CoursModel($bdd);
    }

    // index.php?page=qcm_score (POST, appel fetch depuis la page d'un cours) : répond en JSON
    public function score()
    {
        ob_end_clean();
        header('Content-Type: application/json; charset=utf-8');
        $user = current_user();
        if (!is_post() || !$user) {
            http_response_code(403);
            exit(json_encode(['error' => 'Connexion requise']));
        }
        check_csrf();

        $idCours = (int) ($_POST['course_id'] ?? 0);
        $numero = (int) ($_POST['quiz_index'] ?? 0);
        $score = (int) ($_POST['score'] ?? -1);
        $total = (int) ($_POST['total'] ?? 0);
        if (!$this->cours->titre($idCours) || $numero < 0 || $numero > 50 || $total < 1 || $total > 200 || $score < 0 || $score > $total) {
            http_response_code(400);
            exit(json_encode(['error' => 'Données invalides']));
        }
        echo json_encode($this->qcm->enregistrer($user['id'], $idCours, $numero, $score, $total));
        exit;
    }

    // index.php?page=aide_qcm : explique la syntaxe des QCM
    public function aide()
    {
        $exemple = "```qcm\n? Quelle balise HTML crée un lien ?\n- `<link>`\n+ `<a>`\n- `<href>`\n> La balise `<a>` avec l'attribut `href` crée un lien hypertexte.\n\n? Quels langages s'exécutent côté serveur ?\n+ PHP\n+ Java (avec un serveur d'applications)\n- CSS\n> CSS est un langage de mise en forme interprété par le navigateur.\n```";
        return vue('qcm/aide', 'Créer un QCM', ['exemple' => $exemple]);
    }
}
