<?php
// auth/login.php
// Login do Cliente — MONVER

require_once '../inc/db.php';

if (is_logged_in()) {
    header("Location: ../profile.php");
    exit;
}

$errorMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!check_csrf_token($csrfToken)) {
        $errorMsg = "Token de segurança inválido. Tente novamente.";
    } else {
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (!$email || empty($password)) {
            $errorMsg = "Por favor, preencha os campos de e-mail e senha.";
        } else {
            try {
                // Buscar usuário
                $stmt = $pdo->prepare("SELECT id, name, password FROM users WHERE email = ?");
                $stmt->execute([$email]);
                $user = $stmt->fetch();

                if ($user && password_verify($password, $user['password'])) {
                    // Login com sucesso
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['user_name'] = $user['name'];
                    $_SESSION['user_email'] = $email;

                    // Sincronizar favoritos de sessão temporários com o BD
                    if (!empty($_SESSION['favorites'])) {
                        $stmtFav = $pdo->prepare("INSERT IGNORE INTO favorites (user_id, product_id) VALUES (?, ?)");
                        foreach ($_SESSION['favorites'] as $favId) {
                            $stmtFav->execute([$user['id'], $favId]);
                        }
                        unset($_SESSION['favorites']); // Limpar temporários
                    }

                    // Redirecionar para o painel ou para a página anterior
                    header("Location: ../profile.php");
                    exit;
                } else {
                    $errorMsg = "E-mail ou senha incorretos. Verifique suas credenciais.";
                }
            } catch (PDOException $e) {
                $errorMsg = "Erro no servidor ao autenticar. Tente novamente mais tarde.";
            }
        }
    }
}

// Obter token CSRF
$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acessar Conta — MONVER</title>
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
        <!-- Luz sutil -->
        <div class="absolute -top-20 -right-20 w-40 h-40 bg-gold/5 rounded-full blur-[50px]"></div>
        
        <div class="text-center space-y-3">
            <a href="../index.php" class="inline-block">
                <img src="../logo_monver_m.svg" alt="M" class="h-10 w-auto mx-auto">
            </a>
            <h1 class="font-serif-luxury text-2xl tracking-widest uppercase">Membro Da Irmandade</h1>
            <p class="text-[9px] tracking-widest text-gray-500 uppercase">Insira suas credenciais de acesso</p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="bg-red-950/20 border border-red-500/30 p-3 text-center text-[10px] tracking-widest uppercase text-red-400">
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="space-y-5 text-[10px] tracking-widest uppercase font-semibold text-gray-500">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <div class="space-y-1.5">
                <label class="block">E-mail *</label>
                <input type="email" name="email" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="space-y-1.5">
                <div class="flex justify-between items-center">
                    <label class="block">Senha *</label>
                    <a href="#" onclick="alert('Funcionalidade de recuperação simulada. Para acessar, use a senha criada no registro.');" class="text-[8px] tracking-widest text-gray-600 hover:text-white uppercase transition-colors underline">Esqueceu?</a>
                </div>
                <input type="password" name="password" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="pt-4">
                <button type="submit" class="btn-monver-primary w-full py-4 text-xs tracking-[0.2em] font-bold uppercase text-center">Fazer Login</button>
            </div>
        </form>

        <div class="text-center pt-2">
            <p class="text-[9px] tracking-widest text-gray-500 uppercase">
                Não tem acesso? 
                <a href="register.php" class="text-white hover:text-gold transition-colors font-bold underline">Criar Conta</a>
            </p>
        </div>

    </div>

</body>
</html>
