<?php
// Configuration : valeurs par défaut de MAMP (MySQL sur le port 8889, root/root).
const DB_HOST = '127.0.0.1';
const DB_PORT = 8889;
const DB_NAME = 'bts_sio_campus';
const DB_USER = 'root';
const DB_PASS = 'root';

const SITE_NAME = 'SIO Campus';

// Compte administrateur créé à la première installation (auteur des cours officiels).
// Connexion avec l'e-mail ci-dessous. Change ce mot de passe après la première connexion.
const ADMIN_EMAIL = 'admin@sio-campus.local';
const ADMIN_PASSWORD = 'AdminSio2026!';

// Pièces jointes des cours (PDF uniquement)
const UPLOAD_MAX_BYTES = 10 * 1024 * 1024;
