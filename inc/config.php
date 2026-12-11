<?php
// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'monver');
define('DB_USER', 'root');
define('DB_PASS', '');

// Mercado Pago Configuration
// OBTAIN THESE AT: https://www.mercadopago.com.br/developers/panel
define('MP_PUBLIC_KEY', 'TEST-00000000-0000-0000-0000-000000000000'); // Placeholder
define('MP_ACCESS_TOKEN', 'TEST-00000000-0000-0000-0000-000000000000'); // Placeholder

// App Configuration
define('BASE_URL', 'http://127.0.0.1:8080'); // Adjust as needed for production
define('APP_NAME', 'Monver');

// Error Reporting (Disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/Sao_Paulo');
?>
