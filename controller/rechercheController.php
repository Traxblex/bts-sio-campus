<?php
include_once(__DIR__ . '/../model/CoursModel.php');
include_once(__DIR__ . '/../model/ForumModel.php');

class RechercheController
{
    private $cours;
    private $forum;

    public function __construct($bdd)
    {
        $this->cours = new CoursModel($bdd);
        $this->forum = new ForumModel($bdd);
    }

    // index.php?page=recherche&q=jointure
    public function index()
    {
        $q = trim($_GET['q'] ?? '');
        $cours = $sujets = [];
        if (mb_strlen($q) >= 2) {
            $cours = $this->cours->rechercher($q);
            $sujets = $this->forum->rechercher($q);
        }
        return vue('recherche/index', 'Recherche', ['q' => $q, 'liste' => $cours, 'sujets' => $sujets]);
    }
}
