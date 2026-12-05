<?php
// Installation : crée les tables (private/script.sql), les matières, le compte admin,
// puis importe les cours officiels depuis private/cours/<matiere>/*.md

class Installation
{
    private $bdd;
    private $dossierCours;

    public function __construct($bdd)
    {
        $this->bdd = $bdd;
        $this->dossierCours = __DIR__ . '/../private/cours';
    }

    // Relance l'installation si la base est vide ou si un fichier de cours a changé.
    public function synchroniser()
    {
        $signature = $this->signature();
        try {
            $enregistree = $this->bdd->query("SELECT v FROM settings WHERE k='seed_signature'")->fetchColumn();
        } catch (PDOException $e) {
            $enregistree = null; // table absente : première installation
        }
        if ($enregistree !== $signature) {
            $this->installer();
            $req = $this->bdd->prepare("REPLACE INTO settings (k, v) VALUES ('seed_signature', ?)");
            $req->execute([$signature]);
        }
    }

    private function signature()
    {
        $parties = [];
        foreach (glob($this->dossierCours . '/*/*.md') ?: [] as $f) {
            $parties[] = basename(dirname($f)) . '/' . basename($f) . ':' . filemtime($f);
        }
        $parties[] = 'install:' . filemtime(__FILE__);
        $parties[] = 'script:' . filemtime(__DIR__ . '/../private/script.sql');
        sort($parties);
        return md5(implode('|', $parties));
    }

    // slug, nom, catégorie, icône (non affichée), couleur, description
    private function matieres()
    {
        return [
            ['php', 'PHP', 'info', '', '#777bb4', 'Syntaxe et formulaires, objets, PDO, MVC, injections SQL et sujets de DM.'],
            ['java', 'Java', 'info', '', '#e76f00', 'Bases du langage, ArrayList, client lourd Swing avec JDBC et MVC.'],
            ['algo', 'Algorithmique', 'info', '', '#0f766e', 'Variables, alternatives, boucles, tableaux et tris, sous-programmes, fichiers.'],
            ['langage-c', 'Langage C', 'info', '', '#00599c', 'Syntaxe du C, tableaux, fonctions, menus, chaînes de caractères et petits jeux.'],
            ['poo', 'Programmation objet', 'info', '', '#be185d', 'Classes, encapsulation, constructeurs, héritage, polymorphisme et composition.'],
            ['html-css', 'HTML / CSS', 'info', '', '#e34c26', 'Structure sémantique, mise en forme, Flexbox, Grid, responsive.'],
            ['javascript', 'JavaScript', 'info', '', '#b8a000', 'Bases du langage, DOM, événements, fetch et asynchrone.'],
            ['sql', 'SQL et bases de données', 'info', '', '#336791', 'Triggers, SQL procédural, procédures stockées, héritage et vues.'],
            ['reseaux', 'Réseaux', 'sisr', '', '#0891b2', 'Modèle OSI, adressage IPv4/IPv6, VLAN, routage, NAT.'],
            ['services-reseau', 'Services réseau', 'sisr', '', '#7c3aed', 'DHCP, DNS, serveurs web, supervision et sauvegarde.'],
            ['systemes', 'Systèmes et virtualisation', 'sisr', '', '#475569', 'Linux, Windows Server, Active Directory, virtualisation, scripts.'],
            ['cybersecurite', 'Cybersécurité', 'sisr', '', '#b91c1c', 'Analyse de risques, pare-feu, VPN, durcissement, sécurité applicative.'],
            ['maths', 'Mathématiques', 'general', '', '#4f46e5', 'Matrices, systèmes de numération, graphes et algèbre de Boole.'],
            ['cejm', 'CEJM', 'general', '', '#9333ea', 'Culture économique, juridique et managériale.'],
            ['anglais', 'Anglais', 'general', '', '#dc2626', 'Grammaire, vocabulaire IT, expression écrite et orale.'],
            ['culture-generale', 'Culture générale', 'general', '', '#0369a1', 'Synthèse de documents, écriture personnelle, thèmes de l’année.'],
        ];
    }

    // Lit un fichier de cours : en-tête (title, summary, level) puis contenu Markdown.
    private function lireCours($chemin)
    {
        $brut = str_replace("\r\n", "\n", file_get_contents($chemin));
        $meta = ['title' => basename($chemin, '.md'), 'summary' => '', 'level' => 'debutant'];
        if (preg_match('/^---\n(.*?)\n---\n(.*)$/s', $brut, $m)) {
            foreach (explode("\n", $m[1]) as $ligne) {
                if (str_contains($ligne, ':')) {
                    [$k, $v] = array_map('trim', explode(':', $ligne, 2));
                    $meta[$k] = $v;
                }
            }
            $brut = $m[2];
        }
        $meta['content'] = trim($brut);
        return $meta;
    }

