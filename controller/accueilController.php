<?php
include_once(__DIR__ . '/../model/CoursModel.php');
include_once(__DIR__ . '/../model/ForumModel.php');

class AccueilController
{
    private $cours;
    private $forum;
    private $matieres;

    public function __construct($bdd)
    {
        $this->cours = new CoursModel($bdd);
        $this->forum = new ForumModel($bdd);
        $this->matieres = new MatiereModel($bdd);
    }

    public function index()
    {
        return vue('accueil/index', 'Accueil', [
            'matieres' => $this->matieres,
            'question' => $this->questionDuJour(),
            'populaires' => $this->cours->populaires(6),
            'communaute' => $this->cours->derniers('communaute', 5),
            'sujets' => $this->forum->sujets(null, '', 5),
        ]);
    }

    // Une question tirée des QCM des cours officiels, la même toute la journée
    private function questionDuJour()
    {
        $cours = $this->cours->auHasardAvecQcm((int) date('Ymd'));
        if (!$cours || !preg_match('/^```qcm\s*\n(.*?)\n```/ms', $cours['content'], $m)) {
            return null;
        }
        $questions = parse_qcm(explode("\n", $m[1]));
        if (!$questions) {
            return null;
        }
        $q = $questions[(int) date('z') % count($questions)];
        $lignes = ['? ' . $q['text']];
        foreach ($q['options'] as $o) {
            $lignes[] = ($o['ok'] ? '+ ' : '- ') . $o['text'];
        }
        if ($q['explanation'] !== '') {
            $lignes[] = '> ' . $q['explanation'];
        }
        return [
            'html' => render_qcm($lignes, 'Question du jour, tirée du cours « ' . e($cours['title']) . ' » (' . e($cours['subject_name']) . ').'),
            'cours' => $cours,
        ];
    }
}
