<?php
class MatiereModel
{
    private $bdd;
    private static $cache = null;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    // Toutes les matières avec leur nombre de cours (une seule requête par page).
    public function toutes()
    {
        if (self::$cache === null) {
            self::$cache = $this->bdd->query('SELECT s.*, (SELECT COUNT(*) FROM courses c WHERE c.subject_id=s.id) AS nb_courses
                FROM subjects s ORDER BY position')->fetchAll();
        }
        return self::$cache;
    }

    public function parId($id)
    {
        foreach ($this->toutes() as $m) {
            if ((int) $m['id'] === (int) $id) {
                return $m;
            }
        }
        return null;
    }

    public function parSlug($slug)
    {
        foreach ($this->toutes() as $m) {
            if ($m['slug'] === $slug) {
                return $m;
            }
        }
        return null;
    }

    public function parCategorie($categorie)
    {
        return array_filter($this->toutes(), fn($m) => $m['category'] === $categorie);
    }

    public static function categories()
    {
        return [
            'info' => 'Développement et bases de données',
            'sisr' => 'Réseaux, systèmes et cybersécurité (SISR)',
            'general' => 'Enseignement général',
        ];
    }
}
