<?php
// auth/register.php
// Cadastro de Cliente — MONVER

require_once '../inc/db.php';

if (is_logged_in()) {
    header("Location: ../profile.php");
    exit;
}

$errorMsg = "";
$successMsg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!check_csrf_token($csrfToken)) {
        $errorMsg = "Token de segurança inválido. Tente novamente.";
    } else {
        $name = sanitize_input($_POST['name'] ?? '');
        $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
        $phone = sanitize_input($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        if (empty($name) || !$email || empty($password)) {
            $errorMsg = "Por favor, preencha todos os campos obrigatórios com informações válidas.";
        } else if (strlen($password) < 6) {
            $errorMsg = "A senha deve conter no mínimo 6 caracteres.";
        } else if ($password !== $confirmPassword) {
            $errorMsg = "As senhas informadas não coincidem.";
        } else {
            try {
                // Verificar se o e-mail já existe
                $stmtCheck = $pdo->prepare("SELECT id FROM users WHERE email = ?");
                $stmtCheck->execute([$email]);
                
                if ($stmtCheck->fetch()) {
                    $errorMsg = "O e-mail informado já está cadastrado em nosso sistema.";
                } else {
                    // Cadastrar cliente com senha hash segura
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                    
                    $stmtInsert = $pdo->prepare("INSERT INTO users (name, email, password, phone) VALUES (?, ?, ?, ?)");
                    $stmtInsert->execute([$name, $email, $hashedPassword, $phone]);
                    
                    $userId = $pdo->lastInsertId();
                    
                    // Iniciar sessão
                    $_SESSION['user_id'] = $userId;
                    $_SESSION['user_name'] = $name;
                    $_SESSION['user_email'] = $email;

                    // Sincronizar favoritos de sessão com o banco de dados se houver
                    if (!empty($_SESSION['favorites'])) {
                        $stmtFav = $pdo->prepare("INSERT IGNORE INTO favorites (user_id, product_id) VALUES (?, ?)");
                        foreach ($_SESSION['favorites'] as $favId) {
                            $stmtFav->execute([$userId, $favId]);
                        }
                        unset($_SESSION['favorites']); // Limpa favoritos de sessão temporários
                    }

                    header("Location: ../profile.php");
                    exit;
                }
            } catch (PDOException $e) {
                $errorMsg = "Ocorreu um erro no servidor ao realizar seu cadastro. Tente novamente mais tarde.";
            }
        }
    }
}

// Obter token CSRF para o formulário
$csrfToken = get_csrf_token();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar Conta — MONVER</title>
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
            <h1 class="font-serif-luxury text-2xl tracking-widest uppercase">Eleve Sua Presença</h1>
            <p class="text-[9px] tracking-widest text-gray-500 uppercase">Crie sua conta na irmandade Monver</p>
        </div>

        <?php if (!empty($errorMsg)): ?>
            <div class="bg-red-950/20 border border-red-500/30 p-3 text-center text-[10px] tracking-widest uppercase text-red-400">
                <?= $errorMsg ?>
            </div>
        <?php endif; ?>

        <form action="register.php" method="POST" class="space-y-5 text-[10px] tracking-widest uppercase font-semibold text-gray-500">
            <!-- CSRF Token -->
            <input type="hidden" name="csrf_token" value="<?= $csrfToken ?>">

            <div class="space-y-1.5">
                <label class="block">Nome Completo *</label>
                <input type="text" name="name" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="space-y-1.5">
                <label class="block">E-mail *</label>
                <input type="email" name="email" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="space-y-1.5">
                <label class="block">Telefone</label>
                <input type="text" name="phone" placeholder="(00) 00000-0000" class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1.5">
                    <label class="block">Senha *</label>
                    <input type="password" name="password" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                </div>
                <div class="space-y-1.5">
                    <label class="block">Confirmar *</label>
                    <input type="password" name="confirm_password" required class="w-full bg-deep border border-border focus:border-gold py-3 px-4 text-xs text-white placeholder-gray-800 focus:outline-none transition-colors">
                </div>
            </div>

            <div class="pt-4">
                <button type="submit" class="btn-monver-primary w-full py-4 text-xs tracking-[0.2em] font-bold uppercase text-center">Registrar Conta</button>
            </div>
        </form>

        <div class="text-center pt-2">
            <p class="text-[9px] tracking-widest text-gray-500 uppercase">
                Já é membro? 
                <a href="login.php" class="text-white hover:text-gold transition-colors font-bold underline">Fazer Login</a>
            </p>
        </div>

    </div>

</body>
</html>
