<?php
// admin/login.php
// Login do Administrador — MONVER Admin

require_once '../inc/db.php';

if (is_admin_logged_in()) {
    header("Location: index.php");
    exit;
}

$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!check_csrf_token($csrfToken)) {
        $errorMsg = "Token de segurança expirado. Tente novamente.";
    } else {
        $username = sanitize_input($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($password)) {
            $errorMsg = "Preencha os campos de usuário e senha.";
        } else {
            try {
                // Consultar admin
                $stmt = $pdo->prepare("SELECT id, username, password, name FROM admin_users WHERE username = ?");
                $stmt->execute([$username]);
                $admin = $stmt->fetch();

                if ($admin && password_verify($password, $admin['password'])) {
                    // Sessão administrativa ativa
                    $_SESSION['admin_id'] = $admin['id'];
                    $_SESSION['admin_username'] = $admin['username'];
                    $_SESSION['admin_name'] = $admin['name'];

                    header("Location: index.php");
                    exit;
                } else {
                    $errorMsg = "Usuário ou senha administrativa inválidos.";
                }
            } catch (PDOException $e) {
                $errorMsg = "Erro de conexão no banco de dados administrativo.";
            }
        }
    }
}

$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acesso Administrativo — MONVER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../assets/css/custom.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        deep: '#050505',
                        card: '#0d0d0d',
                        border: '#1a1a1a',
                        gold: '#c5a880',
                    },
                    fontFamily: {
                        serif: ['Cormorant Garamond', 'serif'],
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-deep text-white font-sans-clean min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-card border border-border p-8 lg:p-10 space-y-8 relative overflow-hidden">
        
        <div class="text-center space-y-3">
            <a href="../index.php" class="inline-block">
                <img src="../logo_monver_m.svg" alt="M" class="h-10 w-auto mx-auto">
            </a>
            <h1 class="font-serif-luxury text-2xl tracking-widest uppercase">Monver Admin</h1>
            <p class="text-[9px] tracking-widest text-gray-500 uppercase">Acesso restrito a diretores do sistema</p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="bg-red-950/20 border border-red-500/30 p-3 text-center text-[10px] tracking-widest uppercase text-red-400">
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-5 text-[10px] tracking-widest uppercase font-semibold text-gray-500">
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <div class="space-y-1.5">
                <label class="block">Usuário Administrador *</label>
                <input type="text" name="username" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="space-y-1.5">
                <label class="block">Senha *</label>
                <input type="password" name="password" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="pt-4">
                <button type="submit" class="btn-monver-primary w-full py-4 text-xs tracking-[0.2em] font-bold uppercase text-center">Entrar no Painel</button>
            </div>
        </form>

        <div class="text-center pt-2">
            <a href="../index.php" class="text-[9px] tracking-widest text-gray-600 hover:text-white uppercase transition-colors underline">Voltar para a Loja</a>
        </div>

    </div>

</body>
</html>
