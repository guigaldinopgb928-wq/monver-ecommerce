<?php
// admin/auth.php
// Controle de Sessão e Middleware do Painel Administrativo — MONVER

require_once dirname(__DIR__) . '/inc/db.php';

// Função para validar se o administrador está autenticado
function check_admin_auth() {
    if (!is_admin_logged_in()) {
        header("Location: " . BASE_URL . "admin/login.php");
        exit;
    }
}
