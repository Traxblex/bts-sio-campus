<?php
class CoursModel
{
    private $bdd;

    // Requête de base pour lister des cours avec l'auteur, la matière et les compteurs.
    const SELECT = 'SELECT c.id, c.title, c.summary, c.level, c.is_official, c.views, c.created_at, c.attachment, c.user_id,
           (INSTR(c.content, CONCAT(REPEAT(CHAR(96), 3), \'qcm\')) > 0) AS has_qcm,
           u.pseudo, s.name AS subject_name, s.slug AS subject_slug, s.color,
           (SELECT COUNT(*) FROM course_likes l WHERE l.course_id=c.id) AS likes,
           (SELECT COUNT(*) FROM comments m WHERE m.course_id=c.id) AS nb_comments
        FROM courses c JOIN users u ON u.id=c.user_id JOIN subjects s ON s.id=c.subject_id';

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    /* ---------- Listes ---------- */

    // $source : 'tous', 'officiels' ou 'communaute'
    public function derniers($source = 'tous', $limite = 60)
    {
        $where = match ($source) {
            'officiels' => ' WHERE c.is_official=1',
            'communaute' => ' WHERE c.is_official=0',
            default => '',
        };
        return $this->bdd->query(self::SELECT . $where . ' ORDER BY c.created_at DESC, c.id DESC LIMIT ' . (int) $limite)->fetchAll();
    }

    public function populaires($limite = 6)
    {
        return $this->bdd->query(self::SELECT . ' ORDER BY likes DESC, c.views DESC LIMIT ' . (int) $limite)->fetchAll();
    }

    public function parMatiere($idMatiere)
    {
        $req = $this->bdd->prepare(self::SELECT . ' WHERE c.subject_id=? ORDER BY c.is_official DESC, c.id ASC');
        $req->execute([$idMatiere]);
        return $req->fetchAll();
    }

    public function parAuteur($idUtilisateur)
    {
        $req = $this->bdd->prepare(self::SELECT . ' WHERE c.user_id=? ORDER BY c.created_at DESC');
        $req->execute([$idUtilisateur]);
        return $req->fetchAll();
    }

    public function rechercher($texte)
    {
        $like = '%' . addcslashes($texte, '%_\\') . '%';
        $req = $this->bdd->prepare(self::SELECT . ' WHERE c.title LIKE ? OR c.summary LIKE ? OR c.content LIKE ? OR s.name LIKE ?
            ORDER BY (c.title LIKE ?) DESC, c.is_official DESC, c.created_at DESC LIMIT 40');
        $req->execute([$like, $like, $like, $like, $like]);
        return $req->fetchAll();
    }

    // Un cours officiel contenant un QCM, choisi au hasard (même graine = même cours)
    public function auHasardAvecQcm($graine)
    {
        $req = $this->bdd->prepare("SELECT c.id, c.title, c.content, s.name AS subject_name FROM courses c JOIN subjects s ON s.id=c.subject_id
            WHERE c.is_official=1 AND INSTR(c.content, CONCAT(REPEAT(CHAR(96), 3), 'qcm')) > 0 ORDER BY RAND(?) LIMIT 1");
        $req->execute([$graine]);
        return $req->fetch() ?: null;
    }

    public function nombre()
    {
        return (int) $this->bdd->query('SELECT COUNT(*) FROM courses')->fetchColumn();
    }

    /* ---------- Un cours ---------- */

    public function parId($id)
    {
        $req = $this->bdd->prepare('SELECT c.*, u.pseudo, u.role, s.name AS subject_name, s.slug AS subject_slug, s.color
            FROM courses c JOIN users u ON u.id=c.user_id JOIN subjects s ON s.id=c.subject_id WHERE c.id=?');
        $req->execute([$id]);
        return $req->fetch() ?: null;
    }

    public function brut($id)
    {
        $req = $this->bdd->prepare('SELECT * FROM courses WHERE id=?');
        $req->execute([$id]);
        return $req->fetch() ?: null;
    }

    public function titre($id)
    {
        $req = $this->bdd->prepare('SELECT title FROM courses WHERE id=?');
        $req->execute([$id]);
        return $req->fetchColumn() ?: null;
    }

    public function ajouter($d, $idAuteur)
    {
        $req = $this->bdd->prepare('INSERT INTO courses (subject_id, user_id, title, summary, content, level, attachment, attachment_name) VALUES (?,?,?,?,?,?,?,?)');
        $req->execute([$d['subject_id'], $idAuteur, $d['title'], $d['summary'], $d['content'], $d['level'], $d['attachment'], $d['attachment_name']]);
        return (int) $this->bdd->lastInsertId();
    }

    public function modifier($id, $d)
    {
        $req = $this->bdd->prepare('UPDATE courses SET subject_id=?, title=?, summary=?, content=?, level=?, attachment=?, attachment_name=? WHERE id=?');
        $req->execute([$d['subject_id'], $d['title'], $d['summary'], $d['content'], $d['level'], $d['attachment'], $d['attachment_name'], $id]);
    }

    public function supprimer($id)
    {
        $req = $this->bdd->prepare('DELETE FROM courses WHERE id=?');
        $req->execute([$id]);
    }

    public function ajouterVue($id)
    {
        $req = $this->bdd->prepare('UPDATE courses SET views=views+1 WHERE id=?');
        $req->execute([$id]);
    }

    // Cours précédent et suivant dans le parcours de la matière
    public function voisins($cours)
    {
        $req = $this->bdd->prepare('SELECT id, title FROM courses WHERE subject_id=? AND is_official=? ORDER BY id');
        $req->execute([$cours['subject_id'], $cours['is_official']]);
        $liste = $req->fetchAll();
        $pos = array_search((int) $cours['id'], array_map('intval', array_column($liste, 'id')), true);
        if ($pos === false) {
            return [null, null];
        }
        return [$liste[$pos - 1] ?? null, $liste[$pos + 1] ?? null];
    }

    /* ---------- Mentions « utile » ---------- */

    public function nombreLikes($id)
    {
        $req = $this->bdd->prepare('SELECT COUNT(*) FROM course_likes WHERE course_id=?');
        $req->execute([$id]);
        return (int) $req->fetchColumn();
    }

    public function aLike($idUtilisateur, $id)
    {
        $req = $this->bdd->prepare('SELECT 1 FROM course_likes WHERE user_id=? AND course_id=?');
        $req->execute([$idUtilisateur, $id]);
        return (bool) $req->fetchColumn();
    }

    public function basculerLike($idUtilisateur, $id)
    {
        $req = $this->bdd->prepare('DELETE FROM course_likes WHERE user_id=? AND course_id=?');
        $req->execute([$idUtilisateur, $id]);
        if (!$req->rowCount()) {
            $req = $this->bdd->prepare('INSERT INTO course_likes (user_id, course_id) VALUES (?,?)');
            $req->execute([$idUtilisateur, $id]);
        }
    }

    public function likesRecus($idUtilisateur)
    {
        $req = $this->bdd->prepare('SELECT COUNT(*) FROM course_likes l JOIN courses c ON c.id=l.course_id WHERE c.user_id=?');
        $req->execute([$idUtilisateur]);
        return (int) $req->fetchColumn();
    }

    /* ---------- Commentaires ---------- */

    public function commentaires($id)
    {
        $req = $this->bdd->prepare('SELECT m.*, u.pseudo, u.role FROM comments m JOIN users u ON u.id=m.user_id WHERE m.course_id=? ORDER BY m.created_at ASC');
        $req->execute([$id]);
        return $req->fetchAll();
    }

    public function commenter($id, $idUtilisateur, $texte)
    {
        $req = $this->bdd->prepare('INSERT INTO comments (course_id, user_id, content) VALUES (?,?,?)');
        $req->execute([$id, $idUtilisateur, $texte]);
    }

    public function auteurCommentaire($idCommentaire, $idCours)
    {
        $req = $this->bdd->prepare('SELECT user_id FROM comments WHERE id=? AND course_id=?');
        $req->execute([$idCommentaire, $idCours]);
        return $req->fetchColumn();
    }

    public function supprimerCommentaire($idCommentaire)
    {
        $req = $this->bdd->prepare('DELETE FROM comments WHERE id=?');
        $req->execute([$idCommentaire]);
    }
}
