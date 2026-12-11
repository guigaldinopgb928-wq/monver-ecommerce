<?php
// auth/logout.php
// Saída segura do Cliente — MONVER

require_once '../inc/db.php';

// Limpar variáveis de sessão relacionadas ao usuário
unset($_SESSION['user_id']);
unset($_SESSION['user_name']);
unset($_SESSION['user_email']);

// Destruir totalmente a sessão
session_destroy();

// Habilitar uma nova sessão limpa para carrinho guest posterior
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['cart'] = [];

header("Location: ../index.php");
exit;
