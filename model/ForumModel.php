<?php
class ForumModel
{
    private $bdd;

    const SELECT = 'SELECT t.*, u.pseudo, s.name AS subject_name, s.slug AS subject_slug,
           (SELECT COUNT(*) FROM posts p WHERE p.thread_id=t.id) AS nb_posts
        FROM threads t JOIN users u ON u.id=t.user_id LEFT JOIN subjects s ON s.id=t.subject_id';

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    /* ---------- Listes de sujets ---------- */

    // $idMatiere : null = toutes, 0 = sujets généraux ; $filtre : '', 'sans-reponse' ou 'resolus'
    public function sujets($idMatiere = null, $filtre = '', $limite = 100)
    {
        $where = [];
        $params = [];
        if ($idMatiere === 0) {
            $where[] = 't.subject_id IS NULL';
        } elseif ($idMatiere !== null) {
            $where[] = 't.subject_id=?';
            $params[] = $idMatiere;
        }
        if ($filtre === 'sans-reponse') {
            $where[] = 'NOT EXISTS (SELECT 1 FROM posts p WHERE p.thread_id=t.id)';
        }
        if ($filtre === 'resolus') {
            $where[] = 't.resolved=1';
        }
        $sql = self::SELECT . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY t.last_activity DESC LIMIT ' . (int) $limite;
        $req = $this->bdd->prepare($sql);
        $req->execute($params);
        return $req->fetchAll();
    }

    public function parAuteur($idUtilisateur, $limite = 10)
    {
        $req = $this->bdd->prepare(self::SELECT . ' WHERE t.user_id=? ORDER BY t.last_activity DESC LIMIT ' . (int) $limite);
        $req->execute([$idUtilisateur]);
        return $req->fetchAll();
    }

    public function rechercher($texte)
    {
        $like = '%' . addcslashes($texte, '%_\\') . '%';
        $req = $this->bdd->prepare(self::SELECT . ' WHERE t.title LIKE ? OR t.content LIKE ? ORDER BY t.last_activity DESC LIMIT 20');
        $req->execute([$like, $like]);
        return $req->fetchAll();
    }

    /* ---------- Un sujet ---------- */

    public function parId($id)
    {
        $req = $this->bdd->prepare(self::SELECT . ' WHERE t.id=?');
        $req->execute([$id]);
        return $req->fetch() ?: null;
    }

    public function creer($idMatiere, $idUtilisateur, $titre, $texte)
    {
        $req = $this->bdd->prepare('INSERT INTO threads (subject_id, user_id, title, content) VALUES (?,?,?,?)');
        $req->execute([$idMatiere, $idUtilisateur, $titre, $texte]);
        return (int) $this->bdd->lastInsertId();
    }

    public function basculerResolu($id)
    {
        $req = $this->bdd->prepare('UPDATE threads SET resolved=1-resolved WHERE id=?');
        $req->execute([$id]);
    }

    public function supprimer($id)
    {
        $req = $this->bdd->prepare('DELETE FROM threads WHERE id=?');
        $req->execute([$id]);
    }

    /* ---------- Réponses ---------- */

    public function messages($id)
    {
        $req = $this->bdd->prepare('SELECT p.*, u.pseudo, u.role FROM posts p JOIN users u ON u.id=p.user_id WHERE p.thread_id=? ORDER BY p.created_at ASC, p.id ASC');
        $req->execute([$id]);
        return $req->fetchAll();
    }

    public function repondre($id, $idUtilisateur, $texte)
    {
        $req = $this->bdd->prepare('INSERT INTO posts (thread_id, user_id, content) VALUES (?,?,?)');
        $req->execute([$id, $idUtilisateur, $texte]);
        $req = $this->bdd->prepare('UPDATE threads SET last_activity=NOW() WHERE id=?');
        $req->execute([$id]);
    }

    public function auteurMessage($idMessage, $idSujet)
    {
        $req = $this->bdd->prepare('SELECT user_id FROM posts WHERE id=? AND thread_id=?');
        $req->execute([$idMessage, $idSujet]);
        return $req->fetchColumn();
    }

    public function supprimerMessage($idMessage)
    {
        $req = $this->bdd->prepare('DELETE FROM posts WHERE id=?');
        $req->execute([$idMessage]);
    }

    // Sujets ouverts + réponses + commentaires d'un membre
    public function nombreMessages($idUtilisateur)
    {
        $req = $this->bdd->prepare('SELECT (SELECT COUNT(*) FROM threads WHERE user_id=?) + (SELECT COUNT(*) FROM posts WHERE user_id=?) + (SELECT COUNT(*) FROM comments WHERE user_id=?)');
        $req->execute([$idUtilisateur, $idUtilisateur, $idUtilisateur]);
        return (int) $req->fetchColumn();
    }
}
