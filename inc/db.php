<?php
// inc/db.php
// Conexão segura e configurações gerais da plataforma MONVER

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    // Segurança de cookies de sessão
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
        ini_set('session.cookie_secure', 1);
    }
    session_start();
}

// Evitar Session Fixation regenerando a ID de sessão
if (!isset($_SESSION['last_regeneration'])) {
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
} else {
    if (time() - $_SESSION['last_regeneration'] > 1800) { // A cada 30 minutos
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

// Conexão PDO usando constantes do config.php
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Falha ao conectar com o banco de dados. Configure o arquivo 'inc/config.php' com seus dados de acesso MySQL.");
}

// Inicializa carrinho guest se não existir
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Inicializa favoritos se não existir (para sessão rápida ou persistir no BD)
if (!isset($_SESSION['favorites'])) {
    $_SESSION['favorites'] = [];
}

// --- Funções de Segurança e Sanitização ---

// Geração de token CSRF
function get_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validação de token CSRF
function check_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Sanitização de saída contra XSS
function h($string) {
    return htmlspecialchars($string ?? '', ENT_QUOTES, 'UTF-8');
}

// Sanitização de entradas genéricas
function sanitize_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Verifica se o usuário está logado
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Verifica se o admin está logado
function is_admin_logged_in() {
    return isset($_SESSION['admin_id']);
}
