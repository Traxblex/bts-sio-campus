<?php
// Connexion à la base : on lit d'abord les variables d'environnement (serveur en ligne,
// Docker...). Si elles n'existent pas, on garde les valeurs de MAMP (port 8889, root/root).
// define() et non const : const n'accepte pas d'appel de fonction comme getenv().
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', (int) (getenv('DB_PORT') ?: 8889));
define('DB_NAME', getenv('DB_DATABASE') ?: 'bts_sio_campus');
define('DB_USER', getenv('DB_USERNAME') ?: 'root');
define('DB_PASS', getenv('DB_PASSWORD') !== false ? getenv('DB_PASSWORD') : 'root');

const SITE_NAME = 'SIO Campus';



// Compte administrateur créé à la première installation (auteur des cours officiels).
// Connexion avec l'e-mail ci-dessous. Change ce mot de passe après la première connexion.
const ADMIN_EMAIL = 'admin@sio-campus.local';
const ADMIN_PASSWORD = 'AdminSio2026!';

// Pièces jointes des cours (PDF uniquement)
const UPLOAD_MAX_BYTES = 10 * 1024 * 1024;
