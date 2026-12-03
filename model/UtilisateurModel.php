<?php
class UtilisateurModel
{
    private $bdd;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
    }

    public function parId($id)
    {
        $req = $this->bdd->prepare('SELECT id, pseudo, email, role, option_sio, bio, created_at FROM users WHERE id=?');
        $req->execute([$id]);
        return $req->fetch() ?: null;
    }

    // Connexion par e-mail ou pseudo. Retourne l'id, ou null si les identifiants sont faux.
    public function verifier($identifiant, $mdp)
    {
        $req = $this->bdd->prepare('SELECT id, password_hash FROM users WHERE email=? OR pseudo=?');
        $req->execute([$identifiant, $identifiant]);
        $u = $req->fetch();
        if ($u && password_verify($mdp, $u['password_hash'])) {
            return (int) $u['id'];
        }
        return null;
    }

    // Liste des erreurs si le pseudo ou l'e-mail sont déjà utilisés
    public function doublons($pseudo, $email)
    {
        $erreurs = [];
        $req = $this->bdd->prepare('SELECT pseudo, email FROM users WHERE pseudo=? OR email=?');
        $req->execute([$pseudo, $email]);
        foreach ($req->fetchAll() as $u) {
            if (mb_strtolower($u['pseudo']) === mb_strtolower($pseudo)) {
                $erreurs[] = 'Ce pseudo est déjà pris par un autre membre.';
            }
            if ($u['email'] === $email) {
                $erreurs[] = 'Un compte existe déjà avec cet e-mail.';
            }
        }
        return $erreurs;
    }

    public function creer($pseudo, $email, $mdp, $option)
    {
        $req = $this->bdd->prepare('INSERT INTO users (pseudo, email, password_hash, option_sio) VALUES (?,?,?,?)');
        $req->execute([$pseudo, $email, password_hash($mdp, PASSWORD_DEFAULT), $option]);
        return (int) $this->bdd->lastInsertId();
    }

    public function modifierProfil($id, $bio, $option)
    {
        $req = $this->bdd->prepare('UPDATE users SET bio=?, option_sio=? WHERE id=?');
        $req->execute([$bio, $option, $id]);
    }

    public function verifierMdp($id, $mdp)
    {
        $req = $this->bdd->prepare('SELECT password_hash FROM users WHERE id=?');
        $req->execute([$id]);
        return password_verify($mdp, (string) $req->fetchColumn());
    }

    public function changerMdp($id, $mdp)
    {
        $req = $this->bdd->prepare('UPDATE users SET password_hash=? WHERE id=?');
        $req->execute([password_hash($mdp, PASSWORD_DEFAULT), $id]);
    }

    public function nombre()
    {
        return (int) $this->bdd->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