    public function installer()
    {
        $script = file_get_contents(__DIR__ . '/../private/script.sql');
        foreach (array_filter(array_map('trim', explode(';', $script))) as $sql) {
            $this->bdd->exec($sql);
        }

        // Migration : catégorie SISR ajoutée après la première version
        $this->bdd->exec("ALTER TABLE subjects MODIFY category ENUM('info','sisr','general') NOT NULL");
        $req = $this->bdd->prepare('INSERT INTO subjects (slug, name, category, icon, color, description, position) VALUES (?,?,?,?,?,?,?)
            ON DUPLICATE KEY UPDATE name=VALUES(name), category=VALUES(category), icon=VALUES(icon), color=VALUES(color),
            description=VALUES(description), position=VALUES(position)');
        foreach ($this->matieres() as $i => $m) {
            $req->execute([...$m, $i]);
        }

        $idAdmin = $this->bdd->query("SELECT id FROM users WHERE role='admin' ORDER BY id LIMIT 1")->fetchColumn();
        if (!$idAdmin) {
            $req = $this->bdd->prepare('INSERT INTO users (pseudo, email, password_hash, role, bio) VALUES (?,?,?,?,?)');
            $req->execute(['SIO Campus', ADMIN_EMAIL, password_hash(ADMIN_PASSWORD, PASSWORD_DEFAULT), 'admin',
                'Compte officiel qui publie les cours de référence pour le BTS SIO.']);
            $idAdmin = (int) $this->bdd->lastInsertId();
        }

        $matieres = $this->bdd->query('SELECT slug, id FROM subjects')->fetchAll(PDO::FETCH_KEY_PAIR);
        $ajout = $this->bdd->prepare('INSERT INTO courses (subject_id, user_id, title, summary, content, level, is_official) VALUES (?,?,?,?,?,?,1)');
        $existe = $this->bdd->prepare('SELECT id FROM courses WHERE subject_id=? AND title=? AND is_official=1');
        // Un cours officiel existant n'est mis à jour que si son texte a changé
        $maj = $this->bdd->prepare('UPDATE courses SET summary=?, content=?, level=? WHERE id=? AND (summary<>? OR content<>? OR level<>?)');
        foreach ($matieres as $slug => $idMatiere) {
            $fichiers = glob($this->dossierCours . "/$slug/*.md") ?: [];
            sort($fichiers);
            foreach ($fichiers as $f) {
                $c = $this->lireCours($f);
                $existe->execute([$idMatiere, $c['title']]);
                $id = $existe->fetchColumn();
                if ($id) {
                    $maj->execute([$c['summary'], $c['content'], $c['level'], $id, $c['summary'], $c['content'], $c['level']]);
                } else {
                    $ajout->execute([$idMatiere, $idAdmin, $c['title'], $c['summary'], $c['content'], $c['level']]);
                }
            }
        }

        // Premiers sujets du forum
        if (!$this->bdd->query('SELECT COUNT(*) FROM threads')->fetchColumn()) {
            $t = $this->bdd->prepare('INSERT INTO threads (subject_id, user_id, title, content) VALUES (?,?,?,?)');
            $t->execute([null, $idAdmin, 'Présentez-vous en arrivant sur SIO Campus',
                "Cet espace sert à **échanger entre étudiants de BTS SIO** : poser des questions, partager vos fiches et préparer les épreuves ensemble.\n\nPrésentez-vous en répondant ici : votre année (SIO1 ou SIO2), votre option (SLAM ou SISR) et la matière où vous aimeriez progresser."]);
            $t->execute([$matieres['php'] ?? null, $idAdmin, 'Vos questions sur PDO et les requêtes préparées',
                "Vous bloquez sur une connexion PDO, une requête préparée ou une erreur `SQLSTATE` ? Postez votre code (sans mot de passe) et le message d'erreur complet ici."]);
            $t->execute([$matieres['culture-generale'] ?? null, $idAdmin, 'Méthode de la synthèse : partagez vos plans',
                "Postez le plan de votre dernière synthèse (problématique et deux ou trois parties), puis commentez ceux des autres."]);
        }
    }
}
