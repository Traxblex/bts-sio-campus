<?php
class QcmModel
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Meilleurs scores d'un membre aux QCM d'un cours, indexés par numéro de QCM
    public function scores($idUtilisateur, $idCours)
    {
        $req = $this->bdd->prepare('SELECT quiz_index, best_score, total, attempts FROM quiz_scores WHERE user_id=? AND course_id=?');
        $req->execute([$idUtilisateur, $idCours]);
        $scores = [];
        foreach ($req->fetchAll() as $ligne) {
            $scores[$ligne['quiz_index']] = $ligne;
        }
        return $scores;
    }

    // Enregistre une tentative : on garde le meilleur score et on compte les essais
    public function enregistrer($idUtilisateur, $idCours, $numero, $score, $total)
    {
        $req = $this->bdd->prepare('INSERT INTO quiz_scores (user_id, course_id, quiz_index, best_score, last_score, total)
            VALUES (?,?,?,?,?,?) AS n
            ON DUPLICATE KEY UPDATE best_score = GREATEST(quiz_scores.best_score, n.best_score),
                last_score = n.last_score, total = n.total, attempts = quiz_scores.attempts + 1');
        $req->execute([$idUtilisateur, $idCours, $numero, $score, $score, $total]);

        $req = $this->bdd->prepare('SELECT best_score, total, attempts FROM quiz_scores WHERE user_id=? AND course_id=? AND quiz_index=?');
        $req->execute([$idUtilisateur, $idCours, $numero]);
        return $req->fetch();
    }

    // Nombre de QCM faits et taux de réussite moyen (sur le meilleur score)
    public function bilan($idUtilisateur)
    {
        $req = $this->bdd->prepare('SELECT COUNT(*) AS nb, ROUND(AVG(best_score / total) * 100) AS moyenne FROM quiz_scores WHERE user_id=?');
        $req->execute([$idUtilisateur]);
        return $req->fetch();
    }
}
