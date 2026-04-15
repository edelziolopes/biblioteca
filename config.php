<?php
session_start();
require_once __DIR__ . '/includes/database.php';
require_once __DIR__ . '/includes/functions.php';

define('SITE_NAME', 'Biblioteca - Escola Industrial');
define('SITE_URL', 'https://seudominio.com.br');
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024);
define('EMAIL_REMETENTE', 'biblioteca@escolaindustrial.edu.br');

function pdo(): PDO { return getDB(); }